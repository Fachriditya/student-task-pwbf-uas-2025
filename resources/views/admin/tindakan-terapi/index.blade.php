@extends('layouts.main')
@section('title', 'Daftar Tindakan Terapi')
@section('content')

    <div class="content-box">

        <h1 class="page-title">Manajemen Kode Tindakan Terapi</h1>
        <p>Berikut adalah daftar kode tindakan dan terapi yang terdaftar di sistem.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.tindakan-terapi.create') }}" class="btn btn-primary">Tambah Kode Tindakan Terapi</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 10%;">Kode</th>
                    <th style="width: 35%;">Deskripsi</th>
                    <th style="width: 20%;">Kategori</th>
                    <th style="width: 20%;">Kategori Klinis</th>
                    <th class="text-left" style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tindakan as $item)
                    <tr>
                        <td class="text-center">{{ $item->kode }}</td>
                        <td>{{ $item->deskripsi_tindakan_terapi }}</td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $item->kategoriKlinis->nama_kategori_klinis ?? '-' }}</td>
                        <td class="text-left">
                            <div class="action-buttons">
                                <a href="{{ route('admin.tindakan-terapi.edit', $item->idkode_tindakan_terapi) }}" class="btn btn-blue">Edit</a>
                                
                                <form action="{{ route('admin.tindakan-terapi.destroy', $item->idkode_tindakan_terapi) }}" 
                                      method="POST" 
                                      class="form-delete"
                                      onsubmit="return confirm('Hapus tindakan {{ $item->kode }}?');">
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