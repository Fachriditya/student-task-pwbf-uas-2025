@extends('layouts.main')
@section('title', 'Arsip Rekam Medis')

@section('content')
    <div class="content-box">

        <h1 class="page-title">Data Rekam Medis</h1>
        <p>Manajemen data riwayat kesehatan seluruh pasien.</p>

        <div class="mb-3">
            <a href="{{ route('admin.rekam-medis.create') }}" class="btn btn-primary">Tambah Rekam Medis</a>
        </div>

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

        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 20%;">Pasien (Hewan)</th>
                    
                    <!-- Dikurangi dikit biar Diagnosa muat -->
                    <th style="width: 15%;">Dokter</th> 
                    
                    <!-- Dikasih lebar pasti biar header gak wrapping -->
                    <th style="width: 25%;">Diagnosa</th> 
                    
                    <th class="text-left" style="width: 20%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekamMedis as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }} <br>
                            <small style="color: #888;">{{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }} WIB</small>
                        </td>
                        <td>
                            <strong>{{ $item->reservasi->pet->nama ?? '-' }}</strong> <br>
                            <small style="color: #888;">
                                {{ $item->reservasi->pet->jenisHewan->nama_jenis_hewan ?? '' }}
                            </small>
                        </td>
                        <td>
                            {{ $item->dokter->user->nama ?? '-' }}
                        </td>
                        <td>
                            {{ Str::limit($item->diagnosa, 40) }}
                        </td>
                        <td class="text-left">
                            <div class="action-buttons">
                                <a href="{{ route('admin.rekam-medis.show', $item->idrekam_medis) }}" class="btn btn-yellow" title="Lihat Detail">
                                    Detail
                                </a>

                                <a href="{{ route('admin.rekam-medis.edit', $item->idrekam_medis) }}" class="btn btn-blue" title="Edit Data">
                                    Edit
                                </a>

                                <form action="{{ route('admin.rekam-medis.destroy', $item->idrekam_medis) }}" 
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
                        <td colspan="6" class="text-center">Belum ada arsip rekam medis.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div> 
@endsection