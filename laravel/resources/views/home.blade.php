@extends('layouts.app')

@section('title', 'CHO & CO - Fashion Store')

@push('styles')
<style>
    body {
        background: #f8f5f4;
    }

    .top-line {
        height: 8px;
        background: #b76e79;
    }

    .category-menu {
        display: flex;
        justify-content: center;
        gap: clamp(0.75rem, 2.4vw, 1.875rem);
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #eee;
        flex-wrap: wrap;
    }

    .category-menu a {
        color: #b76e79;
        text-decoration: none;
        font-size: 0.95rem;
        font-weight: 600;
    }

    .category-menu a:hover {
        color: #94505a;
    }

    .category-circles {
        display: flex;
        justify-content: center;
        gap: clamp(1rem, 3vw, 4rem);
        padding: 1.25rem 0 1.75rem;
        flex-wrap: wrap;
    }

    .circle {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: #f8e9eb;
        border: 1px solid #e8dadd;
    }

    .banner {
        max-width: 1120px;
        height: clamp(280px, 34vw, 390px);
        margin: 0 auto 2.5rem;
        position: relative;
        overflow: hidden;
        border-radius: 0.75rem;
        background: #f8f5f4;
    }

    .banner img {
        position: absolute;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center 45%;
        z-index: 0;
    }

    .banner::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(34, 34, 34, 0.58), rgba(34, 34, 34, 0.2));
        z-index: 1;
    }

    .banner-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: #fff;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.55);
        width: 90%;
        z-index: 2;
    }

    .banner-content h1 {
        font-size: clamp(2.5rem, 5vw, 4.0625rem);
        line-height: 0.95;
        font-weight: 900;
        font-style: italic;
        margin-bottom: 0.75rem;
    }

    .banner-content p {
        color: #fff;
        font-size: clamp(0.8rem, 1.5vw, 1.125rem);
        letter-spacing: 0.12em;
        margin-bottom: 1.25rem;
    }

    .shop-button {
        display: inline-block;
        background: #b76e79;
        color: #fff;
        border: none;
        border-radius: 30px;
        padding: 0.7rem 1.6rem;
        font-weight: bold;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    .shop-button:hover,
    .shop-button:focus-visible {
        background: #94505a;
    }

    .product-section {
        max-width: 1120px;
        margin: 0 auto 2.5rem;
        padding: 0 12px;
    }

    .product-section-title {
        color: #3d3737;
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .product-empty-state {
        padding: 1.75rem 1rem;
        border: 1px dashed #d9c6c8;
        border-radius: 0.75rem;
        background: #fff;
        text-align: center;
    }

    @media (max-width: 768px) {
        main {
            min-height: 0;
        }

        .category-menu {
            gap: 0.65rem 1rem;
            padding: 0.9rem 1rem;
        }

        .category-menu a {
            font-size: 0.8rem;
        }

        .category-circles {
            gap: 0.9rem;
            padding: 1rem 0 1.5rem;
        }

        .circle {
            width: 46px;
            height: 46px;
        }

        .banner {
            height: clamp(240px, 55vw, 300px);
            margin: 0 12px 1rem;
            border-radius: 0.6rem;
        }

        .banner-content h1 {
            font-size: clamp(2rem, 7vw, 2.375rem);
        }

        .banner-content p {
            font-size: 0.8rem;
            letter-spacing: 0.08em;
        }

        .shop-button {
            padding: 0.65rem 1.25rem;
            font-size: 0.85rem;
        }
    }
</style>
@endpush

@section('content')

<div class="top-line"></div>

<nav class="category-menu">
    <a href="{{ url('/?kategori=Wanita') }}">WANITA</a>
    <a href="{{ url('/?kategori=Pria') }}">PRIA</a>
    <a href="{{ url('/?kategori=Sports') }}">SPORTS</a>
    <a href="{{ url('/?kategori=Anak') }}">ANAK</a>
    <a href="{{ url('/?kategori=Luxury') }}">LUXURY</a>
    <a href="{{ url('/?kategori=Beauty') }}">BEAUTY</a>
</nav>

<section class="category-circles">
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
</section>

<section class="banner">

    <img
        src="https://cdn.shopify.com/s/files/1/1370/5159/files/AUS-Desktop-Homepage_01_1500x.progressive.jpg?v=1629700238"
        alt="Summer Fashion Collection"
    >

    <div class="banner-content">
        <h1>NEW<br>& NOW</h1>

        <p>
            UPGRADE YOUR<br>
            SUMMER WARDROBE
        </p>

        <a class="shop-button" href="#produk-terbaru">
            SHOP NOW &gt;
        </a>
    </div>

</section>

<section class="product-section" id="produk-terbaru">
    <h2 class="product-section-title">Produk Terbaru</h2>

    <div class="row g-3 g-md-4">
        @forelse ($produkTerbaru as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <x-product-card :product="$product" />
            </div>
        @empty
            <div class="col-12">
                <div class="product-empty-state" role="status">
                    <p class="fw-semibold mb-1">Produk terbaru belum tersedia.</p>
                    <p class="text-muted mb-0">Produk yang sudah disetujui Admin akan ditampilkan di sini.</p>
                </div>
            </div>
        @endforelse
    </div>
</section>

<section class="product-section" id="produk-terlaris">
    <h2 class="product-section-title">Produk Terlaris</h2>

    <div class="row g-3 g-md-4">
        @forelse ($produkTerlaris as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <x-product-card :product="$product" />
            </div>
        @empty
            <div class="col-12">
                <div class="product-empty-state" role="status">
                    <p class="fw-semibold mb-1">Produk terlaris belum tersedia.</p>
                    <p class="text-muted mb-0">Daftar ini menunggu data transaksi berhasil.</p>
                </div>
            </div>
        @endforelse
    </div>
</section>

@endsection
