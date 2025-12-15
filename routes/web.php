<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Site\SiteController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\JenisHewanController;
use App\Http\Controllers\Admin\RasHewanController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\KategoriKlinisController;
use App\Http\Controllers\Admin\TindakanTerapiController;
use App\Http\Controllers\Admin\PetController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DokterController as AdminDokterController;
use App\Http\Controllers\Admin\PerawatController as AdminPerawatController;
use App\Http\Controllers\Admin\PemilikController;
use App\Http\Controllers\Admin\TemuDokterController as AdminTemuDokterController;
use App\Http\Controllers\Admin\RekamMedisController as AdminRekamMedis;
use App\Http\Controllers\Resepsionis\DashboardResepsionisController;

use App\Http\Controllers\Dokter\DashboardDokterController;
use App\Http\Controllers\Dokter\DokterController as DokterDokterController;
use App\Http\Controllers\Dokter\TemuDokterController as DokterTemuDokterController;
use App\Http\Controllers\Dokter\RekamMedisController as DokterRekamMedis;
use App\Http\Controllers\Dokter\PetController as DokterPetController;

use App\Http\Controllers\Perawat\DashboardPerawatController;
use App\Http\Controllers\Perawat\PerawatController as PerawatPerawatController;
use App\Http\Controllers\Perawat\TemuDokterController as PerawatTemuDokterController;
use App\Http\Controllers\Perawat\RekamMedisController as PerawatRekamMedis;
use App\Http\Controllers\Perawat\PetController as PerawatPetController;

use App\Http\Controllers\Resepsionis\TemuDokterController as ResepsionisTemuDokterController;
use App\Http\Controllers\Resepsionis\PemilikController as ResepsionisPemilikController;
use App\Http\Controllers\Resepsionis\PetController as ResepsionisPetController;

use App\Http\Controllers\Pemilik\DashboardPemilikController;
use App\Http\Controllers\Pemilik\PemilikController as PemilikPemilikController;
use App\Http\Controllers\Pemilik\PetController as PemilikPetController;
use App\Http\Controllers\Pemilik\TemuDokterController as PemilikTemuDokterController;
use App\Http\Controllers\Pemilik\RekamMedisController as PemilikRekamMedisController;

Route::get('/', [SiteController::class, 'index'])->name('site.home');

Route::get('/tentang-kami', function () {
    return view('site.tentang-kami');
})->name('site.tentang-kami');

Route::get('/layanan', function () {
    return view('site.layanan');
})->name('site.layanan');

Route::get('/kontak', function () {
    return view('site.kontak');
})->name('site.kontak');

Route::get('/cek-koneksi', [SiteController::class, 'cekKoneksi'])->name('site.cek-koneksi');

Auth::routes();

Route::group(['prefix' => 'admin', 'middleware' => 'isAdmin'], function () {
    
    Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard.index');

    Route::get('/user', [UserController::class, 'index'])->name('admin.user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('admin.user.create');
    Route::post('/user', [UserController::class, 'store'])->name('admin.user.store');
    Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('admin.user.edit');
    Route::put('/user/{id}', [UserController::class, 'update'])->name('admin.user.update');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('admin.user.destroy');

    Route::get('/role', [RoleController::class, 'index'])->name('admin.role.index');
    Route::get('/role/create', [RoleController::class, 'create'])->name('admin.role.create');
    Route::post('/role', [RoleController::class, 'store'])->name('admin.role.store');
    Route::get('/role/{id}/edit', [RoleController::class, 'edit'])->name('admin.role.edit');
    Route::put('/role/{id}', [RoleController::class, 'update'])->name('admin.role.update');
    Route::delete('/role/{id}', [RoleController::class, 'destroy'])->name('admin.role.destroy');

    Route::get('/dokter', [AdminDokterController::class, 'index'])->name('admin.dokter.index');
    Route::get('/dokter/create', [AdminDokterController::class, 'create'])->name('admin.dokter.create');
    Route::post('/dokter', [AdminDokterController::class, 'store'])->name('admin.dokter.store');
    Route::get('/dokter/{id}/edit', [AdminDokterController::class, 'edit'])->name('admin.dokter.edit');
    Route::put('/dokter/{id}', [AdminDokterController::class, 'update'])->name('admin.dokter.update');
    Route::delete('/dokter/{id}', [AdminDokterController::class, 'destroy'])->name('admin.dokter.destroy');

    Route::get('/perawat', [AdminPerawatController::class, 'index'])->name('admin.perawat.index');
    Route::get('/perawat/create', [AdminPerawatController::class, 'create'])->name('admin.perawat.create');
    Route::post('/perawat', [AdminPerawatController::class, 'store'])->name('admin.perawat.store');
    Route::get('/perawat/{id}/edit', [AdminPerawatController::class, 'edit'])->name('admin.perawat.edit');
    Route::put('/perawat/{id}', [AdminPerawatController::class, 'update'])->name('admin.perawat.update');
    Route::delete('/perawat/{id}', [AdminPerawatController::class, 'destroy'])->name('admin.perawat.destroy');
    
    Route::get('/jenis-hewan', [JenisHewanController::class, 'index'])->name('admin.jenis-hewan.index');
    Route::get('/jenis-hewan/create', [JenisHewanController::class, 'create'])->name('admin.jenis-hewan.create');
    Route::post('/jenis-hewan/store', [JenisHewanController::class, 'store'])->name('admin.jenis-hewan.store');
    Route::get('/jenis-hewan/{id}/edit', [JenisHewanController::class, 'edit'])->name('admin.jenis-hewan.edit');
    Route::put('/jenis-hewan/{id}', [JenisHewanController::class, 'update'])->name('admin.jenis-hewan.update');
    Route::delete('/jenis-hewan/{id}', [JenisHewanController::class, 'destroy'])->name('admin.jenis-hewan.destroy');

    Route::get('/ras-hewan', [RasHewanController::class, 'index'])->name('admin.ras-hewan.index');
    Route::get('/ras-hewan/create', [RasHewanController::class, 'create'])->name('admin.ras-hewan.create');
    Route::post('/ras-hewan', [RasHewanController::class, 'store'])->name('admin.ras-hewan.store');
    Route::get('/ras-hewan/{id}/edit', [RasHewanController::class, 'edit'])->name('admin.ras-hewan.edit');
    Route::put('/ras-hewan/{id}', [RasHewanController::class, 'update'])->name('admin.ras-hewan.update');
    Route::delete('/ras-hewan/{id}', [RasHewanController::class, 'destroy'])->name('admin.ras-hewan.destroy');

    Route::get('/pemilik', [PemilikController::class, 'index'])->name('admin.pemilik.index');
    Route::get('/pemilik/create', [PemilikController::class, 'create'])->name('admin.pemilik.create');
    Route::post('/pemilik', [PemilikController::class, 'store'])->name('admin.pemilik.store');
    Route::get('/pemilik/{id}/edit', [PemilikController::class, 'edit'])->name('admin.pemilik.edit');
    Route::put('/pemilik/{id}', [PemilikController::class, 'update'])->name('admin.pemilik.update');
    Route::delete('/pemilik/{id}', [PemilikController::class, 'destroy'])->name('admin.pemilik.destroy');

    Route::get('/pet', [PetController::class, 'index'])->name('admin.pet.index');
    Route::get('/pet/create', [PetController::class, 'create'])->name('admin.pet.create');
    Route::post('/pet', [PetController::class, 'store'])->name('admin.pet.store');  
    Route::get('/pet/{id}/edit', [PetController::class, 'edit'])->name('admin.pet.edit');
    Route::put('/pet/{id}', [PetController::class, 'update'])->name('admin.pet.update');
    Route::delete('/pet/{id}', [PetController::class, 'destroy'])->name('admin.pet.destroy');

    Route::get('/kategori', [KategoriController::class, 'index'])->name('admin.kategori.index');
    Route::get('/kategori/create', [KategoriController::class, 'create'])->name('admin.kategori.create');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('admin.kategori.store');
    Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('admin.kategori.edit');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('admin.kategori.update');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');

    Route::get('/kategori-klinis', [KategoriKlinisController::class, 'index'])->name('admin.kategori-klinis.index');
    Route::get('/kategori-klinis/create', [KategoriKlinisController::class, 'create'])->name('admin.kategori-klinis.create');
    Route::post('/kategori-klinis', [KategoriKlinisController::class, 'store'])->name('admin.kategori-klinis.store');
    Route::get('/kategori-klinis/{id}/edit', [KategoriKlinisController::class, 'edit'])->name('admin.kategori-klinis.edit');
    Route::put('/kategori-klinis/{id}', [KategoriKlinisController::class, 'update'])->name('admin.kategori-klinis.update');
    Route::delete('/kategori-klinis/{id}', [KategoriKlinisController::class, 'destroy'])->name('admin.kategori-klinis.destroy');

    Route::get('/tindakan-terapi', [TindakanTerapiController::class, 'index'])->name('admin.tindakan-terapi.index');
    Route::get('/tindakan-terapi/create', [TindakanTerapiController::class, 'create'])->name('admin.tindakan-terapi.create');
    Route::post('/tindakan-terapi', [TindakanTerapiController::class, 'store'])->name('admin.tindakan-terapi.store');
    Route::get('/tindakan-terapi/{id}/edit', [TindakanTerapiController::class, 'edit'])->name('admin.tindakan-terapi.edit');
    Route::put('/tindakan-terapi/{id}', [TindakanTerapiController::class, 'update'])->name('admin.tindakan-terapi.update');
    Route::delete('/tindakan-terapi/{id}', [TindakanTerapiController::class, 'destroy'])->name('admin.tindakan-terapi.destroy');

    Route::get('/temu-dokter', [AdminTemuDokterController::class, 'index'])->name('admin.temu-dokter.index');
    Route::get('/temu-dokter/create', [AdminTemuDokterController::class, 'create'])->name('admin.temu-dokter.create');
    Route::post('/temu-dokter', [AdminTemuDokterController::class, 'store'])->name('admin.temu-dokter.store');
    Route::get('/temu-dokter/{id}/edit', [AdminTemuDokterController::class, 'edit'])->name('admin.temu-dokter.edit');
    Route::put('/temu-dokter/{id}', [AdminTemuDokterController::class, 'update'])->name('admin.temu-dokter.update');
    Route::delete('/temu-dokter/{id}', [AdminTemuDokterController::class, 'destroy'])->name('admin.temu-dokter.destroy');

    Route::get('/rekam-medis', [AdminRekamMedis::class, 'index'])->name('admin.rekam-medis.index');
    Route::get('/rekam-medis/create', [AdminRekamMedis::class, 'create'])->name('admin.rekam-medis.create');
    Route::post('/rekam-medis', [AdminRekamMedis::class, 'store'])->name('admin.rekam-medis.store');
    Route::get('/rekam-medis/{id}', [AdminRekamMedis::class, 'show'])->name('admin.rekam-medis.show');
    Route::get('/rekam-medis/{id}/edit', [AdminRekamMedis::class, 'edit'])->name('admin.rekam-medis.edit');
    Route::put('/rekam-medis/{id}', [AdminRekamMedis::class, 'update'])->name('admin.rekam-medis.update');
    Route::delete('/rekam-medis/{id}', [AdminRekamMedis::class, 'destroy'])->name('admin.rekam-medis.destroy');
    
});

Route::middleware(['isResepsionis'])
    ->prefix('resepsionis') 
    ->group(function () {
    Route::get('/dashboard', [DashboardResepsionisController::class, 'index'])->name('resepsionis.dashboard.index');

    Route::get('/temu-dokter', [ResepsionisTemuDokterController::class, 'index'])->name('resepsionis.temu-dokter.index');
    Route::get('/temu-dokter/create', [ResepsionisTemuDokterController::class, 'create'])->name('resepsionis.temu-dokter.create');
    Route::post('/temu-dokter', [ResepsionisTemuDokterController::class, 'store'])->name('resepsionis.temu-dokter.store');
    Route::get('/temu-dokter/{id}/edit', [ResepsionisTemuDokterController::class, 'edit'])->name('resepsionis.temu-dokter.edit');
    Route::put('/temu-dokter/{id}', [ResepsionisTemuDokterController::class, 'update'])->name('resepsionis.temu-dokter.update');
    Route::delete('/temu-dokter/{id}', [ResepsionisTemuDokterController::class, 'destroy'])->name('resepsionis.temu-dokter.destroy');

    Route::get('/pemilik', [ResepsionisPemilikController::class, 'index'])->name('resepsionis.pemilik.index');
    Route::get('/pemilik/create', [ResepsionisPemilikController::class, 'create'])->name('resepsionis.pemilik.create');
    Route::post('/pemilik', [ResepsionisPemilikController::class, 'store'])->name('resepsionis.pemilik.store');
    Route::get('/pemilik/{id}/edit', [ResepsionisPemilikController::class, 'edit'])->name('resepsionis.pemilik.edit');
    Route::put('/pemilik/{id}', [ResepsionisPemilikController::class, 'update'])->name('resepsionis.pemilik.update');
    Route::delete('/pemilik/{id}', [ResepsionisPemilikController::class, 'destroy'])->name('resepsionis.pemilik.destroy');

    Route::get('/pet', [ResepsionisPetController::class, 'index'])->name('resepsionis.pet.index');
    Route::get('/pet/create', [ResepsionisPetController::class, 'create'])->name('resepsionis.pet.create');
    Route::post('/pet', [ResepsionisPetController::class, 'store'])->name('resepsionis.pet.store');
    Route::get('/pet/{id}/edit', [ResepsionisPetController::class, 'edit'])->name('resepsionis.pet.edit');
    Route::put('/pet/{id}', [ResepsionisPetController::class, 'update'])->name('resepsionis.pet.update');
    Route::delete('/pet/{id}', [ResepsionisPetController::class, 'destroy'])->name('resepsionis.pet.destroy');
});

Route::middleware(['isPerawat'])
    ->prefix('perawat') 
    ->group(function () {
    Route::get('/dashboard', [DashboardPerawatController::class, 'index'])->name('perawat.dashboard.index');

    Route::get('/profil', [PerawatPerawatController::class, 'index'])->name('perawat.profil.index');
    Route::get('/profil/edit', [PerawatPerawatController::class, 'edit'])->name('perawat.profil.edit');
    Route::put('/profil', [PerawatPerawatController::class, 'update'])->name('perawat.profil.update');

    Route::get('/temu-dokter', [PerawatTemuDokterController::class, 'index'])->name('perawat.temu-dokter.index');

    Route::get('/rekam-medis', [PerawatRekamMedis::class, 'index'])->name('perawat.rekam-medis.index');
    Route::get('/rekam-medis/create', [PerawatRekamMedis::class, 'create'])->name('perawat.rekam-medis.create');
    Route::post('/rekam-medis', [PerawatRekamMedis::class, 'store'])->name('perawat.rekam-medis.store');
    Route::get('/rekam-medis/{id}', [PerawatRekamMedis::class, 'show'])->name('perawat.rekam-medis.show');
    Route::get('/rekam-medis/{id}/edit', [PerawatRekamMedis::class, 'edit'])->name('perawat.rekam-medis.edit');
    Route::put('/rekam-medis/{id}', [PerawatRekamMedis::class, 'update'])->name('perawat.rekam-medis.update');
    Route::delete('/rekam-medis/{id}', [PerawatRekamMedis::class, 'destroy'])->name('perawat.rekam-medis.destroy');

    Route::get('/pet', [PerawatPetController::class, 'index'])->name('perawat.pet.index');

});

Route::middleware(['isDokter'])
    ->prefix('dokter') 
    ->group(function () {
    
    Route::get('/dashboard', [DashboardDokterController::class, 'index'])->name('dokter.dashboard.index');

    Route::get('/profil', [DokterDokterController::class, 'index'])->name('dokter.profil.index');
    Route::get('/profil/edit', [DokterDokterController::class, 'edit'])->name('dokter.profil.edit');
    Route::put('/profil', [DokterDokterController::class, 'update'])->name('dokter.profil.update');

    Route::get('/temu-dokter', [DokterTemuDokterController::class, 'index'])->name('dokter.temu-dokter.index');

    Route::get('/rekam-medis', [DokterRekamMedis::class, 'index'])->name('dokter.rekam-medis.index');
    Route::get('/rekam-medis/create', [DokterRekamMedis::class, 'create'])->name('dokter.rekam-medis.create');
    Route::post('/rekam-medis', [DokterRekamMedis::class, 'store'])->name('dokter.rekam-medis.store');
    Route::get('/rekam-medis/{id}', [DokterRekamMedis::class, 'show'])->name('dokter.rekam-medis.show');
    Route::get('/rekam-medis/{id}/edit', [DokterRekamMedis::class, 'edit'])->name('dokter.rekam-medis.edit');
    Route::put('/rekam-medis/{id}', [DOkterRekamMedis::class, 'update'])->name('dokter.rekam-medis.update');
    Route::delete('/rekam-medis/{id}', [DokterRekamMedis::class, 'destroy'])->name('dokter.rekam-medis.destroy');

    Route::get('/pet', [DokterPetController::class, 'index'])->name('dokter.pet.index');
});

Route::middleware(['isPemilik'])
    ->prefix('pemilik') 
    ->group(function () {

    Route::get('/dashboard', [DashboardPemilikController::class, 'index'])->name('pemilik.dashboard.index');

    Route::get('/profil', [PemilikPemilikController::class, 'index'])->name('pemilik.profil.index');

    Route::get('/temu-dokter', [PemilikTemuDokterController::class, 'index'])->name('pemilik.temu-dokter.index');

    Route::get('/pet', [PemilikPetController::class, 'index'])->name('pemilik.pet.index');

    Route::get('/rekam-medis', [PemilikRekamMedisController::class, 'index'])->name('pemilik.rekam-medis.index');
    Route::get('/rekam-medis/{id}', [PemilikRekamMedisController::class, 'show'])->name('pemilik.rekam-medis.show');

});