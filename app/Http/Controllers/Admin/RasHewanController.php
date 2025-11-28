<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RasHewan;
use App\Models\JenisHewan;

class RasHewanController extends Controller
{
    public function index()
    {
        $dataJenisHewan = JenisHewan::with('rasHewan')->get();

        return view('admin.ras-hewan.index', compact('dataJenisHewan'));
    }

    public function create()
    {
        $jenisHewan = JenisHewan::all();
        return view('admin.ras-hewan.create', compact('jenisHewan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idjenis_hewan' => 'required|exists:jenis_hewan,idjenis_hewan',
            'nama_ras' => 'required|string|max:100',
        ]);

        try {
            RasHewan::create([
                'idjenis_hewan' => $request->idjenis_hewan,
                'nama_ras' => $request->nama_ras,
            ]);

            return redirect()->route('admin.ras-hewan.index')->with('success', 'Ras hewan berhasil ditambahkan.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $ras = RasHewan::findOrFail($id);
        $jenisHewan = JenisHewan::all();
        
        return view('admin.ras-hewan.edit', compact('ras', 'jenisHewan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'idjenis_hewan' => 'required|exists:jenis_hewan,idjenis_hewan',
            'nama_ras' => 'required|string|max:100',
        ]);

        try {
            $ras = RasHewan::findOrFail($id);
            $ras->update([
                'idjenis_hewan' => $request->idjenis_hewan,
                'nama_ras' => $request->nama_ras,
            ]);

            return redirect()->route('admin.ras-hewan.index')->with('success', 'Data ras hewan diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $ras = RasHewan::findOrFail($id);
            $ras->delete();

            return redirect()->route('admin.ras-hewan.index')->with('success', 'Ras hewan dihapus.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}