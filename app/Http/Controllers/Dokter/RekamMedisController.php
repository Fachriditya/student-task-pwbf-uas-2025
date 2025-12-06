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

        $rekamMedis = RekamMedis::with(['reservasi.pet.pemilik.user'])
                ->where('dokter_pemeriksa', $dokterId)
                ->whereDate('created_at', $tanggal)
                ->latest()
                ->get();

        return view('dokter.rekam-medis.index', compact('rekamMedis', 'tanggal'));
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
        
        $selectedTindakan = $rekamMedis->details->pluck('idkode_tindakan_terapi')->toArray();

        return view('dokter.rekam-medis.edit', compact('rekamMedis', 'tindakan', 'selectedTindakan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tindakan_id'     => 'nullable|array',
            'detail_tindakan' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $dokterId = $this->getDokterId();
            
            $rekamMedis = RekamMedis::where('idrekam_medis', $id)
                                    ->where('dokter_pemeriksa', $dokterId)
                                    ->firstOrFail();

            DetailRekamMedis::where('idrekam_medis', $id)->delete();

            if ($request->has('tindakan_id')) {
                
                $catatanDetail = $request->detail_tindakan ?? '-';

                foreach ($request->tindakan_id as $idTindakan) {
                    DetailRekamMedis::create([
                        'idrekam_medis'        => $id,
                        'idkode_tindakan_terapi' => $idTindakan,
                        'detail'               => $catatanDetail,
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