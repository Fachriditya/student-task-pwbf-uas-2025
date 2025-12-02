<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dokter;
use App\Models\User;
use App\Models\RoleUser;

class DokterController extends Controller
{
    public function index()
    {
        $dokterUsers = RoleUser::with(['user.dokter'])
                        ->where('idrole', 2)
                        ->get();

        return view('admin.dokter.index', compact('dokterUsers'));
    }

    public function create()
    {
        $users = RoleUser::with(['user.dokter'])
                    ->where('idrole', 2)
                    ->whereDoesntHave('user.dokter') 
                    ->get();

        return view('admin.dokter.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_user'       => 'required|exists:user,iduser|unique:dokter,id_user',
            'alamat'        => 'required|string|max:100',
            'no_hp'         => 'required|string|max:45',
            'bidang_dokter' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        try {
            Dokter::create([
                'id_user'       => $request->id_user,
                'alamat'        => $request->alamat,
                'no_hp'         => $request->no_hp,
                'bidang_dokter' => $request->bidang_dokter,
                'jenis_kelamin' => $request->jenis_kelamin,
            ]);

            return redirect()->route('admin.dokter.index')
                             ->with('success', 'Profil dokter berhasil ditambahkan.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $roleUser = RoleUser::with(['user.dokter'])->findOrFail($id);
        $profil = $roleUser->user->dokter ?? new Dokter();

        return view('admin.dokter.edit', compact('roleUser', 'profil'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'alamat'        => 'required|string|max:100',
            'no_hp'         => 'required|string|max:45',
            'bidang_dokter' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        try {
            $roleUser = RoleUser::findOrFail($id);
            $idUser = $roleUser->iduser;

            Dokter::updateOrCreate(
                ['id_user' => $idUser],
                [
                    'alamat'        => $request->alamat,
                    'no_hp'         => $request->no_hp,
                    'bidang_dokter' => $request->bidang_dokter,
                    'jenis_kelamin' => $request->jenis_kelamin,
                ]
            );

            return redirect()->route('admin.dokter.index')
                             ->with('success', 'Profil dokter berhasil diperbarui.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $roleUser = RoleUser::with('user.dokter')->findOrFail($id);
            
            if ($roleUser->user->dokter) {
                $roleUser->user->dokter->delete();
                return redirect()->route('admin.dokter.index')
                                 ->with('success', 'Profil dokter berhasil dihapus (User tetap ada).');
            } else {
                return back()->with('error', 'User ini belum memiliki profil dokter.');
            }

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}