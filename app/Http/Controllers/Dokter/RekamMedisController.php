<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\RekamMedis;
use App\Models\DetailRekamMedis;
use App\Models\TemuDokter;
use App\Models\RoleUser;
use App\Models\TindakanTerapi;
use App\Models\Pet;

class RekamMedisController extends Controller
{
    private function getDokterId()
    {
        $user = Auth::user();
        $roleUser = RoleUser::where('iduser', $user->iduser)
                            ->where('idrole', 2)
                            ->first();
        return $roleUser ? $roleUser->idrole_user : null;
    }

    public function index(Request $request)
    {
        $dokterId = $this->getDokterId();

        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $filterPetId = $request->input('idpet');
    
        $pet = null;

        $query = RekamMedis::with(['reservasi.pet.pemilik.user'])
            ->where('dokter_pemeriksa', $dokterId);

        if ($filterPetId) {
            $pet = Pet::find($filterPetId);

            $query->whereHas('reservasi', function($q) use ($filterPetId) {
                $q->where('idpet', $filterPetId);
            });
        } else {
        $query->whereDate('created_at', $tanggal);
        }

        $rekamMedis = $query->latest()->get();

    return view('dokter.rekam-medis.index', compact('rekamMedis', 'tanggal', 'pet'));
    }

    public function show($id)
    {
        $dokterId = $this->getDokterId();

        $rekamMedis = RekamMedis::with([
            'reservasi.pet.pemilik.user', 
            'reservasi.pet.jenisHewan',
            'reservasi.pet.rasHewan',
            'dokter.user',
            'details.tindakan'
        ])
        ->where('dokter_pemeriksa', $dokterId)
        ->findOrFail($id);
        
        return view('dokter.rekam-medis.show', compact('rekamMedis'));
    }

    public function edit($id)
    {
        $dokterId = $this->getDokterId();

        $rekamMedis = RekamMedis::with(['details', 'reservasi.pet.pemilik.user'])
                                ->where('idrekam_medis', $id)
                                ->where('dokter_pemeriksa', $dokterId)
                                ->firstOrFail();

        $tindakan = TindakanTerapi::with('kategori')->get();

        return view('dokter.rekam-medis.edit', compact('rekamMedis', 'tindakan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tindakan_id'   => 'nullable|array',
            'tindakan_id.*' => 'exists:kode_tindakan_terapi,idkode_tindakan_terapi',
            'detail'        => 'nullable|array',
        ]);

        try {
            DB::beginTransaction();

            $dokterId = $this->getDokterId();
            
            $rekamMedis = RekamMedis::where('idrekam_medis', $id)
                                    ->where('dokter_pemeriksa', $dokterId)
                                    ->firstOrFail();

            DetailRekamMedis::where('idrekam_medis', $id)->delete();

            if ($request->has('tindakan_id') && is_array($request->tindakan_id)) {
                
                foreach ($request->tindakan_id as $index => $idTindakan) {
                    
                    $catatan = isset($request->detail[$index]) ? $request->detail[$index] : '-';

                    DetailRekamMedis::create([
                        'idrekam_medis'        => $id,
                        'idkode_tindakan_terapi' => $idTindakan,
                        'detail'               => $catatan,
                    ]);
                }
            }

            $reservasi = TemuDokter::find($rekamMedis->idreservasi_dokter);
            if ($reservasi) {
                $reservasi->update(['status' => 'S']);
            }

            DB::commit();
            return redirect()->route('dokter.rekam-medis.index')
                             ->with('success', 'Tindakan & Resep berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }
}