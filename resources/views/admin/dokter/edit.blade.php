@extends('layouts.main')
@section('title', 'Edit Profil Dokter')

@section('content')

    <div class="content-box">
        
        <h1 class="page-title">Edit Profil Dokter</h1>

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

        <form action="{{ route('admin.dokter.update', $roleUser->idrole_user) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group mb-3">
                <label class="form-label">Nama Dokter (User)</label>
                <input type="text" class="form-control" value="{{ $roleUser->user->nama }}" disabled style="background-color: #e9ecef;">
            </div>

            <div class="form-group mb-3">
                <label for="bidang_dokter" class="form-label">Bidang / Spesialis</label>
                <input type="text" 
                    class="form-control @error('bidang_dokter') is-invalid @enderror" 
                    id="bidang_dokter" 
                    name="bidang_dokter" 
                    value="{{ old('bidang_dokter', $profil->bidang_dokter) }}" 
                    required>
                @error('bidang_dokter') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mb-3">
                <label for="alamat" class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" id="alamat" rows="3" required>{{ old('alamat', $profil->alamat) }}</textarea>
                @error('alamat') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mb-3">
                <label for="no_hp" class="form-label">No. Handphone</label>
                <input type="text" class="form-control @error('no_hp') is-invalid @enderror" id="no_hp" name="no_hp" value="{{ old('no_hp', $profil->no_hp) }}" required>
                @error('no_hp') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mb-3">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                    <option value="">-- Pilih --</option>
                    <option value="L" {{ old('jenis_kelamin', $profil->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin', $profil->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="btn-container mt-4">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.dokter.index') }}" class="btn btn-default">Batal</a>
            </div>

        </form>

    </div>

@endsection