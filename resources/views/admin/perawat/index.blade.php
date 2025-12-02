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
                    <th>ID</th>
                    <th>Nama Perawat</th>
                    <th>Alamat</th>
                    <th>No. HP</th>
                    <th>Pendidikan</th>
                    <th>Jenis Kelamin</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($perawatUsers as $roleUser)
                    <tr>
                        <td>{{ $roleUser->user->perawat->id_perawat ?? '-' }}</td>
                        
                        <td>{{ $roleUser->user->nama }}</td>
                        
                        <td>{{ Str::limit($roleUser->user->perawat->alamat ?? '-', 30) }}</td>
                        
                        <td>{{ $roleUser->user->perawat->no_hp ?? '-' }}</td>
                        
                        <td>{{ $roleUser->user->perawat->pendidikan ?? '-' }}</td>
                        
                        <td>{{ $roleUser->user->perawat->jenis_kelamin ?? '-' }}</td>

                        <td class="text-right">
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