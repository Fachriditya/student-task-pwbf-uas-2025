<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TemuDokter;
use App\Models\Pemilik;
use App\Models\Pet;
use Carbon\Carbon;

class TemuDokterController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $tanggal = $request->input('tanggal', date('Y-m-d'));

        $pemilik = Pemilik::where('iduser', $user->iduser)->first();

        if (!$pemilik) {
            $jadwal = collect();
        } else {
            $petIds = Pet::where('idpemilik', $pemilik->idpemilik)->pluck('idpet');

            $query = TemuDokter::with(['pet', 'dokter.user'])
                                ->whereIn('idpet', $petIds);

            if ($request->has('tanggal')) {
                $query->whereDate('waktu_daftar', $tanggal);
            }

            $jadwal = $query->orderBy('waktu_daftar', 'desc')
                            ->get();
        }

        return view('pemilik.temu-dokter.index', compact('jadwal', 'tanggal'));
    }
}