    @extends('layouts.main')
    @section('title', 'Tambah User Baru')

    @section('content')

        <!-- Content Box (Layer Putih) -->
        <div class="content-box">
            
            <h1 class="page-title">Tambah User Baru</h1>

            @if ($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 5px;">
            <strong>Terjadi Kesalahan!</strong>
            <ul style="margin-bottom: 0; margin-top: 5px; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

            <form action="{{ route('admin.user.store') }}" method="POST">
                @csrf
                
                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" 
                        class="form-control @error('nama') is-invalid @enderror" 
                        id="nama" 
                        name="nama" 
                        value="{{ old('nama') }}" 
                        required>
                    @error('nama') 
                        <small class="text-danger">{{ $message }}</small> 
                    @enderror
                </div>
                
                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required>
                    @error('email') 
                        <small class="text-danger">{{ $message }}</small> 
                    @enderror
                </div>
                
                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        id="password" 
                        name="password" 
                        required>
                    @error('password') 
                        <small class="text-danger">{{ $message }}</small> 
                    @enderror
                </div>

                <!-- Tombol -->
                <div class="btn-container">
                    <button type="submit" class="btn btn-primary">Simpan User</button>
                    <a href="{{ route('admin.user.index') }}" class="btn btn-default">Batal</a>
                </div>

            </form>

        </div>

    @endsection