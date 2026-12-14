@extends('layouts.app')

@section('title', '500 - Kesalahan Server')

@section('content')
<div class="text-center py-5">
    <h1 class="display-4 fw-bold text-danger">500</h1>
    <h2 class="h4">Terjadi kesalahan</h2>
    <p class="text-muted">Server mengalami gangguan. Silakan coba lagi beberapa saat.</p>
    <a href="{{ route('home') }}" class="btn btn-warning">Kembali ke beranda</a>
</div>
@endsection
