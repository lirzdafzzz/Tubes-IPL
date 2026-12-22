@extends('layouts.app')

@section('title', $produk->nama_produk . ' - CHO & CO')

@section('content')
<main class="container py-4">
    <a href="{{ route('katalog.index') }}" class="d-inline-block mb-4 text-decoration-none">
        &larr; Kembali ke katalog
    </a>

    <div class="row g-4 align-items-start">
        <div class="col-md-6">
            <div class="bg-light rounded overflow-hidden d-flex align-items-center justify-content-center" style="min-height: 320px;">
                @if ($gambarUrl)
                    <img src="{{ $gambarUrl }}" alt="{{ $produk->nama_produk }}" class="img-fluid w-100" style="max-height: 560px; object-fit: contain;">
                @else
                    <div class="d-flex flex-column align-items-center justify-content-center text-secondary p-5 text-center" role="img" aria-label="Gambar {{ $produk->nama_produk }} belum tersedia">
                        <i class="bi bi-image fs-1 mb-2"></i>
                        <span>Gambar produk belum tersedia</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <p class="text-uppercase text-muted small mb-2">{{ $produk->kategori }}</p>
            <h1 class="h2 mb-3">{{ $produk->nama_produk }}</h1>
            <p class="fs-4 fw-bold text-primary mb-3">{{ format_rupiah($produk->harga) }}</p>

            @if ($produk->penjual)
                <p class="text-muted mb-3">Dijual oleh {{ $produk->penjual->nama_toko }}</p>
            @endif

            <h2 class="h5 mt-4">Deskripsi</h2>
            <p class="mb-4">{{ $produk->deskripsi ?: 'Deskripsi produk belum tersedia.' }}</p>

            <dl class="row mb-0">
                <dt class="col-sm-3">Ukuran</dt>
                <dd class="col-sm-9">{{ $produk->ukuran ?: 'Tidak tersedia' }}</dd>

                <dt class="col-sm-3">Warna</dt>
                <dd class="col-sm-9">{{ $produk->warna ?: 'Tidak tersedia' }}</dd>

                <dt class="col-sm-3">Stok</dt>
                <dd class="col-sm-9">{{ $produk->stok }}</dd>
            </dl>
        </div>
        
    </div>
    <a href="{{ url('/produk/' . $produk->id_produk . '/ulasan') }}" class="btn btn-cho mt-3">
    <i class="bi bi-star-fill me-1"></i> Lihat &amp; Beri Ulasan
</a>
</main>
@endsection
