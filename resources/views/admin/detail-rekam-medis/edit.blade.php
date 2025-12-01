@extends('layouts.main')
@section('title', 'Edit Item Tindakan')
@section('content')

    <div class="content-box">
        <h1>Edit Item Tindakan/Obat</h1>
        <p>Ubah detail penggunaan tindakan atau obat pada rekam medis pasien.</p>

        <form action="{{ route('admin.detail-rekam-medis.update', $detail->iddetail_rekam_medis) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-5">
                    <div class="alert alert-info">
                        <h5>Info Konteks</h5>
                        <hr>
                        <p><strong>Pasien:</strong> {{ $detail->rekamMedis->reservasi->pet->nama }}</p>
                        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($detail->rekamMedis->created_at)->format('d M Y') }}</p>
                        <p><strong>Dokter:</strong> {{ $detail->rekamMedis->dokter->user->nama ?? '-' }}</p>
                    </div>
                </div>

                <div class="col-md-7">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Tindakan / Obat:</label>
                        <select name="idkode_tindakan_terapi" class="form-control select2" required>
                            @foreach($tindakanMaster as $tm)
                                <option value="{{ $tm->idkode_tindakan_terapi }}" 
                                    {{ $detail->idkode_tindakan_terapi == $tm->idkode_tindakan_terapi ? 'selected' : '' }}>
                                    {{ $tm->deskripsi_tindakan_terapi }} ({{ $tm->kategori->nama_kategori }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan Detail (Dosis/Keterangan):</label>
                        <textarea name="detail" class="form-control" rows="3" placeholder="Contoh: Dosis 5ml, di kaki kiri">{{ old('detail', $detail->detail) }}</textarea>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-blue">Simpan Perubahan</button>
                        <a href="{{ route('admin.detail-rekam-medis.index') }}" class="btn btn-default">Batal</a>
                    </div>

                </div>
            </div>
        </form>
    </div>
@endsection 