@extends('layouts.main')
@section('title', 'Riwayat Pemeriksaan Saya')

@section('content')
    <div class="content-box">

        <h1 class="page-title">Riwayat Pemeriksaan</h1>
        <p>Daftar pasien yang terdaftar dalam pemeriksaan Anda.</p>

        <div class="mb-4 p-3 bg-light rounded border">
            <form action="{{ route('dokter.rekam-medis.index') }}" method="GET">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label for="tanggal" class="form-label font-weight-bold">Filter Tanggal Periksa:</label>
                        <div class="input-group">
                            <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ $tanggal }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Cari
                            </button>
                        </div>
                    </div>

                    <div class="col-md-8 text-right">
                         @if(request('tanggal'))
                            <a href="{{ route('dokter.rekam-medis.index') }}" class="btn btn-default">Reset Filter</a>
                         @endif
                    </div>
                </div>
            </form>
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
                            <small class="text-muted">{{ \Carbon\Carbon::parse($rm->created_at)->format('H:i') }} WIB</small>
                        </td>
                        <td>
                            <strong>{{ $rm->reservasi->pet->nama ?? '-' }}</strong><br>
                            <small class="text-muted">
                                {{ $rm->reservasi->pet->jenisHewan->nama_jenis_hewan ?? '' }}
                                ({{ $rm->reservasi->pet->pemilik->user->nama ?? '-' }})
                            </small>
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
                            @if(request('tanggal'))
                                Tidak ada data pemeriksaan pada tanggal <strong>{{ \Carbon\Carbon::parse(request('tanggal'))->format('d M Y') }}</strong>.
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