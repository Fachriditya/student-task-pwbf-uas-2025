@extends('layouts.main')
@section('title', 'Manajemen Data Kategori Klinis')

@section('content')

    <div class="content-box">

        <h1 class="page-title">Manajemen Data Kategori Klinis</h1>
        
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.kategori-klinis.create') }}" class="btn btn-primary">Tambah Kategori Klinis Baru</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">ID</th>
                    <th>Nama Kategori Klinis</th> 
                    <th class="text-left" style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategoriKlinis as $item)
                    <tr>
                        <td class="text-center">{{ $item->idkategori_klinis }}</td>
                        <td>{{ $item->nama_kategori_klinis }}</td>
                        <td class="text-left">
                            <div class="action-buttons">
                                <a href="{{ route('admin.kategori-klinis.edit', $item->idkategori_klinis) }}" class="btn btn-blue">Edit</a>
                                
                                <form action="{{ route('admin.kategori-klinis.destroy', $item->idkategori_klinis) }}" 
                                      method="POST" 
                                      class="form-delete"
                                      onsubmit="return confirm('Hapus kategori {{ $item->nama_kategori_klinis }}?');">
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