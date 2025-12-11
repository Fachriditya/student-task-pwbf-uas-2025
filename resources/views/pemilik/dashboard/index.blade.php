@extends('layouts.main')

@section('title', 'Dashboard Pemilik')

@section('content')
    <div class="content-box mb-3">
        <h1>Halo, Pemilik!</h1>
        <p>
            Selamat datang, <strong>{{ session('user_name', 'Pemilik') }}</strong>.
        </p>
        <p>Silakan pilih menu di sidebar !!!</p>
    </div>
@endsection