@extends('layouts.app')

@section('title', 'Katalog Produk - CHO & CO')

@push('styles')
<style>
    .filter-card {
        border: 1px solid #e7d9ca;
        border-radius: 14px;
        background: #fff;
    }

    .product-card {
        border: 1px solid #e7d9ca;
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(87, 57, 30, 0.10);
    }

    .product-img-wrap {
        aspect-ratio: 4 / 5;
        background: #f8f5f2;
        overflow: hidden;
        position: relative;
    }

    .product-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .badge-category {
        background: rgba(255, 255, 255, 0.92);
        color: #a9562c;
        border: 1px solid #e7d9ca;
        font-weight: 600;
    }

    .size-pill {
        font-size: 11px;
        padding: 2px 7px;
        border-radius: 999px;
        background: #f5efe8;
        color: #6b5340;
        border: 1px solid #e5d7c8;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="h3 fw-bold mb-1">Katalog Produk Fashion</h1>
        <p class="text-muted mb-0">
            Menampilkan {{ $produks->total() }} produk terverifikasi (disetujui)
            @if (!empty($filters['kategori']))
                dalam kategori <strong>{{ $filters['kategori'] }}</strong>
            @endif
        </p>
    </div>

    @if (collect($filters)->filter(fn($v) => $v !== null && $v !== '')->isNotEmpty())
        <a href="{{ route('katalog.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Semua Filter
        </a>
    @endif
</div>

<div class="row g-4">
    <!-- SIDEBAR FILTER -->
    <div class="col-lg-3">
        <div class="filter-card p-3 p-md-4 shadow-sm">
            <h2 class="h6 fw-bold text-uppercase mb-3">
                <i class="bi bi-funnel me-1 text-warning"></i> Cari &amp; Filter Produk
            </h2>

            <form action="{{ route('katalog.index') }}" method="GET" class="vstack gap-3">
                <div>
                    <label for="search" class="form-label small fw-semibold">Kata Kunci</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $filters['search'] ?? $filters['q'] ?? '' }}"
                        class="form-control form-control-sm"
                        placeholder="Nama produk, warna...">
                </div>

                <div>
                    <label for="kategori" class="form-label small fw-semibold">Kategori</label>
                    <select id="kategori" name="kategori" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat }}" @selected(strcasecmp((string) ($filters['kategori'] ?? ''), $kat) === 0)>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="ukuran" class="form-label small fw-semibold">Ukuran</label>
                    <select id="ukuran" name="ukuran" class="form-select form-select-sm">
                        <option value="">Semua Ukuran</option>
                        @foreach ($ukuranList as $uk)
                            <option value="{{ $uk }}" @selected(strcasecmp((string) ($filters['ukuran'] ?? ''), $uk) === 0)>
                                {{ $uk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label small fw-semibold">Rentang Harga (Rp)</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input
                                type="number"
                                name="harga_min"
                                min="0"
                                step="1000"
                                value="{{ $filters['harga_min'] ?? '' }}"
                                class="form-control form-control-sm"
                                placeholder="Min">
                        </div>
                        <div class="col-6">
                            <input
                                type="number"
                                name="harga_max"
                                min="0"
                                step="1000"
                                value="{{ $filters['harga_max'] ?? '' }}"
                                class="form-control form-control-sm"
                                placeholder="Max">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="sort" class="form-label small fw-semibold">Urutkan</label>
                    <select id="sort" name="sort" class="form-select form-select-sm">
                        <option value="terbaru" @selected(($filters['sort'] ?? 'terbaru') === 'terbaru')>Terbaru</option>
                        <option value="harga_asc" @selected(($filters['sort'] ?? '') === 'harga_asc')>Harga: Termurah</option>
                        <option value="harga_desc" @selected(($filters['sort'] ?? '') === 'harga_desc')>Harga: Termahal</option>
                        <option value="nama_asc" @selected(($filters['sort'] ?? '') === 'nama_asc')>Nama: A - Z</option>
                    </select>
                </div>

                <div class="d-grid gap-2 pt-1">
                    <button type="submit" class="btn btn-cho btn-sm fw-semibold">
                        <i class="bi bi-search me-1"></i> Terapkan Filter
                    </button>
                    <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary btn-sm">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- PRODUCT GRID -->
    <div class="col-lg-9">
        @if ($produks->isEmpty())
            <div class="filter-card p-5 text-center shadow-sm">
                <i class="bi bi-search display-4 text-muted mb-3 d-block"></i>
                <h3 class="h5 fw-bold">Produk Tidak Ditemukan</h3>
                <p class="text-muted mb-3">
                    Tidak ada produk yang sesuai dengan kriteria pencarian atau filter Anda.
                </p>
                <a href="{{ route('katalog.index') }}" class="btn btn-cho">
                    Lihat Semua Produk
                </a>
            </div>
        @else
            <div class="row g-4">
                @foreach ($produks as $produk)
                    <div class="col-sm-6 col-xl-4">
                        <div class="product-card h-100 d-flex flex-column">
                            <a href="{{ route('katalog.show', $produk) }}" class="product-img-wrap d-block text-decoration-none">
                                <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}">
                                <span class="badge badge-category position-absolute top-0 start-0 m-2">
                                    {{ $produk->kategori }}
                                </span>
                                @if ($produk->stok <= 0)
                                    <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                                        Stok Habis
                                    </span>
                                @elseif ($produk->stok <= 5)
                                    <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">
                                        Sisa {{ $produk->stok }}
                                    </span>
                                @endif
                            </a>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-shop me-1"></i>{{ $produk->penjual->nama_toko ?? 'CHO & CO Studio' }}
                                </div>

                                <h3 class="h6 fw-bold mb-2">
                                    <a href="{{ route('katalog.show', $produk) }}" class="text-decoration-none text-dark">
                                        {{ $produk->nama_produk }}
                                    </a>
                                </h3>

                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    @foreach (array_slice($produk->ukuran_options, 0, 4) as $uk)
                                        <span class="size-pill">{{ $uk }}</span>
                                    @endforeach
                                </div>

                                <div class="small text-muted mb-2">
                                    @php
                                        $avgRating = $produk->reviews_avg_rating ? number_format((float) $produk->reviews_avg_rating, 1) : null;
                                    @endphp
                                    @if ($avgRating)
                                        <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                                        <span class="fw-semibold text-dark">{{ $avgRating }}</span>
                                        <span>({{ $produk->reviews_count }} ulasan)</span>
                                    @else
                                        <span>Belum ada review</span>
                                    @endif
                                </div>

                                <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                                    <span class="fw-bold text-dark fs-6">{{ $produk->formatted_harga }}</span>
                                    <a href="{{ route('katalog.show', $produk) }}" class="btn btn-sm btn-outline-cho fw-semibold">
                                        Detail <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $produks->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
