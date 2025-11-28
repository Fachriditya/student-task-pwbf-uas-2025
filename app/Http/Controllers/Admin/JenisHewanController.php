<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JenisHewan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JenisHewanController extends Controller
{
    public function index()
    {
        $jenisHewan = JenisHewan::all();
        return view('admin.jenis-hewan.index', compact('jenisHewan'));
    }

    public function create()
    {
        return view('admin.jenis-hewan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis_hewan' => 'required|string|max:255|unique:jenis_hewan,nama_jenis_hewan',
        ], [
            'nama_jenis_hewan.required' => 'Nama jenis hewan tidak boleh kosong!',
            'nama_jenis_hewan.unique' => 'Nama jenis hewan ini sudah ada.',
        ]);

        try {
            DB::table('jenis_hewan')->insert([
                'nama_jenis_hewan' => $request->nama_jenis_hewan,
            ]);

            return redirect()->route('admin.jenis-hewan.index')
                             ->with('success', 'Data jenis hewan berhasil ditambahkan!');

        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Terjadi kesalahan saat menyimpan data.')
                             ->withInput();
        }
    }

    public function edit($id)
    {
        $jenisHewan = DB::table('jenis_hewan')->where('idjenis_hewan', $id)->first();

        if (!$jenisHewan) {
            return redirect()->route('admin.jenis-hewan.index')->with('error', 'Data tidak ditemukan.');
        }

        return view('admin.jenis-hewan.edit', compact('jenisHewan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jenis_hewan' => [
                'required',
                'string',
                'max:255',
                Rule::unique('jenis_hewan', 'nama_jenis_hewan')->ignore($id, 'idjenis_hewan')
            ],
        ], [
            'nama_jenis_hewan.required' => 'Nama jenis hewan tidak boleh kosong!',
            'nama_jenis_hewan.unique' => 'Nama jenis hewan ini sudah ada.',
        ]);

        try {
            DB::table('jenis_hewan')
                ->where('idjenis_hewan', $id)
                ->update([
                    'nama_jenis_hewan' => $request->nama_jenis_hewan,
                ]); 

            return redirect()->route('admin.jenis-hewan.index')
                             ->with('success', 'Data jenis hewan berhasil di-update!');

        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Terjadi kesalahan saat meng-update data.')
                             ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            DB::table('jenis_hewan')->where('idjenis_hewan', $id)->delete();

            return redirect()->route('admin.jenis-hewan.index')
                             ->with('success', 'Data jenis hewan berhasil dihapus!');

        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == '23000') {
                return redirect()->route('admin.jenis-hewan.index')
                                 ->with('error', 'Data tidak bisa dihapus karena masih digunakan oleh tabel Ras Hewan.');
            }

            return redirect()->route('admin.jenis-hewan.index')
                             ->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }
}