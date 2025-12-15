<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Perawat; 
use App\Models\User;

class PerawatController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $perawat = Perawat::where('id_user', $user->iduser)->first();

        return view('perawat.profil.index', compact('user', 'perawat'));
    }

    public function edit()
    {
        $user = Auth::user();
        $perawat = Perawat::firstOrNew(['id_user' => $user->iduser]);

        return view('perawat.profil.edit', compact('user', 'perawat'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama'                => 'required|string|max:255',
            'alamat'              => 'required|string|max:100',
            'no_hp'               => 'required|string|max:45',
            'jenis_kelamin'       => 'required|in:L,P',
            'pendidikan'          => 'required|string|max:100',
            'password'            => 'nullable|string|min:6',
        ]);

        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            
            $userData = ['nama' => $request->nama];
            if ($request->filled('password')) {
                $userData['password'] = bcrypt($request->password);
            }
            
            $user->update($userData);

            Perawat::updateOrCreate(
                ['id_user' => $user->iduser],
                [
                    'alamat'              => $request->alamat,
                    'no_hp'               => $request->no_hp,
                    'jenis_kelamin'       => $request->jenis_kelamin,
                    'pendidikan_terakhir' => $request->pendidikan_terakhir,
                ]
            );

            return redirect()->route('perawat.profil.index')
                             ->with('success', 'Profil Anda berhasil diperbarui.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update profil: ' . $e->getMessage());
        }
    }
}