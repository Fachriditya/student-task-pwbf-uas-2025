@extends('layouts.main')
@section('title', 'Jadwal Praktik')

@section('content')
    <div class="content-box">

        <h1 class="page-title">Jadwal Praktik Saya</h1>
        <p>Daftar pasien yang terdaftar untuk konsultasi dengan Anda.</p>

        <div class="mb-4">
            <form action="{{ route('dokter.temu-dokter.index') }}" method="GET">
                <div class="row">
                    <div class="col-md-4">
                        <label for="tanggal" class="form-label">Pilih Tanggal:</label>
                        <div class="input-group">
                            <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ $tanggal }}">
                            <button type="submit" class="btn btn-primary">
                                Cari Jadwal
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th>Waktu & Tanggal</th>
                    <th>Pasien (Pet)</th>
                    <th>Dokter</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jadwal as $item)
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
                            @else
                                <span class="badge badge-secondary">{{ $item->status }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Tidak ada jadwal temu dokter pada tanggal <strong>{{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}</strong>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div> 
@endsection