@extends('layouts.main')
@section('title', 'Edit User')

@section('content')

    <div class="content-box">
        
        <h1 class="page-title">Edit User</h1>

        @if ($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 5px;">
            <strong>Terjadi Kesalahan!</strong>
            <ul style="margin-bottom: 0; margin-top: 5px; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.user.update', $user->iduser) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" 
                       class="form-control @error('nama') is-invalid @enderror" 
                       id="nama" 
                       name="nama" 
                       value="{{ old('nama', $user->nama) }}" 
                       required>
                @error('nama') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label">Email (Tidak dapat diubah)</label>
                <input type="email" 
                       class="form-control" 
                       value="{{ $user->email }}" 
                       disabled 
                       style="background-color: #e9ecef;">
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password Baru (Kosongkan jika tidak ingin mengganti)</label>
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password">
                @error('password') 
                    <small class="text-danger">{{ $message }}</small> 
                @enderror
            </div>

            <div class="btn-container">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.user.index') }}" class="btn btn-default">Batal</a>
            </div>

        </form>

    </div>

@endsection