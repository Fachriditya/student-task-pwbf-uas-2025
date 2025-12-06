@extends('layouts.main')
@section('title', 'Detail Rekam Medis')

@section('content')
<div class="content-box">
    
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h1 class="page-title mb-1" style="font-size: 1.5rem; border: none;"><strong> Detail Rekam Medis </strong></h1>
            <p class="text-muted mb-0">
                No. ID: <b>#{{ $rekamMedis->idrekam_medis }}</b> &bull; 
                Tanggal: {{ \Carbon\Carbon::parse($rekamMedis->created_at)->translatedFormat('d F Y H:i') }}
            </p>
        </div>
        <a href="{{ route('dokter.rekam-medis.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <br>

    <div class="row">
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white font-weight-bold text-primary border-bottom">
                    <i class="fas fa-user-injured mr-2"></i><b> Data Pasien & Dokter </b>
                </div>
                <br>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <tr>
                            <td width="40%" class="text-muted pl-4">No. Reservasi</td>
                            <td class="font-weight-bold">: #{{ $rekamMedis->reservasi->no_urut ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-4">Nama Hewan</td>
                            <td class="font-weight-bold" style="font-size: 1.1em;">
                                : {{ $rekamMedis->reservasi->pet->nama }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-4">Jenis / Ras</td>
                            <td>
                                : {{ $rekamMedis->reservasi->pet->jenisHewan->nama_jenis_hewan ?? '-' }} 
                                <span class="text-muted">({{ $rekamMedis->reservasi->pet->rasHewan->nama_ras ?? '-' }})</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-4">Pemilik</td>
                            <td>: {{ $rekamMedis->reservasi->pet->pemilik->user->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-4">Dokter Pemeriksa</td>
                            <td class="text-primary font-weight-bold">
                                : {{ $rekamMedis->dokter->user->nama ?? '-' }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <br>

        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white font-weight-bold text-success border-bottom">
                    <i class="fas fa-stethoscope mr-2"></i><b> Hasil Pemeriksaan </b>
                </div>
                <div class="card-body">
                    
                <br>
                    <div class="mb-3">
                        <label class="form-label text-muted small text-uppercase">Anamnesa (Keluhan)</label>
                        <textarea class="form-control" rows="3" readonly style="background-color: #f8fafc; resize: none;">{{ $rekamMedis->anamnesa }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small text-uppercase">Temuan Klinis</label>
                        <textarea class="form-control" rows="3" readonly style="background-color: #f8fafc; resize: none;">{{ $rekamMedis->temuan_klinis }}</textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label text-primary font-weight-bold small text-uppercase">Diagnosa Utama</label>
                        <input type="text" class="form-control font-weight-bold text-primary" value="{{ $rekamMedis->diagnosa }}" readonly style="background-color: #f8fafc; font-size: 1.1em;">
                    </div>

                </div>
            </div>
        </div>
    </div>

    <br>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white font-weight-bold text-info border-bottom">
            <i class="fas fa-pills mr-2"></i> <b>Tindakan & Resep Obat</b>
        </div>
        
        <div class="card-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%;">No</th>
                        <th class="text-center" style="width: 15%;">Kode</th>
                        <th style="width: 30%;">Nama Tindakan / Obat</th>
                        <th style="width: 20%;">Kategori</th>
                        <th style="width: 30%;">Catatan Tambahan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekamMedis->details as $detail)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center font-weight-bold">{{ $detail->tindakan->kode ?? '-' }}</td>
                            <td>{{ $detail->tindakan->deskripsi_tindakan_terapi ?? '-' }}</td>
                            <td>
                                {{ $detail->tindakan->kategori->nama_kategori ?? '-' }}
                            </td>
                            
                            @if($loop->first)
                                <td rowspan="{{ $rekamMedis->details->count() }}" class="text-muted font-italic align-middle text-center" style="background-color: #fcfcfc;">
                                    {{ $detail->detail ?? '-' }}
                                </td>
                            @endif

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Tidak ada data tindakan atau obat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <br>
        
        <div class="card-footer bg-white text-center py-3">
            <button class="btn btn-primary btn-sm" onclick="window.print()">
                <i class="fas fa-print mr-1"></i> Cetak Halaman
            </button>
        </div>
    </div>

</div>
@endsection