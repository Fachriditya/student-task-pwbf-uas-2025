@extends('layouts.main')
@section('title', 'Edit Data Pet')

@section('content')
    <div class="content-box">
        <h1 class="page-title">Edit Data Pet</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pet.update', $pet->idpet) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="idpemilik" class="form-label">Pemilik</label>
                <select name="idpemilik" id="idpemilik" class="form-control" required>
                    <option value="">-- Pilih Pemilik --</option>
                    @foreach($pemilik as $p)
                        <option value="{{ $p->idpemilik }}" {{ $pet->idpemilik == $p->idpemilik ? 'selected' : '' }}>
                            {{ $p->user->nama ?? 'No Name' }} ({{ $p->alamat }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Hewan</label>
                <input type="text" name="nama" id="nama" class="form-control" value="{{ $pet->nama }}" required>
            </div>

            <div class="mb-3">
                <label for="idras_hewan" class="form-label">Jenis & Ras Hewan</label>
                <select name="idras_hewan" id="idras_hewan" class="form-control" required>
                    <option value="">-- Pilih Jenis & Ras --</option>
                    
                    @foreach($jenisHewan as $jenis)
                        <optgroup label="{{ $jenis->nama_jenis_hewan }}">
                            @foreach($jenis->rasHewan as $ras)
                                <option value="{{ $ras->idras_hewan }}" 
                                    {{ $pet->idras_hewan == $ras->idras_hewan ? 'selected' : '' }}>
                                    {{ $ras->nama_ras }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                    <option value="J" {{ $pet->jenis_kelamin == 'J' ? 'selected' : '' }}>Jantan</option>
                    <option value="B" {{ $pet->jenis_kelamin == 'B' ? 'selected' : '' }}>Betina</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="{{ $pet->tanggal_lahir }}" required>
            </div>

            <div class="mb-3">
                <label for="warna_tanda" class="form-label">Warna / Tanda Khusus</label>
                <input type="text" name="warna_tanda" id="warna_tanda" class="form-control" value="{{ $pet->warna_tanda }}">
            </div>

            <div class="btn-container">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.pet.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@endsection