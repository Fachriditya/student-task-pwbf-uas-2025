@extends('layouts.main')
@section('title', 'Edit Kategori Klinis')

@section('content')
    <div class="content-box">
        <h1 class="page-title">Edit Kategori Klinis</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.kategori-klinis.update', $kategoriKlinis->idkategori_klinis) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="nama_kategori_klinis" class="form-label">Nama Kategori Klinis</label>
                <input type="text" name="nama_kategori_klinis" id="nama_kategori_klinis" class="form-control" value="{{ $kategoriKlinis->nama_kategori_klinis }}" required>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.kategori-klinis.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@endsection