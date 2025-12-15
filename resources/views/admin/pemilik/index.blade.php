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
            <a href="{{ route('admin.pemilik.create') }}" class="btn btn-primary">Tambah Data Pemilik Baru</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th style="width: 25%;">Nama Pemilik (User)</th>
                    <th style="width: 15%;">No. WhatsApp</th>
                    <th>Alamat</th>
                    <th class="text-left" style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pemilikUsers as $item)
                    <tr>
                        <td class="text-center">
                            <span>
                                {{ $item->user->pemilik->idpemilik ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ $item->user->nama ?? 'User Tidak Ditemukan' }}</strong>
                            <br>
                            <small class="text-muted" style="color: #666;">{{ $item->user->email ?? '-' }}</small>
                        </td>
                        <td>
                            {{ $item->user->pemilik->no_wa ?? '-' }}
                        </td>
                        <td>
                            {{ Str::limit($item->user->pemilik->alamat ?? '-', 50) }}
                        </td>
                        <td class="text-left">
                            <div class="action-buttons">
                                <a href="{{ route('admin.pemilik.edit', $item->idrole_user) }}" class="btn btn-blue">Edit</a>
                                
                                <form action="{{ route('admin.pemilik.destroy', $item->idrole_user) }}" method="POST" class="form-delete" onsubmit="return confirm('Hapus data pemilik {{ $item->user->nama ?? `ini` }}? User akun juga mungkin akan terhapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-red">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Data pemilik masih kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection