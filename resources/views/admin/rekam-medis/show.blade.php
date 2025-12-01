@extends('layouts.main')
@section('title', 'Detail Rekam Medis')

@section('content')
<div class="content-box">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title">Detail Rekam Medis</h1>
            <p class="mb-0">Informasi lengkap riwayat pemeriksaan dan tindakan medis.</p>
        </div>
        <a href="{{ route('admin.rekam-medis.index') }}" class="btn btn-default">Kembali</a>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light">
                    <h6 class="font-weight-bold mb-0" style="color: #4e73df;">Informasi Pasien & Dokter</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td class="text-muted" width="35%">No. Reservasi</td>
                            <td class="font-weight-bold">#{{ $rekamMedis->reservasi->no_urut ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal Periksa</td>
                            <td class="font-weight-bold">{{ \Carbon\Carbon::parse($rekamMedis->created_at)->translatedFormat('d F Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Nama Pasien</td>
                            <td class="font-weight-bold">{{ $rekamMedis->reservasi->pet->nama }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jenis / Ras</td>
                            <td>
                                {{ $rekamMedis->reservasi->pet->jenisHewan->nama_jenis_hewan ?? '-' }} 
                                <span class="text-muted">({{ $rekamMedis->reservasi->pet->rasHewan->nama_ras ?? '-' }})</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Pemilik</td>
                            <td>{{ $rekamMedis->reservasi->pet->pemilik->user->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Dokter Pemeriksa</td>
                            <td class="font-weight-bold text-primary">{{ $rekamMedis->dokter->user->nama ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light">
                    <h6 class="font-weight-bold mb-0" style="color: #4e73df;">Hasil Pemeriksaan</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="small text-muted font-weight-bold text-uppercase">Anamnesa (Keluhan)</label>
                        <div class="p-2 bg-light rounded border">
                            {{ $rekamMedis->anamnesa }}
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted font-weight-bold text-uppercase">Temuan Klinis</label>
                        <div class="p-2 bg-light rounded border">
                            {{ $rekamMedis->temuan_klinis }}
                        </div>
                    </div>
                    <div>
                        <label class="small text-muted font-weight-bold text-uppercase">Diagnosa Utama</label>
                        <div class="p-2 bg-light rounded border border-left-primary" style="border-left: 4px solid #4e73df !important;">
                            <strong style="color: #333;">{{ $rekamMedis->diagnosa }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <h5 class="font-weight-bold mb-3">Daftar Tindakan & Terapi (Obat)</h5>
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="thead-light">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="15%">Kode Tindakan</th>
                        <th>Nama Tindakan / Terapi</th>
                        <th>Kategori</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekamMedis->details as $detail)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td><code>{{ $detail->tindakan->kode ?? '-' }}</code></td>
                            <td>
                                <strong>{{ $detail->tindakan->deskripsi_tindakan_terapi ?? '-' }}</strong>
                            </td>
                            <td>
                                <span class="badge badge-secondary">
                                    {{ $detail->tindakan->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="text-muted font-italic">
                                {{ $detail->detail ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <em>Tidak ada tindakan atau obat yang tercatat untuk pasien ini.</em>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection