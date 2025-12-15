@extends('layouts.main')
@section('title', 'Data Pasien (Pet)')

@section('content')

    <div class="content-box">

        <h1 class="page-title">Data Pasien (Pet)</h1>
        <p>Daftar seluruh hewan peliharaan yang terdaftar di klinik.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <table class="data-table" style="table-layout: auto;">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">ID</th>
                    <th>Nama Pet</th>
                    <th>Pemilik</th>
                    <th>Jenis & Ras</th>
                    <th>Gender</th>
                    <th style="min-width: 100px;">Tgl Lahir</th>
                    <th class="text-center" style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pets as $pet)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $pet->nama }}</strong><br>
                            <small class="text-muted" style="color: #666;">{{ $pet->warna_tanda }}</small>
                        </td>
                        <td>{{ $pet->pemilik->user->nama ?? 'Unknown' }}</td> 
                        <td>
                            {{ $pet->rasHewan->jenisHewan->nama_jenis_hewan ?? '-' }} <br>
                            <small style="color: #666;">({{ $pet->rasHewan->nama_ras ?? '-' }})</small>
                        </td>
                        <td>
                            @if($pet->jenis_kelamin == 'J') 
                                <span class="badge badge-info">Jantan</span>
                            @else 
                                <span class="badge badge-warning">Betina</span>
                            @endif
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($pet->tanggal_lahir)->format('d M Y') }} <br>
                            <small class="text-muted">
                                ({{ \Carbon\Carbon::parse($pet->tanggal_lahir)->age }} Thn)
                            </small>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('perawat.rekam-medis.index', ['idpet' => $pet->idpet]) }}" 
                               class="btn btn-blue btn-sm" 
                               title="Lihat Riwayat Medis Hewan Ini">
                                <i class="fas fa-file-medical mr-1"></i> Rekam Medis
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Data Pet masih kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    
    </div>
@endsection