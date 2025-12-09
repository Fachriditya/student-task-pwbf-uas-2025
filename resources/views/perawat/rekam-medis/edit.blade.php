@extends('layouts.main')
@section('title', 'Edit Pemeriksaan Awal')

@section('content')

    <div class="content-box">
        <h1 class="page-title">Edit Pemeriksaan Awal</h1>
        <p>Perbarui data anamnesa, temuan klinis, atau dokter pemeriksa.</p>

        <form action="{{ route('perawat.rekam-medis.update', $rekamMedis->idrekam_medis) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-body">
                            
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Pasien / Reservasi:</label>
                                <input type="text" class="form-control" 
                                       value="{{ $rekamMedis->reservasi->pet->nama }} - {{ $rekamMedis->reservasi->pet->pemilik->user->nama }}" 
                                       disabled style="background-color: #e9ecef;">
                                <small class="text-muted">Data pasien tidak dapat diubah.</small>
                            </div>

                            <div class="mb-3">
                                <label for="dokter_pemeriksa" class="form-label font-weight-bold">Dokter Pemeriksa:</label>
                                <select name="dokter_pemeriksa" id="dokter_pemeriksa" class="form-control" required>
                                    <option value="">-- Pilih Dokter --</option>
                                    @foreach($dokter as $dok)
                                        <option value="{{ $dok->idrole_user }}" {{ old('dokter_pemeriksa', $rekamMedis->dokter_pemeriksa) == $dok->idrole_user ? 'selected' : '' }}>
                                            {{ $dok->user->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('dokter_pemeriksa') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label for="anamnesa" class="form-label font-weight-bold">Anamnesa (Keluhan):</label>
                                <textarea name="anamnesa" id="anamnesa" class="form-control" rows="3" required>{{ old('anamnesa', $rekamMedis->anamnesa) }}</textarea>
                                @error('anamnesa') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="temuan_klinis" class="form-label font-weight-bold">Temuan Klinis:</label>
                                <textarea name="temuan_klinis" id="temuan_klinis" class="form-control" rows="2" required>{{ old('temuan_klinis', $rekamMedis->temuan_klinis) }}</textarea>
                                @error('temuan_klinis') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="diagnosa" class="form-label font-weight-bold">Diagnosa Awal:</label>
                                <textarea name="diagnosa" id="diagnosa" class="form-control" rows="2" required>{{ old('diagnosa', $rekamMedis->diagnosa) }}</textarea>
                                @error('diagnosa') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-secondary mb-3" style="background-color: #fcfcfc;">
                        <div class="form-label font-weight-bold p-3 mb-0 text-muted">
                            <span><i class="fas fa-lock mr-1"></i> Tindakan/Obat (Diisi Dokter):</span>
                        </div>
                        
                        <div class="card-body p-0">
                            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                <table class="table table-bordered table-striped mb-0 small text-muted">
                                    <thead class="bg-light text-center">
                                        <tr>
                                            <th style="width: 45%;">Tindakan / Obat</th>
                                            <th style="width: 40%;">Catatan (Dosis)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($rekamMedis->details as $detail)
                                            <tr>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm" 
                                                           value="{{ $detail->tindakan->deskripsi_tindakan_terapi ?? '-' }}" 
                                                           disabled style="cursor: not-allowed; background-color: #e9ecef;">
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm" 
                                                           value="{{ $detail->detail }}" 
                                                           disabled style="cursor: not-allowed; background-color: #e9ecef;">
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center py-3 font-italic">
                                                    Belum ada tindakan yang diinput Dokter.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <br>
                            
                            <div class="p-3 bg-light border-top text-center">
                                <div class="small text-muted font-italic">
                                    <i class="fas fa-info-circle mr-1"></i> Data di tabel ini dikelola oleh Dokter.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-right mt-3">
                        <a href="{{ route('perawat.rekam-medis.index', ['idpet' => $rekamMedis->reservasi->pet->idpet]) }}" 
                           class="btn btn-default mr-2">
                           Batal
                        </a>
                        
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection