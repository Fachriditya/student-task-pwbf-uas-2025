@extends('layouts.main')
@section('title', 'Manajemen Data Pemilik')

@section('content')

    <div class="content-box">
        <h1 class="page-title">Manajemen Data Pemilik Hewan</h1>
        <p>Daftar pemilik hewan yang terdaftar di sistem.</p>
        
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('resepsionis.pemilik.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Data Pemilik Baru
            </a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">ID</th>
                    <th style="width: 25%;">Nama Pemilik (User)</th>
                    <th style="width: 15%;">No. WhatsApp</th>
                    <th>Alamat</th>
                    <th class="text-left" style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pemilik as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}}</td>
                        <td>{{ $item->user->nama ?? 'User Tidak Ditemukan' }}</td>
                        <td>{{ $item->no_wa }}</td>
                        <td>{{ Str::limit($item->alamat, 50) }}</td>
                        <td class="text-left">
                            <div class="action-buttons">
                                <a href="{{ route('resepsionis.pemilik.edit', $item->idpemilik) }}" class="btn btn-blue">Edit</a>
                                
                                <form action="{{ route('resepsionis.pemilik.destroy', $item->idpemilik) }}" method="POST" class="form-delete" onsubmit="return confirm('Hapus data pemilik {{ $item->user->nama ?? '' }}? Akun login juga akan terhapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-red">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Data pemilik masih kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection