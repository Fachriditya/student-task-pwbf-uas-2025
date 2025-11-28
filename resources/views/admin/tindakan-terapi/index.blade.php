@extends('layouts.main')
@section('title', 'Daftar Tindakan Terapi')
@section('content')

    <div class="content-box">

        <h1 class="page-title">Daftar Tindakan Terapi</h1>
        <p>Berikut adalah daftar kode tindakan dan terapi yang terdaftar di sistem.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.tindakan-terapi.create') }}" class="btn btn-primary">Tambah Tindakan</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Kategori Klinis</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tindakan as $item)
                    <tr>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->deskripsi_tindakan_terapi }}</td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $item->kategoriKlinis->nama_kategori_klinis ?? '-' }}</td>
                        <td class="text-right">
                            <div class="action-buttons">
                                <a href="{{ route('admin.tindakan-terapi.edit', $item->idkode_tindakan_terapi) }}" class="btn btn-blue">Edit</a>
                                
                                <form action="{{ route('admin.tindakan-terapi.destroy', $item->idkode_tindakan_terapi) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Hapus tindakan {{ $item->kode }}?');"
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
                        <td colspan="5" class="text-center">Data masih kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    
    </div>
@endsection