@extends('layouts.main')
@section('title', 'Manajemen Data Dokter')

@section('content')

    <div class="content-box">

        <h1 class="page-title">Data Dokter</h1>
        <p>Manajemen data profil untuk user dengan peran Dokter.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.dokter.create') }}" class="btn btn-primary">Tambah Profil Dokter</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">ID</th>
                    <th>Nama Dokter</th>
                    <th>Alamat</th>
                    <th>No. HP</th>
                    <th>Bidang</th>
                    <th class="text-center">Jenis Kelamin</th>
                    <th class="text-left" style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dokterUsers as $roleUser)
                    <tr>
                        <td class="text-center">{{ $roleUser->user->dokter->id_dokter ?? '-' }}</td>
                        <td>{{ $roleUser->user->nama }}</td>
                        
                        <td>{{ $roleUser->user->dokter->alamat ?? '-' }}</td>
                        <td>{{ $roleUser->user->dokter->no_hp ?? '-' }}</td>
                        <td>{{ $roleUser->user->dokter->bidang_dokter ?? '-' }}</td>
                        
                        <td class="text-center">
                            @if(optional($roleUser->user->dokter)->jenis_kelamin == 'L')
                                Laki-laki
                            @elseif(optional($roleUser->user->dokter)->jenis_kelamin == 'P')
                                Perempuan
                            @else
                                -
                            @endif
                        
                        <td class="text-left">
                            <div class="action-buttons">
                                <a href="{{ route('admin.dokter.edit', $roleUser->idrole_user) }}" class="btn btn-blue">Edit</a>
                                
                                <form action="{{ route('admin.dokter.destroy', $roleUser->idrole_user) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus profil dokter ini?');"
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
                        <td colspan="7" class="text-center">Data dokter belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    
    </div>
@endsection