@extends('layouts.main')
@section('title', 'Tambah Rekam Medis (Perawat)')

@section('content')

    <div class="content-box">
        <h1>Input Pemeriksaan Awal</h1>
        <p>Silakan input data anamnesa, temuan klinis, dan pilih dokter pemeriksa.</p>

        <form action="{{ route('perawat.rekam-medis.store') }}" method="POST">
            @csrf
            
            <input type="hidden" name="idpet_origin" value="{{ $idpet }}">

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="idreservasi_dokter" class="form-label font-weight-bold">Pilih Pasien / Reservasi:</label>
                        <select name="idreservasi_dokter" id="idreservasi_dokter" class="form-control" required>
                            <option value="" data-dokter-nama="-">-- Cari Pasien --</option>
                            @foreach($reservasi as $res)
                                <option value="{{ $res->idreservasi_dokter }}" 
                                        data-dokter-nama="{{ $res->dokter->user->nama ?? 'Dokter Tidak Ditemukan' }}"
                                        {{ old('idreservasi_dokter') == $res->idreservasi_dokter ? 'selected' : '' }}>
                                    {{ $res->pet->nama }} - {{ $res->pet->pemilik->user->nama ?? '-' }} 
                                    ({{ \Carbon\Carbon::parse($res->waktu_daftar)->format('d/m/Y H:i') }})
                                </option>
                            @endforeach
                        </select>
                        @error('idreservasi_dokter') <div class="text-danger small">{{ $message }}</div> @enderror
                        @if($reservasi->isEmpty())
                            <small class="text-danger">*Tidak ada jadwal reservasi pending untuk hewan ini.</small>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="dokter_display" class="form-label font-weight-bold">Dokter Pemeriksa:</label>
                        <input type="text" id="dokter_display" class="form-control" 
                               value="-" 
                               readonly 
                               style="background-color: #e9ecef; cursor: not-allowed;">
                        <small class="text-muted">*Dokter otomatis terpilih sesuai jadwal reservasi.</small>
                    </div>

                    <div class="mb-3">
                        <label for="anamnesa" class="form-label font-weight-bold">Anamnesa (Keluhan):</label>
                        <textarea name="anamnesa" id="anamnesa" class="form-control" rows="3" required>{{ old('anamnesa') }}</textarea>
                        @error('anamnesa') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="temuan_klinis" class="form-label font-weight-bold">Temuan Klinis:</label>
                        <textarea name="temuan_klinis" id="temuan_klinis" class="form-control" rows="2" required>{{ old('temuan_klinis') }}</textarea>
                        @error('temuan_klinis') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="diagnosa" class="form-label font-weight-bold">Diagnosa Awal:</label>
                        <textarea name="diagnosa" id="diagnosa" class="form-control" rows="2" required>{{ old('diagnosa') }}</textarea>
                        @error('diagnosa') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-secondary mb-3" style="background-color: #fcfcfc;">
                        <div class="form-label font-weight-bold p-3 mb-0 text-muted">
                            <span><i class="fas fa-lock mr-1"></i> Daftar Tindakan/Obat (Area Dokter):</span>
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
                                        <tr>
                                            <td>
                                                <select class="form-control form-control-sm" disabled style="cursor: not-allowed; background-color: #e9ecef;">
                                                    <option>-- Menunggu Input Dokter --</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" placeholder="Diisi oleh Dokter..." disabled style="cursor: not-allowed; background-color: #e9ecef;">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <br>
                            
                            <div class="p-3 bg-light border-top text-center">
                                <div class="mt-2 small text-muted font-italic">
                                    Bagian ini hanya dapat diisi oleh Dokter Pemeriksa.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-right mt-3">
                        <a href="{{ $idpet ? route('perawat.pet.index') : route('perawat.rekam-medis.index') }}" class="btn btn-default">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary" {{ $reservasi->isEmpty() ? 'disabled' : '' }}>Simpan Pemeriksaan Awal</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reservasiSelect = document.getElementById('idreservasi_dokter');
            const dokterInput = document.getElementById('dokter_display');

            reservasiSelect.addEventListener('change', function() {
                const selectedOption = reservasiSelect.options[reservasiSelect.selectedIndex];
                const namaDokter = selectedOption.getAttribute('data-dokter-nama');
                
                if (namaDokter) {
                    dokterInput.value = namaDokter;
                } else {
                    dokterInput.value = "-";
                }
            });
        });
    </script>

@endsection