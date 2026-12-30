@extends('layouts.app')

@section('title', 'Semua Produk - CHO & CO')

@section('content')
<main class="container py-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <h1 class="h2 mb-0">Semua Produk</h1>
        <a href="{{ route('katalog.index') }}" class="text-decoration-none">Kembali ke katalog</a>
    </div>

    <form action="{{ route('katalog.semua') }}" method="GET" class="row g-3 align-items-end mb-4">
        <div class="col-12 col-md-5">
            <label for="catalog-search" class="form-label">Cari produk</label>
            <input
                type="search"
                id="catalog-search"
                name="q"
                value="{{ $search }}"
                class="form-control"
                placeholder="Nama, kategori, atau deskripsi">
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <label for="catalog-category" class="form-label">Kategori</label>
            <select id="catalog-category" name="kategori" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($kategoriOptions as $value => $label)
                    <option value="{{ $value }}" @if ($kategoriAktif === $value) selected @endif>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-12 col-sm-6 col-md-2">
            <label for="catalog-sort" class="form-label">Urutkan</label>
            <select id="catalog-sort" name="sort" class="form-select">
                <option value="terbaru" @if ($sort === 'terbaru') selected @endif>Terbaru</option>
                <option value="terlaris" @if ($sort === 'terlaris') selected @endif>Terlaris</option>
                <option value="harga_terendah" @if ($sort === 'harga_terendah') selected @endif>Harga terendah</option>
                <option value="harga_tertinggi" @if ($sort === 'harga_tertinggi') selected @endif>Harga tertinggi</option>
            </select>
        </div>

        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-dark flex-grow-1">Terapkan</button>
            <a href="{{ route('katalog.semua') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <p class="text-muted mb-3">Menampilkan {{ $produks->count() }} produk.</p>

    @if ($produks->isNotEmpty())
        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
            @foreach ($produks as $produk)
                <div class="col">
                    <x-product-card :produk="$produk" />
                </div>
            @endforeach
        </div>
    @else
        <p>Belum ada produk yang sesuai dengan pencarian atau filter.</p>
    @endif
</main>
@endsection
