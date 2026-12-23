@extends('layouts.app')

@section('title', '403 - Akses Ditolak')

@section('content')
<div class="text-center py-5">
    <h1 class="display-4 fw-bold text-danger">403</h1>
    <h2 class="h4">Akses ditolak</h2>
    <p class="text-muted">Anda tidak memiliki hak akses untuk membuka halaman ini.</p>
    <a href="{{ route('home') }}" class="btn btn-warning">Kembali ke beranda</a>
</div>
@endsection
