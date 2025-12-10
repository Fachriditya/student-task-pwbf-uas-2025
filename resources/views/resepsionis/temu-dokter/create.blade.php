@extends('layouts.main')
@section('title', 'Tambah Reservasi (Resepsionis)')
@section('content')

    <div class="content-box">
        <h1>Tambah Reservasi Baru</h1>
        <p>Silakan input data reservasi pasien secara manual.</p>

        @if (session('error'))
            <div class="alert alert-error mb-3">
                <strong>Gagal!</strong> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('resepsionis.temu-dokter.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Pilih Pasien (Hewan):</label>
                        <select name="idpet" class="form-control" required>
                            <option value="">-- Cari Hewan --</option>
                            @foreach($pets as $p)
                                <option value="{{ $p->idpet }}" {{ old('idpet') == $p->idpet ? 'selected' : '' }}>
                                    {{ $p->nama }} (Pemilik: {{ $p->pemilik->user->nama ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error('idpet') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Dokter Tujuan:</label>
                        <select name="idrole_user" class="form-control" required>
                            <option value="">-- Pilih Dokter --</option>
                            @foreach($dokter as $d)
                                <option value="{{ $d->idrole_user }}" {{ old('idrole_user') == $d->idrole_user ? 'selected' : '' }}>
                                    {{ $d->user->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('idrole_user') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Waktu/Tanggal Reservasi:</label>
                        <input type="datetime-local" name="waktu_daftar" class="form-control" value="{{ old('waktu_daftar') }}" required>
                        @error('waktu_daftar') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nomor Antrian:</label>
                        <input type="number" name="no_urut" class="form-control" placeholder="Contoh: 1, 2, 3..." value="{{ old('no_urut') }}" required>
                        @error('no_urut') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="mt-3 text-right">
                <a href="{{ route('resepsionis.temu-dokter.index') }}" class="btn btn-default mr-2">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Reservasi</button>
            </div>
        </form>
    </div>
@endsection