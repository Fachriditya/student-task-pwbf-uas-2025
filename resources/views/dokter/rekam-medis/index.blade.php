@extends('layouts.main')
@section('title', 'Daftar Antrian Pemeriksaan')

@section('content')
    <div class="content-box">
        
        <h1>Daftar Antrian Pemeriksaan</h1>
        <p>Berikut adalah daftar pasien yang mengantri untuk diperiksa hari ini ({{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}).</p>

        {{-- Menampilkan Alert jika ada --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tabel menggunakan class .data-table sesuai referensi --}}
        <table class="data-table">
            <thead>
                <tr>
                    <th>No Urut</th>
                    <th>Jam Daftar</th>
                    <th>Nama Pasien (Hewan)</th>
                    <th>Pemilik</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($antrian as $item)
                    <tr>
                        <td class="text-center">{{ $item->no_urut }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->waktu_daftar)->format('H:i') }}</td>
                        <td>
                            {{ $item->pet->nama }} <br>
                            <small style="color: #666;">
                                {{ $item->pet->jenisHewan->nama_jenis_hewan ?? '-' }}
                            </small>
                        </td>
                        <td>{{ $item->pet->pemilik->user->nama ?? '-' }}</td>
                        <td>
                            {{-- Saya biarkan text biasa atau span sederhana agar sesuai tabel clean --}}
                            {{ $item->status }}
                        </td>
                        
                        <td class="text-right">
                            {{-- Menggunakan btn-blue agar senada dengan tombol Edit di referensi --}}
                            <a href="{{ route('dokter.rekam-medis.create', $item->idreservasi_dokter) }}" class="btn btn-blue">
                                Periksa
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada pasien yang mengantri hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div> 
@endsection