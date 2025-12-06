@extends('layouts.main')
@section('title', 'Data Perawat')

@section('content')

    <div class="content-box">

        <h1 class="page-title">Data Perawat</h1>
        <p>Manajemen data profil untuk user dengan peran Perawat.</p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.perawat.create') }}" class="btn btn-primary">Tambah Profil Perawat</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">ID</th>
                    <th>Nama Perawat</th>
                    <th>Alamat</th>
                    <th>No. HP</th>
                    <th>Pendidikan</th>
                    <th class="text-center">Jenis Kelamin</th>
                    <th class="text-left" style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($perawatUsers as $roleUser)
                    <tr>
                        <td class="text-center">{{ $roleUser->user->perawat->id_perawat ?? '-' }}</td>
                        <td>{{ $roleUser->user->nama }}</td>
                        <td>{{ Str::limit($roleUser->user->perawat->alamat ?? '-', 30) }}</td>
                        <td>{{ $roleUser->user->perawat->no_hp ?? '-' }}</td>
                        <td>{{ $roleUser->user->perawat->pendidikan ?? '-' }}</td>
                        <td class="text-center">
                            @if(optional($roleUser->user->perawat)->jenis_kelamin == 'L')
                                Laki-laki
                            @elseif(optional($roleUser->user->perawat)->jenis_kelamin == 'P')
                                Perempuan
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-left">
                            <div class="action-buttons">
                                <a href="{{ route('admin.perawat.edit', $roleUser->idrole_user) }}" class="btn btn-blue">Edit</a>
                                <form action="{{ route('admin.perawat.destroy', $roleUser->idrole_user) }}" 
                                      method="POST" 
                                      style="display:inline-block;"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus profil perawat ini? (User tidak akan terhapus)');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-red">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada user dengan role Perawat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

@endsection