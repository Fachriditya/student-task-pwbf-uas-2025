@extends('layouts.main')
@section('title', 'Tambah Data Pet')

@section('content')
    <div class="content-box">
        <h1 class="page-title">Tambah Data Pet Baru</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pet.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="idpemilik" class="form-label">Pemilik</label>
                <select name="idpemilik" id="idpemilik" class="form-control" required>
                    <option value="">-- Pilih Pemilik --</option>
                    @foreach($pemilik as $p)
                        <option value="{{ $p->idpemilik }}">{{ $p->user->nama ?? 'No Name' }} ({{ $p->alamat }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Hewan</label>
                <input type="text" name="nama" id="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="idras_hewan" class="form-label">Jenis & Ras Hewan</label>
                <select name="idras_hewan" id="idras_hewan" class="form-control" required>
                    <option value="">-- Pilih Jenis & Ras --</option>
                    
                    @foreach($jenisHewan as $jenis)
                        <optgroup label="{{ $jenis->nama_jenis_hewan }}">
                            @foreach($jenis->rasHewan as $ras)
                                <option value="{{ $ras->idras_hewan }}">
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
                    <option value="" selected disabled>-- Pilih Jenis Kelamin --</option>
                    <option value="J">Jantan</option>
                    <option value="B">Betina</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="warna_tanda" class="form-label">Warna / Tanda Khusus</label>
                <input type="text" name="warna_tanda" id="warna_tanda" class="form-control" placeholder="Contoh: Putih Belang Hitam">
            </div>

            <div class="btn-container">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.pet.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@endsection