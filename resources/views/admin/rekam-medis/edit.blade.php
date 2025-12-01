@extends('layouts.main')
@section('title', 'Edit Rekam Medis (Admin)')
@section('content')

    <div class="content-box">
        <h1>Edit Data Rekam Medis</h1>
        <p>Silakan perbarui data rekam medis jika terdapat kesalahan.</p>

        <form action="{{ route('admin.rekam-medis.update', $rekamMedis->idrekam_medis) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    
                    <div class="mb-3">
                        <label class="form-label">Pasien / Reservasi:</label>
                        <input type="text" class="form-control" 
                               value="{{ $rekamMedis->reservasi->pet->nama }} - {{ $rekamMedis->reservasi->pet->pemilik->user->nama }} ({{ \Carbon\Carbon::parse($rekamMedis->created_at)->format('d/m/Y') }})" 
                               disabled style="background-color: #e9ecef; cursor: not-allowed;">
                        <small style="color: #666;">Data pasien tidak dapat diubah.</small>
                    </div>

                    <div class="mb-3">
                        <label for="dokter_pemeriksa" class="form-label">Dokter Pemeriksa:</label>
                        <select name="dokter_pemeriksa" id="dokter_pemeriksa" class="form-control" required>
                            <option value="">-- Pilih Dokter --</option>
                            @foreach($dokter as $dok)
                                <option value="{{ $dok->idrole_user }}" {{ old('dokter_pemeriksa', $rekamMedis->dokter_pemeriksa) == $dok->idrole_user ? 'selected' : '' }}>
                                    {{ $dok->user->nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('dokter_pemeriksa')
                            <div style="color: red; font-size: 0.9em; margin-top: 5px;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="anamnesa" class="form-label">Anamnesa (Keluhan):</label>
                        <textarea name="anamnesa" id="anamnesa" class="form-control" rows="3" required>{{ old('anamnesa', $rekamMedis->anamnesa) }}</textarea>
                        
                        @error('anamnesa')
                            <div style="color: red; font-size: 0.9em; margin-top: 5px;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="mb-3">
                        <label for="temuan_klinis" class="form-label">Temuan Klinis:</label>
                        <textarea name="temuan_klinis" id="temuan_klinis" class="form-control" rows="2" required>{{ old('temuan_klinis', $rekamMedis->temuan_klinis) }}</textarea>
                        
                        @error('temuan_klinis')
                            <div style="color: red; font-size: 0.9em; margin-top: 5px;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="diagnosa" class="form-label">Diagnosa Utama:</label>
                        <textarea name="diagnosa" id="diagnosa" class="form-control" rows="2" required>{{ old('diagnosa', $rekamMedis->diagnosa) }}</textarea>
                        
                        @error('diagnosa')
                            <div style="color: red; font-size: 0.9em; margin-top: 5px;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilih Tindakan / Obat:</label>
                        <div style="max-height: 200px; overflow-y: auto; border: 1px solid #ced4da; padding: 10px; border-radius: 4px;">
                            @foreach($tindakan as $item)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="tindakan[]" 
                                           value="{{ $item->idkode_tindakan_terapi }}" 
                                           id="tindakan_{{ $item->idkode_tindakan_terapi }}"
                                           {{ in_array($item->idkode_tindakan_terapi, $selectedTindakan) ? 'checked' : '' }}>
                                    
                                    <label class="form-check-label" for="tindakan_{{ $item->idkode_tindakan_terapi }}">
                                        {{ $item->deskripsi_tindakan_terapi }} 
                                        <small style="color: #888;">({{ $item->kategori->nama_kategori }})</small>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('tindakan')
                            <div style="color: red; font-size: 0.9em; margin-top: 5px;">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.rekam-medis.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@endsection