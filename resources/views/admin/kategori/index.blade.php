@extends('layouts.main')
@section('title', 'Manajemen Data Kategori')
@section('content')

    <div class="content-box">

        <h1 class="page-title">Daftar Kategori</h1>
        
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">Tambah Kategori Baru</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $item)
                    <tr>
                        <td>{{ $item->idkategori }}</td>
                        <td>{{ $item->nama_kategori }}</td>
                        <td class="text-right">
                            <div class="action-buttons">
                                <a href="{{ route('admin.kategori.edit', $item->idkategori) }}" class="btn btn-blue">Edit</a>
                                
                                <form action="{{ route('admin.kategori.destroy', $item->idkategori) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Hapus kategori {{ $item->nama_kategori }}?');"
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
                        <td colspan="3" class="text-center">Data masih kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    
    </div>
    
@endsection