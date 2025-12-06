@extends('layouts.main')
@section('title', 'Input Tindakan & Resep')

@section('content')

    <div class="content-box">
        <h1 class="page-title">Input Tindakan & Resep</h1>
        <p>Silakan input tindakan medis dan resep obat untuk pasien ini.</p>

        <form action="{{ route('dokter.rekam-medis.update', $rekamMedis->idrekam_medis) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- KOLOM KIRI: DATA MEDIS UTAMA (READ ONLY) -->
                <div class="col-md-6">
                    
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Pasien / Reservasi:</label>
                        <input type="text" class="form-control" 
                               value="{{ $rekamMedis->reservasi->pet->nama }} - {{ $rekamMedis->reservasi->pet->pemilik->user->nama }}" 
                               disabled style="background-color: #e9ecef;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Anamnesa (Keluhan):</label>
                        <!-- Ditambahkan READONLY dan style abu-abu -->
                        <textarea class="form-control" rows="3" readonly style="background-color: #e9ecef;">{{ $rekamMedis->anamnesa }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Temuan Klinis:</label>
                        <textarea class="form-control" rows="2" readonly style="background-color: #e9ecef;">{{ $rekamMedis->temuan_klinis }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Diagnosa Utama:</label>
                        <textarea class="form-control" rows="2" readonly style="background-color: #e9ecef;">{{ $rekamMedis->diagnosa }}</textarea>
                        <small class="text-muted fst-italic">*Data medis di atas bersifat tetap.</small>
                    </div>

                </div>

                <!-- KOLOM KANAN: INPUT TINDAKAN (EDITABLE) -->
                <div class="col-md-6">
                    <div class="card border-primary mb-3">
                        <div class="card-header bg-primary text-white font-weight-bold">
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Daftar Tindakan/Obat:</label>
                                <div style="max-height: 300px; overflow-y: auto; border: 1px solid #ced4da; padding: 10px; border-radius: 4px;">
                                    @foreach($tindakan as $item)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="tindakan_id[]" 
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
                                @error('tindakan_id') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="detail_tindakan" class="form-label font-weight-bold">Catatan Resep / Dosis:</label>
                                <textarea name="detail_tindakan" id="detail_tindakan" class="form-control" rows="3" placeholder="Contoh: 3x1 hari sesudah makan...">{{ old('detail_tindakan', $rekamMedis->details->first()->detail ?? '') }}</textarea>
                                <small class="text-muted">*Catatan ini akan tersimpan untuk semua tindakan yang dipilih.</small>
                            </div>
                        </div>
                    </div>

                    <div class="text-right">
                        <a href="{{ route('dokter.rekam-medis.index') }}" class="btn btn-default">Batal</a>
                        <button type="submit" class="btn btn-primary ">
                            <i class="fas fa-save mr-1"></i> Simpan Data
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection