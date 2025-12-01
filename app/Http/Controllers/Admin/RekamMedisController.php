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
        $reservasi = TemuDokter::with(['pet.pemilik.user'])->orderBy('waktu_daftar', 'desc')->get();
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
            'tindakan'           => 'nullable|array',
            'tindakan.*'         => 'exists:kode_tindakan_terapi,idkode_tindakan_terapi',
        ]);

        try {
            DB::beginTransaction();

            $rekamMedis = RekamMedis::create([
                'idreservasi_dokter' => $request->idreservasi_dokter,
                'dokter_pemeriksa'   => $request->dokter_pemeriksa,
                'anamnesa'           => $request->anamnesa,
                'temuan_klinis'      => $request->temuan_klinis,
                'diagnosa'           => $request->diagnosa,
            ]);

            if ($request->has('tindakan')) {
                foreach ($request->tindakan as $idTindakan) {
                    DetailRekamMedis::create([
                        'idrekam_medis'          => $rekamMedis->idrekam_medis,
                        'idkode_tindakan_terapi' => $idTindakan,
                        'detail'                 => 'Input by Admin',
                    ]);
                }
            }

            $res = TemuDokter::find($request->idreservasi_dokter);
            $res->status = 'Selesai';
            $res->save();

            DB::commit();

            return redirect()->route('admin.rekam-medis.index')
                             ->with('success', 'Rekam medis berhasil ditambahkan oleh Admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $rekamMedis = RekamMedis::with(['details', 'reservasi.pet'])->findOrFail($id);
        $tindakan = TindakanTerapi::with('kategori')->get();
        $selectedTindakan = $rekamMedis->details->pluck('idkode_tindakan_terapi')->toArray();
        $dokter = RoleUser::with('user')->where('idrole', 2)->get();

        return view('admin.rekam-medis.edit', compact('rekamMedis', 'tindakan', 'selectedTindakan', 'dokter'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'anamnesa'      => 'required|string',
            'temuan_klinis' => 'required|string',
            'diagnosa'      => 'required|string',
            'tindakan'      => 'nullable|array',
            'tindakan.*'    => 'exists:kode_tindakan_terapi,idkode_tindakan_terapi',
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

            if ($request->has('tindakan')) {
                foreach ($request->tindakan as $idTindakan) {
                    DetailRekamMedis::create([
                        'idrekam_medis'          => $id,
                        'idkode_tindakan_terapi' => $idTindakan,
                        'detail'                 => 'Updated by Admin',
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.rekam-medis.index')
                             ->with('success', 'Data rekam medis berhasil diperbarui Admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $data = RekamMedis::findOrFail($id);
            $data->details()->delete();
            $data->delete();

            return redirect()->route('admin.rekam-medis.index')
                             ->with('success', 'Data rekam medis berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}