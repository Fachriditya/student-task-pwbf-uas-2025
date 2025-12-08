<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\RekamMedis;
use App\Models\DetailRekamMedis;
use App\Models\TemuDokter;
use App\Models\RoleUser;
use App\Models\TindakanTerapi;

class RekamMedisController extends Controller
{
    public function index()
    {
        $rekamMedis = RekamMedis::with(['reservasi.pet.pemilik.user', 'dokter.user'])
                                ->orderBy('created_at', 'desc')
                                ->get();
        return view('admin.rekam-medis.index', compact('rekamMedis'));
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
        
        return view('admin.rekam-medis.show', compact('rekamMedis'));
    }

    public function create()
    {
        $reservasi = TemuDokter::with(['pet.pemilik.user'])
                                ->where('status', 'P')
                                ->orderBy('waktu_daftar', 'desc')
                                ->get();

        $dokter = RoleUser::with('user')->where('idrole', 2)->get();
        $tindakan = TindakanTerapi::with('kategori')->get();

        return view('admin.rekam-medis.create', compact('reservasi', 'dokter', 'tindakan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idreservasi_dokter' => 'required|exists:temu_dokter,idreservasi_dokter',
            'dokter_pemeriksa'   => 'required|exists:role_user,idrole_user',
            'anamnesa'           => 'required|string',
            'temuan_klinis'      => 'required|string',
            'diagnosa'           => 'required|string',
            'tindakan_id'        => 'nullable|array',
            'tindakan_id.*'      => 'exists:kode_tindakan_terapi,idkode_tindakan_terapi',
            'detail'             => 'nullable|array'
        ]);

        try {
            DB::beginTransaction();

            $rekamMedis = RekamMedis::create([
                'idreservasi_dokter' => $request->idreservasi_dokter,
                'dokter_pemeriksa'   => $request->dokter_pemeriksa,
                'anamnesa'           => $request->anamnesa,
                'temuan_klinis'      => $request->temuan_klinis,
                'diagnosa'           => $request->diagnosa,
                'tanggal_periksa'    => now(),
            ]);

            if ($request->has('tindakan_id') && is_array($request->tindakan_id)) {
                
                foreach ($request->tindakan_id as $index => $idTindakan) {
                    
                    $catatan = isset($request->detail[$index]) ? $request->detail[$index] : '-';

                    DetailRekamMedis::create([
                        'idrekam_medis'        => $rekamMedis->idrekam_medis,
                        'idkode_tindakan_terapi' => $idTindakan,
                        'detail'               => $catatan
                    ]);
                }
            }

            $res = TemuDokter::find($request->idreservasi_dokter);
            if ($res) {
                $res->status = 'S';
                $res->save();
            }

            DB::commit();
            return redirect()->route('admin.rekam-medis.index')
                             ->with('success', 'Rekam Medis berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $rekamMedis = RekamMedis::with(['details', 'reservasi.pet'])->findOrFail($id);
        $tindakan = TindakanTerapi::with('kategori')->get();
        $dokter = RoleUser::with('user')->where('idrole', 2)->get();

        return view('admin.rekam-medis.edit', compact('rekamMedis', 'tindakan', 'dokter'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'anamnesa'      => 'required',
            'temuan_klinis' => 'required',
            'diagnosa'      => 'required',
            'tindakan_id'   => 'nullable|array',
            'tindakan_id.*' => 'exists:kode_tindakan_terapi,idkode_tindakan_terapi',
            'detail'        => 'nullable|array'
        ]);

        try {
            DB::beginTransaction();
            
            $rekamMedis = RekamMedis::findOrFail($id);
            
            $rekamMedis->update([
                'anamnesa'      => $request->anamnesa,
                'temuan_klinis' => $request->temuan_klinis,
                'diagnosa'      => $request->diagnosa,
            ]);

            DetailRekamMedis::where('idrekam_medis', $id)->delete();

            if ($request->has('tindakan_id') && is_array($request->tindakan_id)) {
                
                foreach ($request->tindakan_id as $index => $idTindakan) {
                    
                    $catatan = isset($request->detail[$index]) ? $request->detail[$index] : '-';

                    DetailRekamMedis::create([
                        'idrekam_medis'        => $id,
                        'idkode_tindakan_terapi' => $idTindakan,
                        'detail'               => $catatan
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.rekam-medis.index')
                             ->with('success', 'Data berhasil diperbarui.');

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
            return redirect()->route('admin.rekam-medis.index')
                             ->with('success', 'Data rekam medis dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }
}