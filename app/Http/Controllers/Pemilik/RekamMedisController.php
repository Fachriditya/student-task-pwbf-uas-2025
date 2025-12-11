<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RekamMedis;

class RekamMedisController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $rekamMedis = RekamMedis::with([
                'reservasi.pet',
                'dokter.user'
            ])
            ->whereHas('reservasi.pet.pemilik', function($query) use ($userId) {
                $query->where('iduser', $userId);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pemilik.rekam-medis.index', compact('rekamMedis'));
    }

    public function show($id)
    {
        $userId = Auth::id();

        $rekamMedis = RekamMedis::with([
                'reservasi.pet.jenisHewan',
                'reservasi.pet.rasHewan',
                'dokter.user',
                'details.tindakan'
            ])
            ->whereHas('reservasi.pet.pemilik', function($query) use ($userId) {
                $query->where('iduser', $userId);
            })
            ->findOrFail($id);

        return view('pemilik.rekam-medis.show', compact('rekamMedis'));
    }
}