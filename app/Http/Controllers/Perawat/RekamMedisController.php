<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\RekamMedis;
use App\Models\TemuDokter;
use App\Models\RoleUser;
use App\Models\Pet;

class RekamMedisController extends Controller
{
    public function index(Request $request)
    {
    $tanggal = $request->input('tanggal');
    
    $filterPetId = $request->input('idpet');
    $pet = null;

    $query = RekamMedis::with(['reservasi.pet.pemilik.user', 'dokter.user']);

    if ($filterPetId) {
        $pet = Pet::find($filterPetId);
        $query->whereHas('reservasi', function($q) use ($filterPetId) {
            $q->where('idpet', $filterPetId);
        });
    }
    
    if ($tanggal) {
        $query->whereDate('created_at', $tanggal);
    }

    $rekamMedis = $query->orderBy('created_at', 'desc')->get();

    return view('perawat.rekam-medis.index', compact('rekamMedis', 'tanggal', 'pet'));
    }
    
    public function show($id)
    {
        $rekamMedis = RekamMedis::with([
            'reservasi.pet.pemilik.user', 
            'reservasi.pet.jenisHewan',
            'reservasi.pet.rasHewan',
            'dokter.user',
            'details.tindakan'
        ])->findOrFail($id);
        
        return view('perawat.rekam-medis.show', compact('rekamMedis'));
    }

    public function create(Request $request)
    {
        $idpet = $request->input('idpet');

        $reservasi = TemuDokter::with(['pet.pemilik.user', 'dokter.user']) 
                        ->where('status', 'P') 
                        ->where('idpet', $idpet)
                        ->orderBy('waktu_daftar', 'desc')
                        ->get();

        return view('perawat.rekam-medis.create', compact('reservasi', 'idpet'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idreservasi_dokter' => 'required|exists:temu_dokter,idreservasi_dokter',
            'anamnesa'           => 'required|string',
            'temuan_klinis'      => 'required|string',
            'diagnosa'           => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $reservasiData = TemuDokter::findOrFail($request->idreservasi_dokter);
            
            if (!$reservasiData->idrole_user) {
                throw new \Exception("Data reservasi ini tidak memiliki dokter yang terdaftar.");
            }

            $rekamMedis = RekamMedis::create([
                'idreservasi_dokter' => $request->idreservasi_dokter,
                'dokter_pemeriksa'   => $reservasiData->idrole_user, 
                'anamnesa'           => $request->anamnesa,
                'temuan_klinis'      => $request->temuan_klinis,
                'diagnosa'           => $request->diagnosa,
            ]);

            $reservasiData->status = 'S';
            $reservasiData->save();

            DB::commit();
            
            return redirect()->route('perawat.rekam-medis.index', ['idpet' => $reservasiData->idpet])
                             ->with('success', 'Rekam Medis berhasil dibuat (Menunggu input obat oleh Dokter).');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $rekamMedis = RekamMedis::with(['reservasi.pet'])->findOrFail($id);
        $dokter = RoleUser::with('user')->where('idrole', 2)->get();

        return view('perawat.rekam-medis.edit', compact('rekamMedis', 'dokter'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'anamnesa'      => 'required',
            'temuan_klinis' => 'required',
            'diagnosa'      => 'required',
        ]);

        try {
            DB::beginTransaction();
            
            $rekamMedis = RekamMedis::findOrFail($id);
            
            $rekamMedis->update([
                'anamnesa'      => $request->anamnesa,
                'temuan_klinis' => $request->temuan_klinis,
                'diagnosa'      => $request->diagnosa,
                'dokter_pemeriksa' => $request->dokter_pemeriksa ?? $rekamMedis->dokter_pemeriksa,
            ]);

            DB::commit();
            return redirect()->route('perawat.rekam-medis.index')
                             ->with('success', 'Data medis berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $data = RekamMedis::findOrFail($id);
            $idReservasi = $data->idreservasi_dokter;

            $data->details()->delete();
            $data->delete();

            $reservasi = TemuDokter::find($idReservasi);
            if ($reservasi) {
                $reservasi->update(['status' => 'P']);
            }

            DB::commit();
            return redirect()->route('perawat.rekam-medis.index')
                             ->with('success', 'Data rekam medis berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }
}