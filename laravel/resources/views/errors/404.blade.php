@extends('layouts.app')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<div class="text-center py-5">
    <h1 class="display-4 fw-bold text-warning">404</h1>
    <h2 class="h4">Halaman tidak ditemukan</h2>
    <p class="text-muted">Alamat yang Anda buka tidak tersedia atau sudah dipindahkan.</p>
    <a href="{{ route('home') }}" class="btn btn-warning">Kembali ke beranda</a>
</div>
@endsection
