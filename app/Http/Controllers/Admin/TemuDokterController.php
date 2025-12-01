<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TemuDokter;
use App\Models\Pet;
use App\Models\RoleUser;

class TemuDokterController extends Controller
{
    public function index()
    {
        $temuDokter = TemuDokter::with(['pet.pemilik.user', 'dokter.user'])
                        ->orderBy('waktu_daftar', 'desc')
                        ->get();

        return view('admin.temu-dokter.index', compact('temuDokter'));
    }

    public function create()
    {
        $pets = Pet::with('pemilik.user')->get();
        
        $dokter = RoleUser::with('user')->where('idrole', 2)->get();

        return view('admin.temu-dokter.create', compact('pets', 'dokter'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idpet'        => 'required|exists:pet,idpet',
            'idrole_user'  => 'required|exists:role_user,idrole_user',
            'waktu_daftar' => 'required|date',
            'no_urut'      => 'required|integer',
        ]);

        try {
            TemuDokter::create([
                'idpet'        => $request->idpet,
                'idrole_user'  => $request->idrole_user,
                'waktu_daftar' => $request->waktu_daftar,
                'no_urut'      => $request->no_urut,
                'status'       => 'Menunggu',
            ]);

            return redirect()->route('admin.temu-dokter.index')
                             ->with('success', 'Reservasi berhasil dibuat manual.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $reservasi = TemuDokter::findOrFail($id);
        $pets = Pet::with('pemilik.user')->get();
        $dokter = RoleUser::with('user')->where('idrole', 2)->get();

        return view('admin.temu-dokter.edit', compact('reservasi', 'pets', 'dokter'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'idpet'        => 'required|exists:pet,idpet',
            'idrole_user'  => 'required|exists:role_user,idrole_user',
            'waktu_daftar' => 'required|date',
            'no_urut'      => 'required|integer',
            'status'       => 'required|in:Menunggu,Diperiksa,Selesai,Batal',
        ]);

        try {
            $reservasi = TemuDokter::findOrFail($id);
            $reservasi->update([
                'idpet'        => $request->idpet,
                'idrole_user'  => $request->idrole_user,
                'waktu_daftar' => $request->waktu_daftar,
                'no_urut'      => $request->no_urut,
                'status'       => $request->status,
            ]);

            return redirect()->route('admin.temu-dokter.index')
                             ->with('success', 'Data reservasi berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            TemuDokter::findOrFail($id)->delete();
            return redirect()->route('admin.temu-dokter.index')
                             ->with('success', 'Data reservasi berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}