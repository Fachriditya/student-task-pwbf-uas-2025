@extends('layouts.main')
@section('title', 'Jadwal Temu Dokter')

@section('content')

    <div class="content-box">
        <h1 class="page-title">Jadwal Temu Dokter</h1>
        <p>Daftar antrian dan reservasi pemeriksaan hewan (Admin).</p>

        <div class="mb-4 p-3 bg-light rounded border">
            <form action="{{ route('admin.temu-dokter.index') }}" method="GET">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label for="tanggal" class="form-label font-weight-bold">Pilih Tanggal:</label>
                        <div class="input-group">
                            <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ $tanggal }}">
                            <button type="submit" class="btn btn-primary">
                                Cari
                            </button>
                        </div>
                    </div>
                    
                    @if($tanggal)
                        <div class="col-md-2">
                            <a href="{{ route('admin.temu-dokter.index') }}" class="btn btn-default">
                                Tampilkan Semua
                            </a>
                        </div>
                    @endif

                    <div class="col-md text-right">
                        <a href="{{ route('admin.temu-dokter.create') }}" class="btn btn-primary">
                            Tambah Reservasi Baru
                        </a>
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
                    <th class="text-center" style="width: 10%;">No. Antrian</th>
                    <th>Waktu & Tanggal</th>
                    <th>Pasien (Pet)</th>
                    <th>Dokter</th>
                    <th class="text-center">Status</th>
                    <th class="text-left" style="width: 20%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($temuDokter as $item)
                    <tr>
                        <td class="text-center" style="font-size: 1.4em; font-weight: bold; color: #2c3e50;">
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
                                    <a href="{{ route('admin.temu-dokter.edit', $item->idreservasi_dokter) }}" class="btn btn-blue btn-sm" title="Edit Data">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.temu-dokter.update', $item->idreservasi_dokter) }}" 
                                          method="POST" 
                                          class="d-inline ml-1"
                                          onsubmit="return confirm('Batalkan reservasi ini?');">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="C">
                                        <input type="hidden" name="idpet" value="{{ $item->idpet }}">
                                        <input type="hidden" name="idrole_user" value="{{ $item->idrole_user }}">
                                        <input type="hidden" name="waktu_daftar" value="{{ $item->waktu_daftar }}">
                                        <input type="hidden" name="no_urut" value="{{ $item->no_urut }}">
                                        
                                        <button type="submit" class="btn btn-yellow btn-sm" title="Cancel">
                                            Cancel
                                        </button>
                                    </form>

                                @elseif($item->status == 'S')
                                    @if($item->rekamMedis)
                                        <a href="{{ route('admin.rekam-medis.show', $item->rekamMedis->idrekam_medis) }}" 
                                           style="background-color: #3b82f6; color: white; padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 0.9em; font-weight: 600;">
                                            Lihat RM
                                        </a>
                                    @else
                                        <span class="text-muted small"><i class="fas fa-check"></i> Final</span>
                                    @endif

                                @elseif($item->status == 'C')
                                    <span class="text-muted small">-</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            @if($tanggal)
                                Tidak ada jadwal pada tanggal <strong>{{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}</strong>.
                            @else
                                Belum ada data jadwal temu dokter sama sekali.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div> 
@endsection