@extends('layouts.main')
@section('title', 'Input Tindakan & Resep')

@section('content')

    <div class="content-box">
        <h1 class="page-title">Input Tindakan & Resep</h1>
        <p>Silakan input tindakan medis dan resep obat secara rinci per item.</p>

        <form action="{{ route('dokter.rekam-medis.update', $rekamMedis->idrekam_medis) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Pasien / Reservasi:</label>
                        <input type="text" class="form-control" 
                               value="{{ $rekamMedis->reservasi->pet->nama }} - {{ $rekamMedis->reservasi->pet->pemilik->user->nama }}" 
                               disabled style="background-color: #e9ecef;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Anamnesa (Keluhan):</label>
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
                                            <th style="width: 15%;"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tindakan-container">
                                        @forelse($rekamMedis->details as $detail)
                                            <tr>
                                                <td>
                                                    <select name="tindakan_id[]" class="form-control form-control-sm" required>
                                                        <option value="">-- Pilih --</option>
                                                        @foreach($tindakan as $t)
                                                            <option value="{{ $t->idkode_tindakan_terapi }}" 
                                                                {{ $t->idkode_tindakan_terapi == $detail->idkode_tindakan_terapi ? 'selected' : '' }}>
                                                                {{ $t->deskripsi_tindakan_terapi }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" name="detail[]" class="form-control form-control-sm" 
                                                           placeholder="Dosis..." 
                                                           value="{{ $detail->detail }}">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-red btn-sm btn-remove">Hapus</button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td>
                                                    <select name="tindakan_id[]" class="form-control form-control-sm" required>
                                                        <option value="">-- Pilih --</option>
                                                        @foreach($tindakan as $t)
                                                            <option value="{{ $t->idkode_tindakan_terapi }}">
                                                                {{ $t->deskripsi_tindakan_terapi }}
                                                            </option>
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
                                        @endforelse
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
                        <a href="{{ route('dokter.rekam-medis.index') }}" class="btn btn-default">Batal</a>
                        <button type="submit" class="btn btn-primary shadow-sm">
                            <i class="fas fa-save mr-1"></i> Simpan Data
                        </button>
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