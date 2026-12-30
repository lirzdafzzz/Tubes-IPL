@extends('layouts.app')

@section('title', 'CHO & CO - Fashion Store')

@push('styles')
<style>
    .circle-section {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 20px;
        padding: 12px 0;
    }

    .category-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 7px;
        flex: 0 0 90px;
        text-decoration: none;
    }

    .category-link {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        color: #46677a;
        font-size: 11px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
    }

    .circle {
        display: block;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        background-color: var(--category-color);
        border-radius: 50%;
        transition: transform 0.2s ease;
    }

    .category-link:hover .circle,
    .category-link:focus-visible .circle {
        transform: scale(1.1);
    }

    .category-count {
        color: #6c757d;
        font-size: 10px;
    }

    .banner-section {
        width: 90%;
        max-width: 1250px;
        margin: 0 auto 30px;
        overflow: hidden;
        position: relative;
        background-color: #eee;
    }

    .banner-content {
        width: 100%;
        position: relative;
    }

    .banner-content img {
        display: block;
        width: 100%;
        height: auto;
    }

    .banner-text {
        position: absolute;
        top: 8%;
        right: 5%;
        width: 38%;
        text-align: center;
        z-index: 5;
        pointer-events: none;
    }

    .banner-text h1 {
        color: #ffdf35;
        font-size: clamp(22px, 4.5vw, 68px);
        font-weight: 900;
        font-style: italic;
        line-height: 1;
        text-shadow: 2px 3px 4px rgba(0, 0, 0, 0.2);
        margin-bottom: 12px;
    }

    .banner-text p {
        color: white;
        font-size: clamp(10px, 1.7vw, 22px);
        letter-spacing: 2px;
        text-align: center;
        margin-bottom: 0;
        text-shadow: 1px 2px 3px rgba(0, 0, 0, 0.4);
    }

    .shop-now-btn {
        position: absolute;
        right: 4%;
        bottom: 7%;
        z-index: 6;
        border: 0;
        background: white;
        color: #292929;
        padding: 5px 12px;
        border-radius: 20px;
        font-family: inherit;
        font-size: 10px;
        font-weight: bold;
        transition: 0.3s;
        white-space: nowrap;
        cursor: pointer;
        text-decoration: none;
    }

    .shop-now-btn:hover {
        background: #df8414;
        color: white;
        transform: scale(1.05);
    }

    .product-sections {
        display: grid;
        gap: 24px;
        margin-top: 40px;
    }

    .product-section h2 {
        margin-bottom: 16px;
        color: #75a747;
        font-size: 21px;
        font-weight: 700;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .product-empty-state {
        grid-column: 1 / -1;
        padding: 1.75rem 1rem;
        border: 1px dashed var(--cho-border, #d9c6c8);
        border-radius: 0.75rem;
        background: #fff;
        text-align: center;
    }

    @media (max-width: 900px) {
        .product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .circle-section {
            gap: 8px;
        }

        .category-item {
            flex-basis: 72px;
        }

        .category-link {
            font-size: 10px;
        }

        .circle {
            width: 28px;
            height: 28px;
        }

        .banner-section {
            width: 96%;
        }

        .banner-text {
            top: 5%;
            right: 4%;
            width: 45%;
        }

        .banner-text h1 {
            margin-bottom: 5px;
        }

        .banner-text p {
            letter-spacing: 1px;
        }

        .shop-now-btn {
            padding: 5px 10px;
            font-size: 9px;
        }

        .product-grid {
            gap: 12px;
        }
    }
</style>
@endpush

@section('content')
@if ($isFiltering)
<section class="search-results" id="search-results">
    <h1>Hasil untuk: {{ $search !== '' ? $search : ucfirst($kategoriAktif) }}</h1>

    @if ($hasilPencarian && $hasilPencarian->isNotEmpty())
        <div class="product-grid">
            @foreach ($hasilPencarian as $produk)
                <x-product-card :produk="$produk" />
            @endforeach
        </div>
        {{ $hasilPencarian->links() }}
    @else
        <div class="product-empty-state" role="status">
            <p class="fw-semibold mb-1">Belum ada produk.</p>
            <p class="text-muted mb-0">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
        </div>
    @endif
</section>
@else
@unless (request()->routeIs('katalog.index'))
<nav class="circle-section" aria-label="Kategori produk">
    @foreach ($kategoris as $kategori)
        <div class="category-item">
            <a href="{{ route('katalog.semua', ['kategori' => $kategori['slug']]) }}"
                class="category-link"
                aria-label="Kategori {{ $kategori['label'] }}">
                <span class="circle" style="--category-color: {{ $kategori['color'] }}" aria-hidden="true"></span>
                <span>{{ $kategori['label'] }}</span>
                <span class="category-count">{{ $kategori['total'] }} produk</span>
            </a>
        </div>
    @endforeach
</nav>
@endunless

<section class="banner-section">
    <div class="banner-content">
        <img src="{{ asset('images/cho-co-banner.webp') }}" alt="Banner koleksi fesyen">

        <div class="banner-text">
            <h1>NEW<br>&amp; NOW</h1>
            <p>
                UPGRADE YOUR<br>
                SUMMER WARDROBE
            </p>
        </div>

        <a href="{{ route('katalog.semua') }}" class="shop-now-btn">
            SHOP NOW &gt;
        </a>
    </div>
</section>

<div class="product-sections">
    <section class="product-section" id="produk-terlaris">
        <h2>Produk Terlaris</h2>
        <div class="product-grid">
            @forelse ($produkTerlaris as $produk)
                <x-product-card :produk="$produk" badge="Terlaris" />
            @empty
                <div class="product-empty-state" role="status">
                    <p class="fw-semibold mb-1">Produk terlaris belum tersedia.</p>
                    <p class="text-muted mb-0">Daftar ini menunggu data transaksi berhasil.</p>
                </div>
            @endforelse
        </div>
    </section>

    @unless (request()->routeIs('katalog.index'))
    <section class="product-section" id="produk-terbaru">
        <h2>Produk Terbaru</h2>
        <div class="product-grid">
            @forelse ($produkTerbaru as $produk)
                <x-product-card :produk="$produk" badge="Terbaru" />
            @empty
                <div class="product-empty-state" role="status">
                    <p class="fw-semibold mb-1">Produk terbaru belum tersedia.</p>
                    <p class="text-muted mb-0">Produk yang sudah disetujui Admin akan ditampilkan di sini.</p>
                </div>
            @endforelse
        </div>
    </section>
    @endunless
</div>
@endif
@endsection
