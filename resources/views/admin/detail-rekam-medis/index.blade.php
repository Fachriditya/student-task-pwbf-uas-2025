@extends('layouts.main')
@section('title', 'Laporan Tindakan & Obat')

@section('content')
    <div class="content-box">

        <h1>Laporan Tindakan & Obat</h1>
        <p>Daftar seluruh tindakan medis dan obat yang telah diberikan kepada pasien.</p>

        <div class="mb-3">
            <a href="{{ route('admin.detail-rekam-medis.create') }}" class="btn btn-primary">
                Tambah Item Manual
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Nama Tindakan / Obat</th>
                    <th>Kategori</th>
                    <th>Dokter</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($details as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->rekamMedis->created_at)->format('d/m/Y') }}
                        </td>
                        <td>
                            <strong>{{ $item->rekamMedis->reservasi->pet->nama ?? '-' }}</strong>
                        </td>
                        <td>
                            <strong>{{ $item->tindakan->deskripsi_tindakan_terapi ?? '-' }}</strong>
                            <br>
                            <small style="color: #888;">{{ $item->detail ?? '' }}</small>
                        </td>
                        <td>
                            <span class="badge badge-secondary">
                                {{ $item->tindakan->kategori->nama_kategori ?? '-' }}
                            </span>
                        </td>
                        <td>
                            {{ $item->rekamMedis->dokter->user->nama ?? '-' }}
                        </td>
                        <td class="text-right">
                            <a href="{{ route('admin.detail-rekam-medis.edit', $item->iddetail_rekam_medis) }}" class="btn btn-blue btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('admin.detail-rekam-medis.destroy', $item->iddetail_rekam_medis) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-red btn-sm" onclick="return confirm('Hapus item ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div> 
@endsection