<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemilik;
use App\Models\User;
use App\Models\Role;
use App\Models\RoleUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PemilikController extends Controller
{
    public function index()
    {
        $pemilikUsers = RoleUser::with(['user.pemilik'])
                        ->where('idrole', 5)
                        ->orderBy('idrole_user', 'desc')
                        ->get();

        return view('admin.pemilik.index', compact('pemilikUsers'));
    }

    public function create()
    {
        return view('admin.pemilik.create');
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

            $roleId = $rolePemilik ? $rolePemilik->idrole : 5;

            $user->roles()->attach($roleId, ['status' => 1]);

            Pemilik::create([
                'iduser' => $user->iduser,
                'no_wa'  => $request->no_wa,
                'alamat' => $request->alamat,
            ]);

            DB::commit();

            return redirect()->route('admin.pemilik.index')->with('success', 'Data pemilik & akun berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $roleUser = RoleUser::with(['user.pemilik'])->findOrFail($id);
        
        $profil = $roleUser->user->pemilik ?? new Pemilik();

        return view('admin.pemilik.edit', compact('roleUser', 'profil'));
    }

    public function update(Request $request, $id)
    {
        $roleUser = RoleUser::findOrFail($id);
        $user = $roleUser->user;

        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:user,email,' . $user->iduser . ',iduser',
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
            
            $user->update($dataUser);

            Pemilik::updateOrCreate(
                ['iduser' => $user->iduser], 
                [
                    'no_wa'  => $request->no_wa,
                    'alamat' => $request->alamat,
                ]
            );

            DB::commit();

            return redirect()->route('admin.pemilik.index')->with('success', 'Data pemilik diperbarui.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $roleUser = RoleUser::findOrFail($id);
            $user = $roleUser->user;

            if ($user->pemilik) {
                $user->pemilik->delete();
            }

            $roleUser->delete();

            if ($user) {
                $user->delete();
            }

            DB::commit();
            return redirect()->route('admin.pemilik.index')->with('success', 'Akses pemilik dicabut dan data dihapus.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}