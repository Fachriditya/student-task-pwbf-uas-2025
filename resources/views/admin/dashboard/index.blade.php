@extends('layouts.main')
@section('title', 'Dashboard Admin')
@section('content')
    
    <div class="content-box mb-4">
        <h1>Halo, Admin!</h1>
        <p>
            Selamat datang di halaman Admin. Anda login sebagai 
            <strong>{{ session('user_role_name', 'Administrator') }}</strong>.
        </p>
    </div>

    <div class="content-box mb-4">   
        <h4 class="section-title admin-title">Data Administrasi</h4>
        <div class="stat-grid">
            <div class="stat-card admin-card">
                <h5>Total User</h5>
                <h2>{{ $totalUser }}</h2>
            </div>
            <div class="stat-card admin-card">
                <h5>Total Role</h5>
                <h2>{{ $totalRole }}</h2>
            </div>
        </div>
    </div>

    <div class="content-box mb-4">   
        <h4 class="section-title pegawai-title">Data Pegawai</h4>
        <div class="stat-grid">
            <div class="stat-card pegawai-card">
                <h5>Total Dokter</h5>
                <h2>{{ $totalDokter }}</h2>
            </div>
            <div class="stat-card pegawai-card">
                <h5>Total Perawat</h5>
                <h2>{{ $totalPerawat }}</h2>
            </div>
        </div>
    </div>

    <div class="content-box mb-4">   
        <h4 class="section-title master-title">Data Master</h4>
        <div class="stat-grid">
            
            <div class="stat-card master-card">
                <h5>Jenis Hewan</h5>
                <h2>{{ $totalJenis }}</h2>
            </div>
            <div class="stat-card master-card">
                <h5>Ras Hewan</h5>
                <h2>{{ $totalRas }}</h2>
            </div>
            <div class="stat-card master-card">
                <h5>Pemilik</h5>
                <h2>{{ $totalPemilik }}</h2>
            </div>
            <div class="stat-card master-card">
                <h5>Pasien (Pet)</h5>
                <h2>{{ $totalPet }}</h2>
            </div>
            <div class="stat-card master-card">
                <h5>Kategori</h5>
                <h2>{{ $totalKategori }}</h2>
            </div>
            <div class="stat-card master-card">
                <h5>Kategori Klinis</h5>
                <h2>{{ $totalKategoriKlinis }}</h2>
            </div>
            <div class="stat-card master-card">
                <h5>Tindakan/Obat</h5>
                <h2>{{ $totalTindakanTerapi }}</h2>
            </div>

        </div>
    </div>

    <div class="content-box">   
        <h4 class="section-title transaksi-title">Data Transaksi</h4>
        <div class="stat-grid">
            <div class="stat-card transaksi-card">
                <h5>Total Temu Dokter</h5>
                <h2>{{ $totalTemuDokter }}</h2>
            </div>
            <div class="stat-card transaksi-card">
                <h5>Total Rekam Medis</h5>
                <h2>{{ $totalRekamMedis }}</h2>
            </div>
            <div class="stat-card transaksi-card">
                <h5>Total Detail Rekam Medis</h5>
                <h2>{{ $totalDetailRekamMedis }}</h2>
            </div>
        </div>
    </div>

@endsection