@extends('layouts.main')
@section('title', 'Tambah Ras Hewan')

@section('content')
    <div class="content-box">
        <h1 class="page-title">Tambah Ras Hewan Baru</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.ras-hewan.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="idjenis_hewan" class="form-label">Jenis Hewan</label>
                <select name="idjenis_hewan" id="idjenis_hewan" class="form-control" required>
                    <option value="">-- Pilih Jenis Hewan --</option>
                    @foreach($jenisHewan as $jenis)
                        <option value="{{ $jenis->idjenis_hewan }}">{{ $jenis->nama_jenis_hewan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="nama_ras" class="form-label">Nama Ras</label>
                <input type="text" name="nama_ras" id="nama_ras" class="form-control" placeholder="Contoh: Anggora, Bulldog, dll" required>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.ras-hewan.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@endsection