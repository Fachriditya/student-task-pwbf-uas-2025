<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Dokter;
use App\Models\Perawat;
use App\Models\JenisHewan;
use App\Models\RasHewan;
use App\Models\Pemilik;
use App\Models\Pet;
use App\Models\Kategori;
use App\Models\KategoriKlinis;
use App\Models\TindakanTerapi;
use App\Models\TemuDokter;
use App\Models\RekamMedis;
use App\Models\DetailRekamMedis;

class DashboardAdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index', [
            'totalUser'             => User::count(),
            'totalRole'             => Role::count(),
            'totalDokter'           => Dokter::count(),
            'totalPerawat'          => Perawat::count(),
            'totalJenis'            => JenisHewan::count(),
            'totalRas'              => RasHewan::count(),
            'totalPemilik'          => Pemilik::count(),
            'totalPet'              => Pet::count(),
            'totalKategori'         => Kategori::count(),
            'totalKategoriKlinis'   => KategoriKlinis::count(),
            'totalTindakanTerapi'   => TindakanTerapi::count(),
            'totalTemuDokter'       => TemuDokter::count(),
            'totalRekamMedis'       => RekamMedis::count(),
            'totalDetailRekamMedis' => DetailRekamMedis::count(),
        ]);
    }
}