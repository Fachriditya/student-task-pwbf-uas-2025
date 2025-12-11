@extends('layouts.main')
@section('title', 'Hewan Peliharaan Saya')

@section('content')

    <div class="content-box">

        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="page-title">Hewan Peliharaan Saya</h1>
                <p class="text-muted">Daftar hewan kesayangan Anda yang terdaftar di klinik kami.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error mb-3">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="data-table" style="table-layout: auto; width: 100%;">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%;">No</th>
                        <th>Profil Hewan</th>
                        <th>Jenis & Ras</th>
                        <th>Gender</th>
                        <th style="min-width: 100px;">Umur</th>
                        <th class="text-center" style="width: 15%;">Riwayat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pets as $index => $pet)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $pet->nama }}</strong><br>
                                <small class="text-muted" style="color: #666;">
                                    <i class="fas fa-tag mr-1"></i> {{ $pet->warna_tanda }}
                                </small>
                            </td>
                            <td>
                                {{ $pet->rasHewan->jenisHewan->nama_jenis_hewan ?? '-' }} <br>
                                <small style="color: #666;">({{ $pet->rasHewan->nama_ras ?? '-' }})</small>
                            </td>
                            <td>
                                @if($pet->jenis_kelamin == 'J') 
                                    <span class="badge badge-info"><i class="fas fa-mars"></i> Jantan</span>
                                @else 
                                    <span class="badge badge-warning"><i class="fas fa-venus"></i> Betina</span>
                                @endif
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($pet->tanggal_lahir)->format('d M Y') }} <br>
                                <small class="text-muted">
                                    ({{ \Carbon\Carbon::parse($pet->tanggal_lahir)->age }} Thn)
                                </small>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('pemilik.rekam-medis.index', ['idpet' => $pet->idpet]) }}" 
                                   class="btn btn-blue btn-sm" 
                                   title="Lihat Riwayat Kesehatan">
                                    <i class="fas fa-notes-medical mr-1"></i> Riwayat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="empty-state">
                                    <i class="fas fa-paw fa-3x mb-3" style="color: #ddd;"></i>
                                    <p>Anda belum memiliki hewan yang terdaftar.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    
    </div>
@endsection