@extends('layouts.main')
@section('title', 'Manajemen Data Pet')
@section('content')

    <div class="content-box">

        <h1 class="page-title">Manajemen Data Pet</h1>
        <p>Berikut adalah daftar hewan peliharaan yang terdaftar di sistem.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('admin.pet.create') }}" class="btn btn-primary">Tambah Data Pet Baru</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Pet</th>
                    <th>Pemilik</th>
                    <th>Jenis & Ras</th>
                    <th>Gender</th>
                    <th>Tgl Lahir</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pets as $pet)
                    <tr>
                        <td>{{ $pet->idpet }}</td>
                        <td>
                            <strong>{{ $pet->nama }}</strong><br>
                            <small class="text-muted">{{ $pet->warna_tanda }}</small>
                        </td>
                        <td>{{ $pet->pemilik->user->nama ?? 'Unknown' }}</td> 
                        <td>
                            {{ $pet->rasHewan->jenisHewan->nama_jenis_hewan ?? '-' }} <br>
                            <small>({{ $pet->rasHewan->nama_ras ?? '-' }})</small>
                        </td>
                        <td>
                            @if($pet->jenis_kelamin == 'J') Jantan @else Betina @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($pet->tanggal_lahir)->format('d-m-Y') }}</td>
                        <td class="text-right">
                            <div class="action-buttons">
                                <a href="{{ route('admin.pet.edit', $pet->idpet) }}" class="btn btn-blue">Edit</a>
                                
                                <form action="{{ route('admin.pet.destroy', $pet->idpet) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Hapus data pet {{ $pet->nama }}?');"
                                      class="form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-red">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Data Pet masih kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    
    </div>
@endsection