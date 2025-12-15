<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use App\Models\Pemilik;
use App\Models\Dokter;
use App\Models\Perawat;

class RoleController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('nama', 'asc')->get();
        return view('admin.role.index', compact('users'));
    }

    public function create()
    {
        $users = User::orderBy('nama', 'asc')->get();
        $roles = Role::all();
        
        return view('admin.role.create', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'iduser' => 'required|exists:user,iduser',
            'idrole' => 'required|exists:role,idrole',
        ]);

        try {
            $user = User::findOrFail($request->iduser);
            
            if (!$user->roles()->where('role_user.idrole', $request->idrole)->exists()) {
                $user->roles()->attach($request->idrole, ['status' => 1]);
            }

            $this->generateProfileData($user->iduser, $request->idrole);

            return redirect()->route('admin.role.index')->with('success', 'Role berhasil ditambahkan dan profil pengguna disesuaikan.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::all();

        return view('admin.role.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'idrole' => 'required|exists:role,idrole',
        ]);

        try {
            $user = User::findOrFail($id);
            
            $user->roles()->sync([$request->idrole => ['status' => 1]]);

            $this->generateProfileData($user->iduser, $request->idrole);

            return redirect()->route('admin.role.index')->with('success', 'Role user berhasil diperbarui dan profil disesuaikan.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            
            $user->roles()->detach();

            return redirect()->route('admin.role.index')->with('success', 'Role berhasil dicabut dari user ini.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }

    private function generateProfileData($idUser, $idRole)
    {
        $role = Role::find($idRole);
        
        if (!$role) return;

        $rawRoleName = $role->nama_role ?? $role->role ?? $role->nama ?? '';
        $namaRole = strtolower(trim($rawRoleName));

        if ($namaRole === 'pemilik') {
            Pemilik::firstOrCreate(
                ['iduser' => $idUser], 
                [
                    'alamat' => '-',
                    'no_wa' => '-'
                ]
            );
        } 
        elseif ($namaRole === 'dokter') {
            Dokter::firstOrCreate(
                ['id_user' => $idUser],
                [
                    'alamat' => '-', 
                    'no_hp' => '-', 
                    'bidang_dokter' => 'Umum',
                    'jenis_kelamin' => 'L'
                ]
            );
        } 
        elseif ($namaRole === 'perawat') {
            Perawat::firstOrCreate(
                ['id_user' => $idUser],
                [
                    'alamat' => '-',
                    'no_hp' => '-'
                ]
            );
        }
    }

}