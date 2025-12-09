@extends('layouts.main')
@section('title', 'Data Rekam Medis')

@section('content')
    <div class="content-box">

        <div class="page-header-wrapper">
            <div class="page-header-text">
                <h1 class="page-title">
                    Data Rekam Medis
                    @if(isset($pet))
                        : <span class="text-primary">{{ $pet->nama }}</span>
                    @endif
                </h1>
                <p class="page-subtitle">Manajemen data riwayat kesehatan dan diagnosa awal.</p>
            </div>
            
            <div class="page-header-actions">
                <a href="{{ route('perawat.pet.index') }}" class="btn btn-default">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
        </div>

        <br>

         @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('perawat.rekam-medis.create', ['idpet' => request('idpet')]) }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Rekam Medis
            </a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 20%;">Pasien (Hewan)</th>
                    <th style="width: 15%;">Dokter</th>
                    <th style="width: 25%;">Diagnosa Awal</th>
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
                        <td>
                            {{ $rm->dokter->user->nama ?? '-' }}
                        </td>
                        <td>{{ Str::limit($rm->diagnosa, 40) }}</td>
                        <td class="text-left">
                            <div class="action-buttons">
                                <a href="{{ route('perawat.rekam-medis.show', $rm->idrekam_medis) }}" class="btn btn-yellow" title="Lihat Detail">
                                    Detail
                                </a>

                                <a href="{{ route('perawat.rekam-medis.edit', $rm->idrekam_medis) }}" class="btn btn-blue" title="Edit Data">
                                    Edit
                                </a>

                                <form action="{{ route('perawat.rekam-medis.destroy', $rm->idrekam_medis) }}" 
                                      method="POST" 
                                      class="form-delete"
                                      onsubmit="return confirm('Hapus rekam medis ini? Data yang dihapus tidak bisa dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-red" title="Hapus Data">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            @if(request('idpet'))
                                Pasien ini belum memiliki riwayat rekam medis.
                            @else
                                Belum ada data rekam medis hari ini.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection