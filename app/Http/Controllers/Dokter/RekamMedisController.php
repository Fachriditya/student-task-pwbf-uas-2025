<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\TemuDokter;
use App\Models\RekamMedis;
use App\Models\DetailRekamMedis;
use App\Models\TindakanTerapi;
use App\Models\RoleUser;

class RekamMedisController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $antrian = TemuDokter::with(['pet.pemilik.user', 'pet.jenisHewan', 'pet.rasHewan'])
                    ->whereDate('waktu_daftar', $today)
                    ->where('status', '!=', 'Selesai')
                    ->orderBy('no_urut', 'asc')
                    ->get();

        return view('dokter.rekam-medis.index', compact('antrian'));
    }

    public function create($idreservasi)
    {
        $reservasi = TemuDokter::with(['pet.pemilik', 'pet.jenisHewan'])->findOrFail($idreservasi);
        $tindakan = TindakanTerapi::with('kategori')->get();

        return view('dokter.rekam-medis.create', compact('reservasi', 'tindakan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idreservasi_dokter' => 'required|exists:temu_dokter,idreservasi_dokter',
            'anamnesa'           => 'required|string',
            'temuan_klinis'      => 'required|string',
            'diagnosa'           => 'required|string',
            'tindakan'           => 'nullable|array',
            'tindakan.*'         => 'exists:kode_tindakan_terapi,idkode_tindakan_terapi',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();
            $dokterRoleUser = RoleUser::where('iduser', $user->iduser)->where('idrole', 2)->first();

            if (!$dokterRoleUser) {
                return back()->with('error', 'Akun Anda tidak terdaftar sebagai Dokter.');
            }

            $rekamMedis = RekamMedis::create([
                'idreservasi_dokter' => $request->idreservasi_dokter,
                'anamnesa'           => $request->anamnesa,
                'temuan_klinis'      => $request->temuan_klinis,
                'diagnosa'           => $request->diagnosa,
                'dokter_pemeriksa'   => $dokterRoleUser->idrole_user,
            ]);

            if ($request->has('tindakan')) {
                foreach ($request->tindakan as $idTindakan) {
                    DetailRekamMedis::create([
                        'idrekam_medis'          => $rekamMedis->idrekam_medis,
                        'idkode_tindakan_terapi' => $idTindakan,
                        'detail'                 => 'Tindakan diberikan oleh dokter',
                    ]);
                }
            }

            $reservasi = TemuDokter::findOrFail($request->idreservasi_dokter);
            $reservasi->status = 'Selesai';
            $reservasi->save();

            DB::commit();

            return redirect()->route('dokter.rekam-medis.index')
                             ->with('success', 'Rekam medis berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
}