@extends('layouts.main')
@section('title', 'Tambah Rekam Medis (Admin)')
@section('content')

    <div class="content-box">
        <h1>Tambah Rekam Medis Manual</h1>
        <p>Silakan input data rekam medis pasien dan tindakan yang diberikan.</p>

        <form action="{{ route('admin.rekam-medis.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="idreservasi_dokter" class="form-label font-weight-bold">Pilih Pasien / Reservasi:</label>
                        <select name="idreservasi_dokter" id="idreservasi_dokter" class="form-control" required>
                            <option value="">-- Cari Pasien --</option>
                            @foreach($reservasi as $res)
                                <option value="{{ $res->idreservasi_dokter }}" {{ old('idreservasi_dokter') == $res->idreservasi_dokter ? 'selected' : '' }}>
                                    {{ $res->pet->nama }} - {{ $res->pet->pemilik->user->nama }} 
                                    ({{ \Carbon\Carbon::parse($res->waktu_daftar)->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('idreservasi_dokter') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="dokter_pemeriksa" class="form-label font-weight-bold">Dokter Pemeriksa:</label>
                        <select name="dokter_pemeriksa" id="dokter_pemeriksa" class="form-control" required>
                            <option value="">-- Pilih Dokter --</option>
                            @foreach($dokter as $dok)
                                <option value="{{ $dok->idrole_user }}" {{ old('dokter_pemeriksa') == $dok->idrole_user ? 'selected' : '' }}>
                                    {{ $dok->user->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('dokter_pemeriksa') <div class="text-danger small">{{ $message }}</div> @enderror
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
                        <label for="diagnosa" class="form-label font-weight-bold">Diagnosa Utama:</label>
                        <textarea name="diagnosa" id="diagnosa" class="form-control" rows="2" required>{{ old('diagnosa') }}</textarea>
                        @error('diagnosa') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-primary mb-3">
                        <div class="form-label font-weight-bold">
                            <span>Daftar Tindakan/Obat:</span>
                        </div>
                        
                        <div class="card-body p-0">
                            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                <table class="table table-bordered table-striped mb-0 small" id="table-tindakan">
                                    <thead class="bg-light text-center">
                                        <tr>
                                            <th style="width: 45%;">Tindakan / Obat</th>
                                            <th style="width: 40%;">Catatan (Dosis)</th>
                                            <th style="width: 15%;"> </th>
                                        </tr>
                                    </thead>
                                    <tbody id="tindakan-container">
                                        <tr>
                                            <td>
                                                <select name="tindakan_id[]" class="form-control form-control-sm" required>
                                                    <option value="">-- Pilih --</option>
                                                    @foreach($tindakan as $t)
                                                        <option value="{{ $t->idkode_tindakan_terapi }}">{{ $t->deskripsi_tindakan_terapi }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="detail[]" class="form-control form-control-sm" placeholder="Dosis...">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-red btn-sm btn-remove">Hapus</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="p-3 bg-light border-top">
                                <button type="button" class="btn btn-blue btn-sm" id="btn-add-row">
                                    <i class="fas fa-plus mr-1"></i> Tambah Baris
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="text-right mt-3">
                        <a href="{{ route('admin.rekam-medis.index') }}" class="btn btn-default">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('tindakan-container');
            const btnAdd = document.getElementById('btn-add-row');

            const tindakanOptions = `
                <option value="">-- Pilih --</option>
                @foreach($tindakan as $t)
                    <option value="{{ $t->idkode_tindakan_terapi }}">{{ $t->deskripsi_tindakan_terapi }}</option>
                @endforeach
            `;

            btnAdd.addEventListener('click', function() {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <select name="tindakan_id[]" class="form-control form-control-sm" required>
                            ${tindakanOptions}
                        </select>
                    </td>
                    <td>
                        <input type="text" name="detail[]" class="form-control form-control-sm" placeholder="Dosis...">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-red btn-sm btn-remove">Hapus</button>
                    </td>
                `;
                container.appendChild(tr);
            });

            container.addEventListener('click', function(e) {
                if (e.target.classList.contains('btn-remove') || e.target.closest('.btn-remove')) {
                    const row = e.target.closest('tr');
                    const totalRows = container.querySelectorAll('tr').length;

                    if (totalRows > 1) {
                        row.remove();
                    } else {
                        row.querySelector('select').value = '';
                        row.querySelector('input').value = '';
                        alert('Minimal satu tindakan harus ada.');
                    }
                }
            });
        });
    </script>
@endsection