<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DetailRekamMedis;
use App\Models\RekamMedis;
use App\Models\TindakanTerapi;

class DetailRekamMedisController extends Controller
{
    public function index()
    {
        $details = DetailRekamMedis::with([
                        'tindakan.kategori', 
                        'rekamMedis.reservasi.pet',
                        'rekamMedis.dokter.user'
                    ])
                    ->orderBy('idrekam_medis', 'desc') 
                    ->get();

        return view('admin.detail-rekam-medis.index', compact('details'));
    }

    public function create()
    {
        $rekamMedis = RekamMedis::with(['reservasi.pet.pemilik.user'])
                        ->orderBy('created_at', 'desc')
                        ->get();

        $tindakan = TindakanTerapi::with('kategori')->get();

        return view('admin.detail-rekam-medis.create', compact('rekamMedis', 'tindakan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idrekam_medis'          => 'required|exists:rekam_medis,idrekam_medis',
            'idkode_tindakan_terapi' => 'required|exists:kode_tindakan_terapi,idkode_tindakan_terapi',
            'detail'                 => 'nullable|string',
        ]);

        try {
            DetailRekamMedis::create([
                'idrekam_medis'          => $request->idrekam_medis,
                'idkode_tindakan_terapi' => $request->idkode_tindakan_terapi,
                'detail'                 => $request->detail,
            ]);

            return redirect()->route('admin.detail-rekam-medis.index')
                             ->with('success', 'Item tindakan berhasil ditambahkan manual.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $detail = DetailRekamMedis::with(['rekamMedis.reservasi.pet', 'tindakan'])->findOrFail($id);
        $tindakanMaster = TindakanTerapi::with('kategori')->get();

        return view('admin.detail-rekam-medis.edit', compact('detail', 'tindakanMaster'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'idkode_tindakan_terapi' => 'required|exists:kode_tindakan_terapi,idkode_tindakan_terapi',
            'detail'                 => 'nullable|string',
        ]);

        try {
            $item = DetailRekamMedis::findOrFail($id);
            $item->update([
                'idkode_tindakan_terapi' => $request->idkode_tindakan_terapi,
                'detail'                 => $request->detail,
            ]);

            return redirect()->route('admin.detail-rekam-medis.index')
                             ->with('success', 'Item tindakan berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DetailRekamMedis::findOrFail($id)->delete();
            return back()->with('success', 'Item tindakan berhasil dihapus dari rekam medis.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}