<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Dokter;
use App\Models\User;

class DokterController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $dokter = Dokter::where('id_user', $user->iduser)->first();

        return view('dokter.profil.index', compact('user', 'dokter'));
    }

    public function edit()
    {
        $user = Auth::user();
        $dokter = Dokter::firstOrNew(['id_user' => $user->iduser]);

        return view('dokter.profil.edit', compact('user', 'dokter'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'alamat'        => 'required|string|max:100',
            'no_hp'         => 'required|string|max:45',
            'bidang_dokter' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'password'      => 'nullable|string|min:6',
        ]);

        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            
            $userData = ['nama' => $request->nama];
            if ($request->filled('password')) {
                $userData['password'] = bcrypt($request->password);
            }
            $user->update($userData);

            Dokter::updateOrCreate(
                ['id_user' => $user->iduser],
                [
                    'alamat'        => $request->alamat,
                    'no_hp'         => $request->no_hp,
                    'bidang_dokter' => $request->bidang_dokter,
                    'jenis_kelamin' => $request->jenis_kelamin,
                ]
            );

            return redirect()->route('dokter.profil.index')
                             ->with('success', 'Profil Anda berhasil diperbarui.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update profil: ' . $e->getMessage());
        }
    }
}