@extends('layouts.main')
@section('title', 'Edit Reservasi (Resepsionis)')
@section('content')

    <div class="content-box">
        <h1>Edit Data Reservasi</h1>
        <p>Silakan perbarui data reservasi pasien jika terdapat kesalahan.</p>

        @if (session('error'))
            <div class="alert alert-error mb-3">
                <strong>Gagal!</strong> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('resepsionis.temu-dokter.update', $reservasi->idreservasi_dokter) }}" method="POST">
            @csrf
            @method('PUT')
            
            <input type="hidden" name="status" value="{{ $reservasi->status }}">

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Pilih Pasien (Hewan):</label>
                        <select name="idpet" class="form-control" required>
                            <option value="">-- Cari Hewan --</option>
                            @foreach($pets as $p)
                                <option value="{{ $p->idpet }}" {{ old('idpet', $reservasi->idpet) == $p->idpet ? 'selected' : '' }}>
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
                                <option value="{{ $d->idrole_user }}" {{ old('idrole_user', $reservasi->idrole_user) == $d->idrole_user ? 'selected' : '' }}>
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
                        <input type="datetime-local" name="waktu_daftar" class="form-control" 
                               value="{{ old('waktu_daftar', \Carbon\Carbon::parse($reservasi->waktu_daftar)->format('Y-m-d\TH:i')) }}" required>
                        @error('waktu_daftar') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nomor Antrian:</label>
                        <input type="number" name="no_urut" class="form-control" 
                               placeholder="Contoh: 1, 2, 3..." 
                               value="{{ old('no_urut', $reservasi->no_urut) }}" required>
                        @error('no_urut') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="mt-3 text-right">
                <a href="{{ route('resepsionis.temu-dokter.index') }}" class="btn btn-default mr-2">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection