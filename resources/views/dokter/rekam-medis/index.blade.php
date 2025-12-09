@extends('layouts.main')
@section('title', 'Riwayat Pemeriksaan Saya')

@section('content')
    <div class="content-box">

        {{-- Header Wrapper --}}
        <div class="page-header-wrapper">
            <div class="page-header-text">
                <h1 class="page-title">
                    Riwayat Pemeriksaan
                    @if(isset($pet))
                        : <span class="text-primary">{{ $pet->nama }}</span>
                    @endif
                </h1>
                <p class="page-subtitle">Daftar pasien yang terdaftar dalam pemeriksaan Anda.</p>
            </div>
            
            <div class="page-header-actions">
                <a href="{{ route('dokter.pet.index') }}" class="btn btn-default">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <table class="data-table">
            <thead>
                <tr>
                    {{-- KITA KEMBALIKAN WIDTH DI SINI AGAR LANGSUNG RAPI --}}
                    <th class="text-center" style="width: 5%;">No</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 25%;">Pasien (Hewan)</th>
                    <th style="width: 35%;">Diagnosa Awal</th>
                    <th class="text-left" style="width: 20%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekamMedis as $rm)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($rm->created_at)->format('d M Y') }}<br>
                            <span class="text-muted small">{{ \Carbon\Carbon::parse($rm->created_at)->format('H:i') }} WIB</span>
                        </td>
                        <td>
                            <strong>{{ $rm->reservasi->pet->nama ?? '-' }}</strong><br>
                            <span class="text-muted small">
                                {{ $rm->reservasi->pet->jenisHewan->nama_jenis_hewan ?? '' }}
                                ({{ $rm->reservasi->pet->pemilik->user->nama ?? '-' }})
                            </span>
                        </td>
                        <td>{{ Str::limit($rm->diagnosa, 50) }}</td>
                        <td class="text-left">
                            <div class="action-buttons">
                                <a href="{{ route('dokter.rekam-medis.show', $rm->idrekam_medis) }}" class="btn btn-yellow" title="Lihat Detail Lengkap">
                                    Detail
                                </a>

                                <a href="{{ route('dokter.rekam-medis.edit', $rm->idrekam_medis) }}" class="btn btn-blue" title="Input Tindakan & Obat">
                                    Input Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            @if(request('idpet'))
                                Pasien ini belum memiliki riwayat rekam medis sebelumnya.
                            @else
                                Belum ada data pemeriksaan hari ini.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection