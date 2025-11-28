@extends('layouts.main')
@section('title', 'Edit Role User')

@section('content')
    <div class="content-box">
        <h1 class="page-title">Edit Role User: {{ $user->nama }}</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.role.update', $user->iduser) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Nama User</label>
                <input type="text" class="form-control" value="{{ $user->nama }}" disabled style="background: #eee;">
            </div>

            <div class="mb-3">
                <label for="idrole" class="form-label">Role / Jabatan</label>
                <select name="idrole" id="idrole" class="form-control" required>
                    <option value="">-- Pilih Role --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->idrole }}" 
                            {{ $user->roles->contains('idrole', $role->idrole) ? 'selected' : '' }}>
                            {{ $role->nama_role }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn btn-primary">Update Role</button>
                <a href="{{ route('admin.role.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@endsection