@extends('layouts.main')
@section('title', 'Riwayat Kesehatan Hewan')

@section('content')
    <div class="content-box">

        {{-- Header Wrapper --}}
        <div class="page-header-wrapper">
            <div class="page-header-text">
                <h1 class="page-title">Riwayat Kesehatan</h1>
                <p class="page-subtitle">Daftar catatan medis dan hasil pemeriksaan hewan kesayangan Anda.</p>
            </div>
            {{-- Opsional: Tombol kembali ke daftar hewan --}}
            <div class="page-header-actions">
                <a href="{{ route('pemilik.pet.index') }}" class="btn btn-default">
                    <i class="fas fa-arrow-left mr-1"></i> Daftar Hewan
                </a>
            </div>
        </div>

        <br>

        {{-- Pesan Alert (Jaga-jaga) --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th style="width: 20%;">Tanggal Periksa</th>
                    <th style="width: 20%;">Nama Hewan</th>
                    <th style="width: 20%;">Dokter</th>
                    <th style="width: 25%;">Diagnosa Awal</th>
                    <th class="text-center" style="width: 10%;">Aksi</th>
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
                                ({{ $rm->reservasi->pet->rasHewan->nama_ras ?? '-' }})
                            </span>
                        </td>
                        <td>
                            {{ $rm->dokter->user->nama ?? 'Dokter Umum' }}
                        </td>
                        <td>
                            {{ Str::limit($rm->diagnosa ?? '-', 50) }}
                        </td>
                        <td class="text-center">
                            {{-- Hanya ada tombol Detail --}}
                            <a href="{{ route('pemilik.rekam-medis.show', $rm->idrekam_medis) }}" 
                               class="btn btn-blue btn-sm" 
                               title="Lihat Detail Lengkap">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="empty-state">
                                <p>Belum ada riwayat pemeriksaan kesehatan.</p>
                                <small>Data akan muncul setelah hewan Anda diperiksa oleh Dokter.</small>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection