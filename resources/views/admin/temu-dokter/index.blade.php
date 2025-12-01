@extends('layouts.main')
@section('title', 'Data Temu Dokter')

@section('content')
    <div class="content-box">

        <h1>Data Temu Dokter (Reservasi)</h1>
        <p>Manajemen seluruh data antrian dan reservasi klinik.</p>

        <div class="mb-3">
            <a href="{{ route('admin.temu-dokter.create') }}" class="btn btn-primary">Tambah Reservasi</a>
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
                    <th>No</th>
                    <th>Waktu Daftar</th>
                    <th>Pasien (Hewan)</th>
                    <th>Dokter Tujuan</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($temuDokter as $item)
                    <tr>
                        <td>{{ $item->no_urut }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->waktu_daftar)->format('d M Y, H:i') }}
                        </td>
                        <td>
                            <strong>{{ $item->pet->nama }}</strong><br>
                            <small style="color: #666;">{{ $item->pet->pemilik->user->nama ?? '-' }}</small>
                        </td>
                        <td>
                            {{ $item->dokter->user->nama ?? 'Dokter tidak ditemukan' }}
                        </td>
                        <td>
                            @if($item->status == 'Menunggu')
                                <span class="badge badge-warning">Menunggu</span>
                            @elseif($item->status == 'Selesai')
                                <span class="badge badge-success">Selesai</span>
                            @else
                                <span class="badge badge-secondary">{{ $item->status }}</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <a href="{{ route('admin.temu-dokter.edit', $item->idreservasi_dokter) }}" class="btn btn-blue">Edit</a>

                            <form action="{{ route('admin.temu-dokter.destroy', $item->idreservasi_dokter) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-red" onclick="return confirm('Hapus data reservasi ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div> 
@endsection