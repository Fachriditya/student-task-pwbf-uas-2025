@extends('layouts.main')
@section('title', 'Edit Tindakan Terapi')

@section('content')
    <div class="content-box">
        <h1 class="page-title">Edit Tindakan Terapi</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.tindakan-terapi.update', $tindakan->idkode_tindakan_terapi) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="kode" class="form-label">Kode Tindakan</label>
                <input type="text" name="kode" id="kode" class="form-control" value="{{ $tindakan->kode }}" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi_tindakan_terapi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi_tindakan_terapi" id="deskripsi_tindakan_terapi" class="form-control" rows="3" required>{{ $tindakan->deskripsi_tindakan_terapi }}</textarea>
            </div>

            <div class="mb-3">
                <label for="idkategori" class="form-label">Kategori</label>
                <select name="idkategori" id="idkategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->idkategori }}" 
                            {{ $tindakan->idkategori == $kat->idkategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="idkategori_klinis" class="form-label">Kategori Klinis</label>
                <select name="idkategori_klinis" id="idkategori_klinis" class="form-control" required>
                    <option value="">-- Pilih Kategori Klinis --</option>
                    @foreach($kategoriKlinis as $klinis)
                        <option value="{{ $klinis->idkategori_klinis }}" 
                            {{ $tindakan->idkategori_klinis == $klinis->idkategori_klinis ? 'selected' : '' }}>
                            {{ $klinis->nama_kategori_klinis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.tindakan-terapi.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@endsection