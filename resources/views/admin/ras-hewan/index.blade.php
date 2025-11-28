@extends('layouts.main')
@section('title', 'Manajemen Data Ras Hewan')

@section('content')

    <div class="content-box">

        <h1 class="page-title">Manajemen Data Ras Hewan</h1>
        <p>Berikut adalah daftar ras hewan yang terdaftar di sistem.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.ras-hewan.create') }}" class="btn btn-primary">Tambah Ras Baru</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Jenis Hewan</th>
                    <th>Nama Ras</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dataJenisHewan as $jenis)
                    @if ($jenis->rasHewan->count() > 0)
                        @foreach ($jenis->rasHewan as $index => $ras)
                            <tr>
                                @if ($index == 0)
                                    <td rowspan="{{ $jenis->rasHewan->count() }}" class="valign-top" style="background-color: #fcfcfc; font-weight: 600;">
                                        {{ $jenis->nama_jenis_hewan }}
                                    </td>
                                @endif
                                
                                <td>{{ $ras->nama_ras }}</td>
                                
                                <td class="text-right">
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.ras-hewan.edit', $ras->idras_hewan) }}" class="btn btn-blue">Edit</a>
                                        
                                        <form action="{{ route('admin.ras-hewan.destroy', $ras->idras_hewan) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Hapus ras {{ $ras->nama_ras }}?');"
                                              class="form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-red">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Belum ada data ras hewan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    
    </div>
@endsection