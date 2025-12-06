@extends('layouts.main')
@section('title', 'Tambah Profil Perawat')

@section('content')

    <div class="content-box">
        
        <h1 class="page-title">Tambah Profil Perawat</h1>
        <p>Lengkapi data diri untuk user yang berperan sebagai Perawat.</p>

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

        <form action="{{ route('admin.perawat.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="id_user" class="form-label">Pilih User Perawat</label>
                <select name="id_user" id="id_user" class="form-control @error('id_user') is-invalid @enderror" required>
                    <option value="">-- Pilih Akun User --</option>
                    @foreach($users as $u)
                        <!-- FIX DISINI: Menambahkan ->user sebelum ->nama -->
                        <option value="{{ $u->iduser }}" {{ old('id_user') == $u->iduser ? 'selected' : '' }}>
                            {{ $u->user->nama }} ({{ $u->user->email }})
                        </option>
                    @endforeach
                </select>
                @error('id_user') 
                    <small style="color: red;">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-3">
                <label for="pendidikan" class="form-label">Pendidikan Terakhir</label>
                <input type="text" 
                    class="form-control @error('pendidikan') is-invalid @enderror" 
                    id="pendidikan" 
                    name="pendidikan" 
                    value="{{ old('pendidikan') }}" 
                    placeholder="Contoh: D3 Keperawatan, S1 Ners"
                    required>
                @error('pendidikan') 
                    <small style="color: red;">{{ $message }}</small> 
                @enderror
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" 
                    class="form-control @error('alamat') is-invalid @enderror" 
                    id="alamat" 
                    rows="3" 
                    required>{{ old('alamat') }}</textarea>
                @error('alamat') 
                    <small style="color: red;">{{ $message }}</small> 
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="no_hp" class="form-label">No. Handphone (WA)</label>
                        <input type="text" 
                            class="form-control @error('no_hp') is-invalid @enderror" 
                            id="no_hp" 
                            name="no_hp" 
                            value="{{ old('no_hp') }}" 
                            required>
                        @error('no_hp') 
                            <small style="color: red;">{{ $message }}</small> 
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') 
                            <small style="color: red;">{{ $message }}</small> 
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan Profil</button>
                <a href="{{ route('admin.perawat.index') }}" class="btn btn-default">Batal</a>
            </div>

        </form>

    </div>

@endsection