@extends('layouts.main')
@section('title', 'Edit Pemilik')

@section('content')
    <div class="content-box">
        <h1 class="page-title">Edit Data Pemilik</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pemilik.update', $roleUser->idrole_user) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #ddd;">
                <h3 style="margin-top: 0; font-size: 1.1em; color: #1e3a8a; border-bottom: 1px solid #ccc; padding-bottom: 10px; margin-bottom: 15px;">Data Akun</h3>
                
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $roleUser->user->nama ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $roleUser->user->email ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password Baru <small style="color: #666; font-weight: normal;">(Kosongkan jika tidak ingin mengganti)</small></label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label for="no_wa" class="form-label">No. WhatsApp</label>
                <input type="text" name="no_wa" id="no_wa" class="form-control" value="{{ old('no_wa', $profil->no_wa ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea name="alamat" id="alamat" class="form-control" rows="3">{{ old('alamat', $profil->alamat ?? '') }}</textarea>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="{{ route('admin.pemilik.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@endsection