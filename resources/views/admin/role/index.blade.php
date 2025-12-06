@extends('layouts.main')
@section('title', 'Manajemen Data Role User')

@section('content')

    <div class="content-box">

        <h1 class="page-title">Manajemen Data Role - User</h1>
        <p>Berikut adalah daftar user dan role yang terdaftar di sistem.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.role.create') }}" class="btn btn-primary">Tambah Role ke User</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama User</th>
                    
                    <th>Role</th>
                    
                    <th class="text-left" style="width: 20%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->nama }}</td>
                        <td>
                            @if($user->roles->isNotEmpty())
                                @foreach($user->roles as $role)
                                    <span class="role-badge">
                                        {{ $role->nama_role }}
                                    </span>
                                @endforeach
                            @else
                                <span style="color: #999; font-style: italic;">Belum punya role</span>
                            @endif
                        </td>
                        
                        <td class="text-left">
                            <div class="action-buttons">
                                <a href="{{ route('admin.role.edit', $user->iduser) }}" class="btn btn-blue">Edit</a>
                                
                                <form action="{{ route('admin.role.destroy', $user->iduser) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin mencabut role dari user {{ $user->nama }}?');"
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
                        <td colspan="3" class="text-center">Data user masih kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    
    </div>
@endsection