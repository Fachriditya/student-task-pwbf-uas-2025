@extends('layouts.main')
@section('title', 'Daftar Jenis Hewan')

@section('content')

    <div class="content-box">

        <h1 class="page-title">Manajemen Data Jenis Hewan</h1>
        <p>Berikut adalah daftar jenis hewan yang terdaftar di sistem.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.jenis-hewan.create') }}" class="btn btn-primary">Tambah Jenis Hewan Baru</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">ID</th>
                    <th>Nama Jenis Hewan</th>
                    <th class="text-left" style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jenisHewan as $hewan)
                    <tr>
                        <td class="text-center">{{ $hewan->idjenis_hewan }}</td>
                        <td>{{ $hewan->nama_jenis_hewan }}</td>
                        
                        <td class="text-left">
                            <div class="action-buttons">
                                <a href="{{ route('admin.jenis-hewan.edit', $hewan->idjenis_hewan) }}" class="btn btn-blue">Edit</a>

                                <form action="{{ route('admin.jenis-hewan.destroy', $hewan->idjenis_hewan) }}" 
                                      method="POST" 
                                      class="form-delete"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data jenis hewan ini?');">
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