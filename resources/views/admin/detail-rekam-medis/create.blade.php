@extends('layouts.main')
@section('title', 'Tambah Item Detail')
@section('content')

    <div class="content-box">
        <h1>Tambah Item Tindakan Manual</h1>
        <p>Menambahkan obat/tindakan ke dalam rekam medis yang sudah ada.</p>

        <form action="{{ route('admin.detail-rekam-medis.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    
                    <div class="mb-3">
                        <label class="form-label">Pilih Pasien / Rekam Medis:</label>
                        <select name="idrekam_medis" class="form-control" required>
                            <option value="">-- Cari Data Pasien --</option>
                            @foreach($rekamMedis as $rm)
                                <option value="{{ $rm->idrekam_medis }}" {{ old('idrekam_medis') == $rm->idrekam_medis ? 'selected' : '' }}>
                                    [{{ \Carbon\Carbon::parse($rm->created_at)->format('d/m/Y') }}] 
                                    {{ $rm->reservasi->pet->nama }} - {{ $rm->reservasi->pet->pemilik->user->nama }}
                                </option>
                            @endforeach
                        </select>
                        <small style="color: #666;">Pastikan memilih tanggal periksa yang benar.</small>
                        @error('idrekam_medis') <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tindakan / Obat:</label>
                        <select name="idkode_tindakan_terapi" class="form-control" required>
                            <option value="">-- Pilih Tindakan --</option>
                            @foreach($tindakan as $td)
                                <option value="{{ $td->idkode_tindakan_terapi }}" {{ old('idkode_tindakan_terapi') == $td->idkode_tindakan_terapi ? 'selected' : '' }}>
                                    {{ $td->deskripsi_tindakan_terapi }} ({{ $td->kategori->nama_kategori }})
                                </option>
                            @endforeach
                        </select>
                        @error('idkode_tindakan_terapi') <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>

                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Catatan Tambahan (Dosis/Ket):</label>
                        <textarea name="detail" class="form-control" rows="3" placeholder="Contoh: 10ml, Bagian kanan">{{ old('detail') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Simpan Item</button>
                <a href="{{ route('admin.detail-rekam-medis.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@endsection