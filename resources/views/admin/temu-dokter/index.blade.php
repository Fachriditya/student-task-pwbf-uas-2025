@extends('layouts.main')
@section('title', 'Jadwal Temu Dokter')

@section('content')

    <div class="content-box">
        <h1 class="page-title">Jadwal Temu Dokter</h1>
        <p>Daftar antrian dan reservasi pemeriksaan hewan.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.temu-dokter.create') }}" class="btn btn-primary">Tambah Reservasi Baru</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th>Waktu & Tanggal</th>
                    <th>Pasien (Pet)</th>
                    <th>Dokter</th>
                    <th class="text-center">Status</th>
                    <th class="text-left" style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($temuDokter as $item)
                    <tr>
                        <td class="text-center" style="font-size: 1.2em; font-weight: bold;">
                            {{ $item->no_urut }}
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->waktu_daftar)->format('d M Y') }} <br>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($item->waktu_daftar)->format('H:i') }} WIB</small>
                        </td>
                        <td>
                            <strong>{{ $item->pet->nama ?? '-' }}</strong> <br>
                            <small>({{ $item->pet->pemilik->user->nama ?? 'Unknown' }})</small>
                        </td>
                        <td>{{ $item->dokter->user->nama ?? '-' }}</td>
                        
                        <td class="text-center">
                            @if($item->status == 'P')
                                <span style="background: #fef3c7; color: #d97706; padding: 4px 10px; border-radius: 15px; font-weight: 600;">Pending</span>
                            @elseif($item->status == 'S')
                                <span style="background: #d1fae5; color: #059669; padding: 4px 10px; border-radius: 15px; font-weight: 600;">Selesai</span>
                            @elseif($item->status == 'C')
                                <span style="background: #fee2e2; color: #dc2626; padding: 4px 10px; border-radius: 15px; font-weight: 600;">Cancelled</span>
                            @endif
                        </td>

                        <td class="text-left">
                            <div class="action-buttons">
                                @if($item->status == 'P')
                                    <form action="{{ route('admin.temu-dokter.update', $item->idreservasi_dokter) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?');">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="C">
                                        <button type="submit" class="btn btn-red" title="Batalkan Reservasi">
                                            Cancel
                                        </button>
                                    </form>
                                @elseif($item->status == 'S')
                                    @if($item->rekamMedis)
                                        <a href="{{ route('admin.rekam-medis.show', $item->rekamMedis->idrekam_medis) }}" 
                                           style="background-color: #3b82f6; color: white; padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 0.9em; font-weight: 600;">
                                            Lihat Rekam Medis
                                        </a>
                                    @else
                                        <span class="text-muted"><i class="fas fa-check"></i> Final</span>
                                    @endif
                                @else
                                    <span class="text-muted" style="font-size: 0.9em;">-</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada jadwal temu dokter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection