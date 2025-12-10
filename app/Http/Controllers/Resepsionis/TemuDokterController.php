<?php

namespace App\Http\Controllers\Resepsionis;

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
        $tanggal = $request->input('tanggal', date('Y-m-d'));

        $temuDokter = TemuDokter::with(['pet.pemilik.user', 'dokter.user', 'rekamMedis'])
                                ->whereDate('waktu_daftar', $tanggal) // Filter Wajib
                                ->orderBy('waktu_daftar', 'asc')
                                ->orderBy('no_urut', 'asc')
                                ->get();

        return view('resepsionis.temu-dokter.index', compact('temuDokter', 'tanggal'));
    }

    public function create()
    {
        $pets = Pet::with('pemilik.user')->get();
        $dokter = RoleUser::with('user')->where('idrole', 2)->get();
        return view('resepsionis.temu-dokter.create', compact('pets', 'dokter'));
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

            return redirect()->route('resepsionis.temu-dokter.index')
                             ->with('success', 'Reservasi berhasil dibuat.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $reservasi = TemuDokter::findOrFail($id);
        
        if ($reservasi->status == 'S') {
            return back()->with('error', 'Reservasi sudah selesai, tidak bisa diedit.');
        }

        $pets = Pet::with('pemilik.user')->get();
        $dokter = RoleUser::with('user')->where('idrole', 2)->get();
        
        return view('resepsionis.temu-dokter.edit', compact('reservasi', 'pets', 'dokter'));
    }

    public function update(Request $request, $id)
    {
        $reservasi = TemuDokter::findOrFail($id);

        if ($request->status == 'C' && count($request->all()) <= 6) { 
            try {
                if ($reservasi->status == 'S') {
                    return back()->with('error', 'Gagal: Status sudah selesai.');
                }
                $reservasi->update(['status' => 'C']);
                return redirect()->route('resepsionis.temu-dokter.index')
                                 ->with('success', 'Reservasi dibatalkan.');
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

            return redirect()->route('resepsionis.temu-dokter.index')
                             ->with('success', 'Data berhasil diupdate.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }
}