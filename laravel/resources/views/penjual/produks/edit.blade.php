@extends('layouts.app')

@section('title', 'Edit Produk - Dashboard Penjual')

@section('content')
@include('penjual.partials.topbar')

<div class="card border-0 shadow-sm" style="border-radius: 14px;">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0">Edit Produk: {{ $produk->nama_produk }}</h2>
        <a href="{{ route('penjual.produks.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('penjual.produks.update', $produk) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('penjual.produks._form')

            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-cho px-4 fw-semibold">
                    <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('penjual.produks.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
