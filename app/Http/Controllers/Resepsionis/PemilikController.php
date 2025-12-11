<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemilik;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PemilikController extends Controller
{
    public function index()
    {
        $pemilik = Pemilik::with('user')->orderBy('idpemilik', 'desc')->get();
        return view('resepsionis.pemilik.index', compact('pemilik'));
    }

    public function create()
    {
        return view('resepsionis.pemilik.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:user,email',
            'password' => 'required|string|min:6',
            'no_wa'    => 'required|string|max:45',
            'alamat'   => 'nullable|string|max:100',
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'nama'     => $request->nama,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'Pemilik',
            ]);

            $rolePemilik = Role::where('nama_role', 'Pemilik')
                               ->orWhere('nama_role', 'pemilik')
                               ->first();

            if (!$rolePemilik) {
                throw new \Exception("Role 'Pemilik' tidak ditemukan di database. Pastikan nama_role 'Pemilik' ada.");
            }

            $user->roles()->attach($rolePemilik->idrole, ['status' => 1]);

            Pemilik::create([
                'iduser' => $user->iduser,
                'no_wa'  => $request->no_wa,
                'alamat' => $request->alamat,
            ]);

            DB::commit();

            return redirect()->route('resepsionis.pemilik.index')->with('success', 'Data pemilik & akun berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $pemilik = Pemilik::with('user')->findOrFail($id);
        return view('resepsionis.pemilik.edit', compact('pemilik'));
    }

    public function update(Request $request, $id)
    {
        $pemilik = Pemilik::findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:user,email,' . $pemilik->iduser . ',iduser',
            'password' => 'nullable|string|min:6',
            'no_wa'    => 'required|string|max:45',
            'alamat'   => 'nullable|string|max:100',
        ]);

        DB::beginTransaction();

        try {
            $dataUser = [
                'nama'  => $request->nama,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $dataUser['password'] = Hash::make($request->password);
            }

            $pemilik->user->update($dataUser);

            $pemilik->update([
                'no_wa'  => $request->no_wa,
                'alamat' => $request->alamat,
            ]);

            DB::commit();

            return redirect()->route('resepsionis.pemilik.index')->with('success', 'Data pemilik diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $pemilik = Pemilik::findOrFail($id);
            $user    = $pemilik->user;

            $pemilik->delete();

            if ($user) {
                $user->roles()->detach();
                $user->delete();
            }

            DB::commit();
            return redirect()->route('resepsionis.pemilik.index')->with('success', 'Data pemilik dan akun berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}