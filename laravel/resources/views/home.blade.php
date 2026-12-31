@extends('layouts.app')

@section('title', 'CHO & CO - Fashion Store')

@push('styles')
<style>
    .circle-section {
        display: flex;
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
        color: #46677a;
        font-size: 11px;
        font-weight: 600;
        text-align: center;
    }

    .circle {
        display: block;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        background-color: #ffdb00;
        border-radius: 50%;
    }

    .banner-section {
        width: 90%;
        max-width: 1250px;
        height: 250px;
        margin: 0 auto 30px;
        overflow-y: auto;
        overflow-x: hidden;
        position: relative;
        background-color: #eee;
        overscroll-behavior: contain;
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
    top: 30%;
    right: 30%;
    width: 50%;
    text-align: center;
    z-index: 5;
    pointer-events: none;
    }

    .banner-text h1 {
        color: #ffdf35;
        font-size: clamp(38px, 4.5vw, 68px);
        font-weight: 900;
        font-style: italic;
        line-height: 1;
        text-shadow: 2px 3px 4px rgba(0, 0, 0, 0.2);
        margin-bottom: 15px;
    }

    .banner-text p {
        color: white;
        font-size: clamp(15px, 1.7vw, 22px);
        letter-spacing: 2px;
        text-align: center;
        margin-bottom: 15px;
        text-shadow: 1px 2px 3px rgba(0, 0, 0, 0.4);
    }

    .shop-now-btn {
        position: absolute;
        top: 80%;
        left: 40%;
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
    }

    .shop-now-btn:hover {
        background: #df8414;
        color: white;
        transform: scale(1.05);
    }

    .banner-section::-webkit-scrollbar {
        width: 7px;
    }

    .banner-section::-webkit-scrollbar-thumb {
        background: #c38a53;
        border-radius: 10px;
    }

    .banner-section::-webkit-scrollbar-track {
        background: #e8e1dc;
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
            gap: 5px;
            font-size: 10px;
        }

        .circle {
            width: 28px;
            height: 28px;
        }

        .banner-section {
            width: 96%;
            height: 220px;
        }

        .banner-text h1 {
            margin-bottom: 5px;
        }

        .banner-text p {
            margin-bottom: 8px;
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
        <p>Belum ada produk.</p>
    @endif
</section>
@else
@unless (request()->routeIs('katalog.index'))
<section class="circle-section">
    @foreach ($kategoris as $kategori)
        <div class="category-item">
            <a href="{{ route('katalog.semua', ['kategori' => $kategori['slug']]) }}" class="circle" aria-label="{{ $kategori['label'] }}"></a>
        </div>
    @endforeach
</section>
@endunless

<section class="banner-section">
    <div class="banner-content">
        <img src="{{ asset('images/cho-co-banner.webp') }}" alt="CHO & CO Fashion Banner">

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
    <section class="product-section">
        <h2>Produk Terlaris</h2>
        <div class="product-grid">
            @foreach ($produkTerlaris as $produk)
                <x-product-card :produk="$produk" badge="Terlaris" />
            @endforeach
        </div>
    </section>

    @unless (request()->routeIs('katalog.index'))
    <section class="product-section">
        <h2>Produk Terbaru</h2>
        <div class="product-grid">
            @foreach ($produkTerbaru as $produk)
                <x-product-card :produk="$produk" badge="Terbaru" />
            @endforeach
        </div>
    </section>
    @endunless
</div>
@endif
@endsection
