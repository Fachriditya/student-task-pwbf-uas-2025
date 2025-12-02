<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Perawat;
use App\Models\User;
use App\Models\RoleUser;

class PerawatController extends Controller
{
    public function index()
    {
        $perawatUsers = RoleUser::with(['user.perawat'])
                        ->where('idrole', 3) 
                        ->get();

        return view('admin.perawat.index', compact('perawatUsers'));
    }

    public function create()
    {
        $users = RoleUser::with(['user.perawat'])
                    ->where('idrole', 3)
                    ->whereDoesntHave('user.perawat') 
                    ->get();

        return view('admin.perawat.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_user'       => 'required|exists:user,iduser|unique:perawat,id_user',
            'alamat'        => 'required|string|max:100',
            'no_hp'         => 'required|string|max:45',
            'pendidikan'    => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        try {
            Perawat::create([
                'id_user'       => $request->id_user,
                'alamat'        => $request->alamat,
                'no_hp'         => $request->no_hp,
                'pendidikan'    => $request->pendidikan,
                'jenis_kelamin' => $request->jenis_kelamin,
            ]);

            return redirect()->route('admin.perawat.index')
                             ->with('success', 'Profil perawat berhasil ditambahkan.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $roleUser = RoleUser::with(['user.perawat'])->findOrFail($id);
        $profil = $roleUser->user->perawat ?? new Perawat();

        return view('admin.perawat.edit', compact('roleUser', 'profil'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'alamat'        => 'required|string|max:100',
            'no_hp'         => 'required|string|max:45',
            'pendidikan'    => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        try {
            $roleUser = RoleUser::findOrFail($id);
            $idUser = $roleUser->iduser;

            Perawat::updateOrCreate(
                ['id_user' => $idUser],
                [
                    'alamat'        => $request->alamat,
                    'no_hp'         => $request->no_hp,
                    'pendidikan'    => $request->pendidikan,
                    'jenis_kelamin' => $request->jenis_kelamin,
                ]
            );

            return redirect()->route('admin.perawat.index')
                             ->with('success', 'Profil perawat berhasil diperbarui.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $roleUser = RoleUser::with('user.perawat')->findOrFail($id);
            
            if ($roleUser->user->perawat) {
                $roleUser->user->perawat->delete();
                return redirect()->route('admin.perawat.index')
                                 ->with('success', 'Profil perawat berhasil dihapus.');
            } else {
                return back()->with('error', 'User ini belum memiliki profil perawat.');
            }

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}