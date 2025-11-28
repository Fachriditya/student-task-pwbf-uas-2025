<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TindakanTerapi;
use App\Models\Kategori;
use App\Models\KategoriKlinis;

class TindakanTerapiController extends Controller
{
    public function index()
    {
        $tindakan = TindakanTerapi::with(['kategori', 'kategoriKlinis'])
                                  ->orderBy('kode', 'asc')
                                  ->get();
        
        return view('admin.tindakan-terapi.index', [
            'tindakan' => $tindakan
        ]);
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori', 'asc')->get();
        $kategoriKlinis = KategoriKlinis::orderBy('nama_kategori_klinis', 'asc')->get();
        
        return view('admin.tindakan-terapi.create', compact('kategori', 'kategoriKlinis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:kode_tindakan_terapi,kode',
            'deskripsi_tindakan_terapi' => 'required|string|max:500',
            'idkategori' => 'required|exists:kategori,idkategori',
            'idkategori_klinis' => 'required|exists:kategori_klinis,idkategori_klinis',
        ]);

        try {
            TindakanTerapi::create($request->all());

            return redirect()->route('admin.tindakan-terapi.index')->with('success', 'Tindakan berhasil ditambahkan.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $tindakan = TindakanTerapi::findOrFail($id);
        $kategori = Kategori::orderBy('nama_kategori', 'asc')->get();
        $kategoriKlinis = KategoriKlinis::orderBy('nama_kategori_klinis', 'asc')->get();

        return view('admin.tindakan-terapi.edit', compact('tindakan', 'kategori', 'kategoriKlinis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:kode_tindakan_terapi,kode,' . $id . ',idkode_tindakan_terapi',
            'deskripsi_tindakan_terapi' => 'required|string|max:500',
            'idkategori' => 'required|exists:kategori,idkategori',
            'idkategori_klinis' => 'required|exists:kategori_klinis,idkategori_klinis',
        ]);

        try {
            $tindakan = TindakanTerapi::findOrFail($id);
            $tindakan->update($request->all());

            return redirect()->route('admin.tindakan-terapi.index')->with('success', 'Data tindakan diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $tindakan = TindakanTerapi::findOrFail($id);
            $tindakan->delete();

            return redirect()->route('admin.tindakan-terapi.index')->with('success', 'Tindakan dihapus.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}