@extends('layouts.main')
@section('title', 'Manajemen Data User')

@section('content')

    <div class="content-box">

        <h1 class="page-title">Daftar User</h1>
        <p>Berikut adalah daftar user yang terdaftar di sistem.</p>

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
            <a href="{{ route('admin.user.create') }}" class="btn btn-primary">Tambah User</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->iduser }}</td>
                        <td>{{ $user->nama }}</td>
                        <td>{{ $user->email }}</td>
                        <td class="text-right">
                            
                            <div class="action-buttons">
                                <a href="{{ route('admin.user.edit', $user->iduser) }}" class="btn btn-blue">Edit</a>
                                
                                <form action="{{ route('admin.user.destroy', $user->iduser) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus user {{ $user->nama }}?');"
                                      class="form-delete">
                                    
                                    @csrf
                                    @method('DELETE')
                                    
                                    <button type="submit" class="btn btn-red">
                                        Hapus
                                    </button>
                                </form>
                            </div>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Data masih kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

@endsection