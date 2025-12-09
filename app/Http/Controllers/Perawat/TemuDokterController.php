<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\TemuDokter;

class TemuDokterController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::today()->format('Y-m-d'));

        $jadwal = TemuDokter::with(['pet.pemilik.user', 'dokter.user'])
                            ->whereDate('waktu_daftar', $tanggal)
                            ->orderBy('waktu_daftar', 'asc')
                            ->orderBy('no_urut', 'asc')
                            ->get();

        return view('perawat.temu-dokter.index', compact('jadwal', 'tanggal'));
    }
}