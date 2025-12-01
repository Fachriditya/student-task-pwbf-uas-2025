@extends('layouts.main')
@section('title', 'Edit Reservasi')
@section('content')

    <div class="content-box">
        <h1>Edit Data Reservasi</h1>
        <p>Ubah data reservasi jika ada perubahan jadwal atau status.</p>

        <form action="{{ route('admin.temu-dokter.update', $reservasi->idreservasi_dokter) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Pilih Pasien (Hewan):</label>
                        <select name="idpet" class="form-control" required>
                            <option value="">-- Cari Hewan --</option>
                            @foreach($pets as $p)
                                <option value="{{ $p->idpet }}" {{ old('idpet', $reservasi->idpet) == $p->idpet ? 'selected' : '' }}>
                                    {{ $p->nama }} (Pemilik: {{ $p->pemilik->user->nama ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error('idpet') <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dokter Tujuan:</label>
                        <select name="idrole_user" class="form-control" required>
                            <option value="">-- Pilih Dokter --</option>
                            @foreach($dokter as $d)
                                <option value="{{ $d->idrole_user }}" {{ old('idrole_user', $reservasi->idrole_user) == $d->idrole_user ? 'selected' : '' }}>
                                    {{ $d->user->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('idrole_user') <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Waktu/Tanggal Reservasi:</label>
                        <input type="datetime-local" name="waktu_daftar" class="form-control" 
                               value="{{ old('waktu_daftar', \Carbon\Carbon::parse($reservasi->waktu_daftar)->format('Y-m-d\TH:i')) }}" required>
                        @error('waktu_daftar') <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nomor Antrian:</label>
                                <input type="number" name="no_urut" class="form-control" value="{{ old('no_urut', $reservasi->no_urut) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status:</label>
                                <select name="status" class="form-control">
                                    <option value="Menunggu" {{ $reservasi->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="Diperiksa" {{ $reservasi->status == 'Diperiksa' ? 'selected' : '' }}>Diperiksa</option>
                                    <option value="Selesai" {{ $reservasi->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="Batal" {{ $reservasi->status == 'Batal' ? 'selected' : '' }}>Batal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-blue">Simpan Perubahan</button>
                <a href="{{ route('admin.temu-dokter.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@endsection