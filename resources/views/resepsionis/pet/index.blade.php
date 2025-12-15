@extends('layouts.main')
@section('title', 'Manajemen Data Pet')

@section('content')

    <div class="content-box">

        <h1 class="page-title">Manajemen Data Pet</h1>
        <p>Kelola data hewan peliharaan yang terdaftar di klinik.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('resepsionis.pet.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Data Pet Baru
            </a>
        </div>

        <table class="data-table" style="table-layout: auto;">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th>Nama Pet</th>
                    <th>Pemilik</th>
                    <th>Jenis & Ras</th>
                    <th>Gender</th>
                    <th style="min-width: 100px;">Tgl Lahir</th>
                    <th class="text-left" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pets as $pet)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $pet->nama }}</strong><br>
                            <small class="text-muted" style="color: #666;">{{ $pet->warna_tanda }}</small>
                        </td>
                        <td>{{ $pet->pemilik->user->nama ?? 'Unknown' }}</td> 
                        <td>
                            {{ $pet->rasHewan->jenisHewan->nama_jenis_hewan ?? '-' }} <br>
                            <small style="color: #666;">({{ $pet->rasHewan->nama_ras ?? '-' }})</small>
                        </td>
                        <td>
                            @if($pet->jenis_kelamin == 'J') 
                                <span class="badge badge-info">Jantan</span>
                            @else 
                                <span class="badge badge-warning">Betina</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($pet->tanggal_lahir)->format('d-m-Y') }}</td>
                        <td class="text-left">
                            <div class="action-buttons">
                                <a href="{{ route('resepsionis.pet.edit', $pet->idpet) }}" class="btn btn-blue">Edit</a>
                                
                                <form action="{{ route('resepsionis.pet.destroy', $pet->idpet) }}" 
                                      method="POST" 
                                      class="form-delete" 
                                      onsubmit="return confirm('Hapus data pet {{ $pet->nama }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-red">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Data Pet masih kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    
    </div>
@endsection