@extends('layouts.main')
@section('title', 'Tambah Role User')

@section('content')
    <div class="content-box">
        <h1 class="page-title">Tambah Role ke User</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.role.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="iduser" class="form-label">Pilih User</label>
                <select name="iduser" id="iduser" class="form-control" required>
                    <option value="">-- Pilih User --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->iduser }}">{{ $user->nama }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="idrole" class="form-label">Pilih Role</label>
                <select name="idrole" id="idrole" class="form-control" required>
                    <option value="">-- Pilih Role --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->idrole }}">{{ $role->nama_role }}</option>
                    @endforeach
                </select>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.role.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
@endsection