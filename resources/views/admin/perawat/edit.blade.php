@extends('layouts.main')
@section('title', 'Edit Profil Perawat')

@section('content')

    <div class="content-box">
        
        <h1 class="page-title">Edit Profil Perawat</h1>
        <p>Perbarui data pendidikan, alamat, dan kontak untuk <strong>{{ $roleUser->user->nama }}</strong>.</p>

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

        <form action="{{ route('admin.perawat.update', $roleUser->idrole_user) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Nama Perawat (User)</label>
                <input type="text" class="form-control" value="{{ $roleUser->user->nama }}" disabled style="background-color: #e9ecef;">
            </div>

            <div class="mb-3">
                <label for="pendidikan" class="form-label">Pendidikan Terakhir</label>
                <input type="text" class="form-control" id="pendidikan" name="pendidikan" 
                       value="{{ old('pendidikan', $profil->pendidikan) }}" 
                       placeholder="Contoh: D3 Keperawatan, S1 Ners" required>
                @error('pendidikan') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" id="alamat" rows="3" required>{{ old('alamat', $profil->alamat) }}</textarea>
                @error('alamat') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="no_hp" class="form-label">No. Handphone</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" 
                               value="{{ old('no_hp', $profil->no_hp) }}" required>
                        @error('no_hp') <small style="color: red;">{{ $message }}</small> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $profil->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $profil->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <small style="color: red;">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.perawat.index') }}" class="btn btn-default">Batal</a>
            </div>

        </form>

    </div>

@endsection