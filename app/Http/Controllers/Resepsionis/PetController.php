<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pet;
use App\Models\Pemilik;
use App\Models\JenisHewan;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::with(['pemilik.user', 'rasHewan.jenisHewan'])
                   ->orderBy('nama', 'asc')
                   ->get();
        
        return view('resepsionis.pet.index', compact('pets'));
    }

    public function create()
    {
        $pemilik = Pemilik::with('user')->get();
        
        $jenisHewan = JenisHewan::with(['rasHewan' => function($query) {
            $query->orderBy('nama_ras', 'asc');
        }])->orderBy('nama_jenis_hewan', 'asc')->get();
        
        return view('resepsionis.pet.create', compact('pemilik', 'jenisHewan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'idpemilik'     => 'required|exists:pemilik,idpemilik',
            'idras_hewan'   => 'required|exists:ras_hewan,idras_hewan',
            'jenis_kelamin' => 'required|in:J,B',
            'tanggal_lahir' => 'required|date',
            'warna_tanda'   => 'nullable|string|max:45',
        ]);

        try {
            Pet::create($request->all());
            return redirect()->route('resepsionis.pet.index')->with('success', 'Data pet berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $pet = Pet::findOrFail($id);
        $pemilik = Pemilik::with('user')->get();
        
        $jenisHewan = JenisHewan::with(['rasHewan' => function($query) {
            $query->orderBy('nama_ras', 'asc');
        }])->orderBy('nama_jenis_hewan', 'asc')->get();

        return view('resepsionis.pet.edit', compact('pet', 'pemilik', 'jenisHewan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'idpemilik'     => 'required|exists:pemilik,idpemilik',
            'idras_hewan'   => 'required|exists:ras_hewan,idras_hewan',
            'jenis_kelamin' => 'required|in:J,B',
            'tanggal_lahir' => 'required|date',
            'warna_tanda'   => 'nullable|string|max:45',
        ]);

        try {
            $pet = Pet::findOrFail($id);
            $pet->update($request->all());
            return redirect()->route('resepsionis.pet.index')->with('success', 'Data pet diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $pet = Pet::findOrFail($id);
            $pet->delete();
            return redirect()->route('resepsionis.pet.index')->with('success', 'Data pet dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus: Data ini mungkin terhubung dengan rekam medis.');
        }
    }
}