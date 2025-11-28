@extends('layouts.main')
@section('title', 'Manajemen Data Pemilik')
@section('content')

    <div class="content-box">
        <h1 class="page-title">Data Pemilik Hewan</h1>
        
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.pemilik.create') }}" class="btn btn-primary">Tambah Pemilik</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Pemilik (User)</th>
                    <th>No. WhatsApp</th>
                    <th>Alamat</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pemilik as $item)
                    <tr>
                        <td>{{ $item->user->nama ?? 'User Terhapus' }}</td>
                        <td>{{ $item->no_wa }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td class="text-right">
                            <div class="action-buttons">
                                <a href="{{ route('admin.pemilik.edit', $item->idpemilik) }}" class="btn btn-blue">Edit</a>
                                
                                <form action="{{ route('admin.pemilik.destroy', $item->idpemilik) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Hapus data pemilik {{ $item->user->nama ?? 'User Terhapus' }}?');"
                                      class="form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-red">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Data masih kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection