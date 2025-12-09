@extends('layouts.main')
@section('title', 'Profil Saya')

@section('content')
<div class="content-box">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">Profil Saya</h1>
        <a href="{{ route('perawat.profil.edit') }}" class="btn btn-primary">
            <i class="fas fa-edit mr-2"></i> Edit Profil
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <div style="width: 120px; height: 120px; background-color: #e2e8f0; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user-nurse fa-4x text-secondary"></i>
                        </div>
                    </div>
                    
                    <h3 class="mb-1 font-weight-bold text-dark">{{ $user->nama }}</h3>
                    
                    <p class="text-muted mb-0" style="font-size: 1.1em;">
                        {{ $perawat->pendidikan_terakhir ?? 'Perawat' }}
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
                    <strong> -- Informasi Pribadi & Kontak -- </strong>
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
                        <div class="col-sm-4 text-secondary font-weight-bold"><b>No. Handphone :</b></div>
                        <br>
                        <div class="col-sm-8 text-dark font-weight-bold">
                            {{ $perawat->no_hp ?? '-' }}
                        </div>
                    </div>
                    <hr class="my-2">

                    <div class="row mb-3 mt-3">
                        <div class="col-sm-4 text-secondary font-weight-bold"><b>Jenis Kelamin :</b></div>
                        <br>
                        <div class="col-sm-8">
                            @if(optional($perawat)->jenis_kelamin == 'L') 
                                <span class="badge badge-primary px-3 py-2">Laki-laki</span>
                            @elseif(optional($perawat)->jenis_kelamin == 'P') 
                                <span class="badge badge-warning px-3 py-2">Perempuan</span>
                            @else 
                                <span class="text-muted">-</span> 
                            @endif
                        </div>
                    </div>
                    <hr class="my-2">

                    <div class="row mb-3 mt-3">
                        <div class="col-sm-4 text-secondary font-weight-bold"><b>Alamat Rumah :</b></div>
                        <br>
                        <div class="col-sm-8 text-dark">
                            {{ $perawat->alamat ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection