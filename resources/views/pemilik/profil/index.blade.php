@extends('layouts.main')
@section('title', 'Profil Saya')

@section('content')
<div class="content-box">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">Profil Saya</h1>
    </div>

    <div class="row">
        
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <div style="width: 120px; height: 120px; background-color: #e2e8f0; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user fa-4x text-secondary"></i>
                        </div>
                    </div>
                    
                    <h3 class="mb-1 font-weight-bold text-dark">{{ $user->nama }}</h3>
                    
                    <p class="text-muted mb-0" style="font-size: 1.1em;">
                        Pemilik Hewan
                    </p>
                    
                    <hr class="w-50 mx-auto my-4">
                    <div class="text-muted small">
                        Terdaftar sejak: {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-header bg-light font-weight-bold py-3">
                    <strong> -- Informasi Kontak & Alamat -- </strong>
                </div>
                <div class="card-body p-4">

                <br>

                <hr class="w-50 mx-auto my-4">
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 text-secondary font-weight-bold"><b>Email :</b></div>
                        <br>
                        <div class="col-sm-8 text-dark">{{ $user->email }}</div>
                    </div>
                    <hr class="my-2">

                    <div class="row mb-3 mt-3">
                        <div class="col-sm-4 text-secondary font-weight-bold"><b>No. WhatsApp :</b></div>
                        <br>
                        <div class="col-sm-8 text-dark font-weight-bold">
                            {{ $pemilik->no_wa ?? '-' }}
                        </div>
                    </div>
                    <hr class="my-2">

                    <div class="row mb-3 mt-3">
                        <div class="col-sm-4 text-secondary font-weight-bold"><b>Alamat Rumah :</b></div>
                        <br>
                        <div class="col-sm-8 text-dark">
                            {{ $pemilik->alamat ?? '-' }}
                        </div>
                    </div>

                    <div class="alert alert-info mt-4 mb-0" style="font-size: 0.9em;">
                        <i class="fas fa-info-circle mr-1"></i>
                        Jika ingin mengubah data diri atau nomor telepon, silakan hubungi Resepsionis Klinik.
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection