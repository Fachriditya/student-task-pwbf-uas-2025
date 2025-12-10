<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TemuDokter;
use App\Models\Pet;
use App\Models\RoleUser;
use Carbon\Carbon;

class TemuDokterController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal');

        $query = TemuDokter::with(['pet.pemilik.user', 'dokter.user', 'rekamMedis']);

        if ($tanggal) {
            $query->whereDate('waktu_daftar', $tanggal);
        }

        $temuDokter = $query->orderBy('waktu_daftar', 'desc')
                            ->orderBy('no_urut', 'asc')
                            ->get();

        return view('admin.temu-dokter.index', compact('temuDokter', 'tanggal'));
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
            $waktuFix = Carbon::parse($request->waktu_daftar)->format('Y-m-d H:i:s');

            TemuDokter::create([
                'idpet'        => $request->idpet,
                'idrole_user'  => $request->idrole_user,
                'waktu_daftar' => $waktuFix,
                'no_urut'      => $request->no_urut,
                'status'       => 'P',
            ]);

            return redirect()->route('admin.temu-dokter.index')
                             ->with('success', 'Reservasi berhasil dibuat.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $reservasi = TemuDokter::findOrFail($id);
        
        if ($reservasi->status == 'S') {
            return back()->with('error', 'Reservasi yang sudah selesai tidak dapat diedit.');
        }

        $pets = Pet::with('pemilik.user')->get();
        $dokter = RoleUser::with('user')->where('idrole', 2)->get();
        return view('admin.temu-dokter.edit', compact('reservasi', 'pets', 'dokter'));
    }

    public function update(Request $request, $id)
    {
        $reservasi = TemuDokter::findOrFail($id);

        if ($request->status == 'C' && count($request->all()) <= 4) {
            try {
                if ($reservasi->status == 'S') {
                    return back()->with('error', 'Reservasi selesai tidak bisa dibatalkan.');
                }
                $reservasi->update(['status' => 'C']);
                return redirect()->route('admin.temu-dokter.index')
                                 ->with('success', 'Reservasi berhasil dibatalkan.');
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal: ' . $e->getMessage());
            }
        }

        $request->validate([
            'idpet'        => 'required|exists:pet,idpet',
            'idrole_user'  => 'required|exists:role_user,idrole_user',
            'waktu_daftar' => 'required|date',
            'no_urut'      => 'required|integer',
            'status'       => 'required|in:P,C',
        ]);

        try {
            $waktuFix = Carbon::parse($request->waktu_daftar)->format('Y-m-d H:i:s');
            
            if($reservasi->status == 'S') {
                return back()->with('error', 'Data tidak dapat diubah.');
            }

            $reservasi->update([
                'idpet'        => $request->idpet,
                'idrole_user'  => $request->idrole_user,
                'waktu_daftar' => $waktuFix,
                'no_urut'      => $request->no_urut,
                'status'       => $request->status,
            ]);

            return redirect()->route('admin.temu-dokter.index')
                             ->with('success', 'Data berhasil diupdate.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            TemuDokter::findOrFail($id)->delete();
            return redirect()->route('admin.temu-dokter.index')->with('success', 'Data dihapus permanen.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }
}