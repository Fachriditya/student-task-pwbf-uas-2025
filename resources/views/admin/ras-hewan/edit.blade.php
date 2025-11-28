@extends('layouts.main')
@section('title', 'Edit Ras Hewan')

@section('content')
    <div class="content-box">
        <h1 class="page-title">Edit Ras Hewan</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.ras-hewan.update', $ras->idras_hewan) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="idjenis_hewan" class="form-label">Jenis Hewan</label>
                <select name="idjenis_hewan" id="idjenis_hewan" class="form-control" required>
                    <option value="">-- Pilih Jenis Hewan --</option>
                    @foreach($jenisHewan as $jenis)
                        <option value="{{ $jenis->idjenis_hewan }}" 
                            {{ $ras->idjenis_hewan == $jenis->idjenis_hewan ? 'selected' : '' }}>
                            {{ $jenis->nama_jenis_hewan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="nama_ras" class="form-label">Nama Ras</label>
                <input type="text" name="nama_ras" id="nama_ras" class="form-control" value="{{ $ras->nama_ras }}" required>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.ras-hewan.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@endsection