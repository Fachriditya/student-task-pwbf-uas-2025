@extends('layouts.main')
@section('title', 'Data Dokter')

@section('content')

    <div class="content-box">

        <h1 class="page-title">Data Dokter</h1>
        <p>Manajemen data profil untuk user dengan peran Dokter.</p>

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
            <a href="{{ route('admin.dokter.create') }}" class="btn btn-primary">Tambah Profil Dokter</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Dokter</th>
                    <th>Alamat</th>
                    <th>No. HP</th>
                    <th>Bidang</th>
                    <th>Jenis Kelamin</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dokterUsers as $roleUser)
                    <tr>
                        <td>{{ $roleUser->user->dokter->id_dokter ?? '-' }}</td>
                        
                        <td>{{ $roleUser->user->nama }}</td>
                        
                        <td>{{ Str::limit($roleUser->user->dokter->alamat ?? '-', 30) }}</td>
                        <td>{{ $roleUser->user->dokter->no_hp ?? '-' }}</td>
                        <td>{{ $roleUser->user->dokter->bidang_dokter ?? '-' }}</td>
                        <td>{{ $roleUser->user->dokter->jenis_kelamin ?? '-' }}</td>

                        <td class="text-right">
                            <div class="action-buttons">
                                <a href="{{ route('admin.dokter.edit', $roleUser->idrole_user) }}" class="btn btn-blue">Edit</a>

                                <form action="{{ route('admin.dokter.destroy', $roleUser->idrole_user) }}" 
                                      method="POST" 
                                      class="form-delete"
                                      style="display:inline-block;"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus profil dokter ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-red">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Data masih kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

@endsection