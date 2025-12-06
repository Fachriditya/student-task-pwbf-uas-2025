@extends('layouts.main')
@section('title', 'Edit Profil')

@section('content')
<div class="content-box">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">Edit Profil Saya</h1>
        <a href="{{ route('dokter.profil.index') }}" class="btn btn-default">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dokter.profil.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-light font-weight-bold">Data Akun</div>
                    <div class="card-body">
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap (Gelar)</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="{{ $user->email }}" disabled readonly>
                            <small class="text-muted">Email tidak dapat diubah.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru <small class="text-muted">(Opsional)</small></label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ganti">
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-light font-weight-bold">Biodata Dokter</div>
                    <div class="card-body">
                        
                        <div class="mb-3">
                            <label class="form-label">Spesialis / Bidang</label>
                            <input type="text" name="bidang_dokter" class="form-control" value="{{ old('bidang_dokter', optional($dokter)->bidang_dokter) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. Handphone (WA)</label>
                            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', optional($dokter)->no_hp) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin', optional($dokter)->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', optional($dokter)->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Praktik / Rumah</label>
                            <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', optional($dokter)->alamat) }}</textarea>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 text-right">
            <button type="submit" class="btn btn-primary btn-lg px-5">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection