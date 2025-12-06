<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\TemuDokter;
use App\Models\RoleUser;

class TemuDokterController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $dokterRoleUser = RoleUser::where('iduser', $user->iduser)
                                  ->where('idrole', 2)
                                  ->first();

        if (!$dokterRoleUser) {
            return back()->with('error', 'Akun Anda tidak terdaftar sebagai Dokter.');
        }

        $tanggal = $request->input('tanggal', Carbon::today()->format('Y-m-d'));

        $jadwal = TemuDokter::with(['pet.pemilik.user'])
                    ->where('idrole_user', $dokterRoleUser->idrole_user)
                    ->whereDate('waktu_daftar', $tanggal)
                    ->orderBy('no_urut', 'asc')
                    ->get();

        return view('dokter.temu-dokter.index', compact('jadwal', 'tanggal'));
    }
}