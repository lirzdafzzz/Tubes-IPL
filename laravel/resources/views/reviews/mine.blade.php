@extends('layouts.app')

@section('title', 'Ulasan Saya - CHO & CO')

@push('styles')
<style>
    .my-reviews-page {
        max-width: 1010px;
        color: #202630;
        font-size: .9rem;
    }

    .my-review-order {
        border: 1px solid #dfe3e7;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(27, 38, 49, .04);
        overflow: hidden;
    }

    .my-review-order-header {
        border-bottom: 1px solid #e6e9ec;
        background: #fbfcfc;
        padding: .8rem 1rem;
    }

    .my-review-product {
        display: grid;
        grid-template-columns: 90px minmax(0, 1fr) auto;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
    }

    .my-review-product-image {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 8px;
        background: #e4f4f1;
    }

    .my-review-status {
        color: #718d54;
        font-size: .82rem;
        font-weight: 600;
    }

    .my-review-actions {
        border-top: 1px solid #edf0f2;
        padding: .7rem 1rem;
    }

    @media (max-width: 575.98px) {
        .my-review-product {
            grid-template-columns: 64px minmax(0, 1fr);
            gap: .75rem;
            padding: .8rem;
        }

        .my-review-product-image {
            width: 64px;
            height: 64px;
        }

        .my-review-total {
            grid-column: 2;
            text-align: left !important;
        }

        .my-review-actions {
            padding: .7rem .8rem;
        }
    }
</style>
@endpush

@section('content')
<main class="container my-reviews-page py-4">
    <nav aria-label="breadcrumb" class="small text-muted mb-3">
        <a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a>
        <span class="mx-1">/</span>
        <span>Akun Saya</span>
        <span class="mx-1">/</span>
        <span>Ulasan Saya</span>
    </nav>

    <h1 class="h3 fw-bold mb-4">Ulasan Saya</h1>
    @include('components.alert')

    <div class="d-flex flex-column gap-3">
        @forelse ($produkPerPesanan as $produkPesanan)
            @php
                $pesanan = $produkPesanan->first()['pesanan'];
            @endphp
            <article class="my-review-order">
                <header class="my-review-order-header d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <div class="fw-semibold">No. Pesanan: INV/{{ $pesanan->id }}</div>
                        <time class="small text-secondary" datetime="{{ $pesanan->tanggal_pesan->toDateString() }}">
                            {{ format_tanggal($pesanan->tanggal_pesan) }},
                            {{ $pesanan->tanggal_pesan->format('H:i') }} WIB
                        </time>
                    </div>
                    <span class="badge rounded-pill text-bg-success-subtle border border-success-subtle">
                        <i class="bi bi-check-lg me-1"></i>Selesai
                    </span>
                </header>

                @foreach ($produkPesanan as $item)
                    @php
                        $detail = $item['detail'];
                        $produk = $item['produk'];
                        $review = $item['ulasan'];
                    @endphp
                    <div class="my-review-product">
                        @if ($item['gambarUrl'])
                            <img src="{{ $item['gambarUrl'] }}" alt="{{ $produk->nama_produk }}" class="my-review-product-image">
                        @else
                            <div class="my-review-product-image d-flex align-items-center justify-content-center text-secondary" role="img" aria-label="Gambar produk belum tersedia">
                                <i class="bi bi-image fs-3"></i>
                            </div>
                        @endif
                        <div>
                            <h2 class="h6 fw-semibold mb-1">{{ $produk->nama_produk }}</h2>
                            <div class="small text-secondary mb-1">
                                <i class="bi bi-shop me-1"></i>Toko: {{ optional($produk->penjual)->nama_toko ?? 'Toko CHO & CO' }}
                            </div>
                            <div class="small text-secondary">
                                {{ $detail->jumlah }} Barang
                                <span class="mx-1">×</span>
                                {{ format_rupiah($detail->harga_satuan) }}
                            </div>
                        </div>
                        <div class="my-review-total text-end">
                            <div class="small text-secondary">Total Belanja</div>
                            <div class="fw-bold text-success">{{ format_rupiah($pesanan->total_harga) }}</div>
                        </div>
                    </div>

                    <div class="my-review-actions d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span class="small text-secondary">
                            Pesanan telah diterima. Terima kasih telah berbelanja di CHO&CO.
                        </span>
                        <div class="d-flex flex-wrap gap-2">
                            @if ($review)
                                <span class="my-review-status align-self-center">Ulasan Telah Diberikan</span>
                                <a href="{{ route('produk.ulasan', $produk->id_produk) }}" class="btn btn-outline-secondary btn-sm">
                                    Ubah
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-outline-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#hapusUlasanSayaModal"
                                    data-confirm-action="{{ route('ulasan-saya.destroy', $review->id) }}"
                                    data-confirm-title="Hapus ulasan?"
                                    data-confirm-message="Ulasan untuk {{ $produk->nama_produk }} akan dihapus dan tidak dapat dikembalikan."
                                    data-confirm-btn="Ya, Hapus"
                                >
                                    Hapus
                                </button>
                            @else
                                <button
                                    type="button"
                                    class="btn btn-warning btn-sm text-white"
                                    data-bs-toggle="modal"
                                    data-bs-target="#beriUlasan{{ $produk->id_produk }}"
                                >
                                    <i class="bi bi-star me-1"></i>Beri Ulasan
                                </button>
                            @endif
                        </div>
                    </div>

                    @if (!$review)
                        @include('reviews._modal', [
                            'produk' => $produk,
                            'gambarUrl' => $item['gambarUrl'],
                        ])
                    @endif
                @endforeach
            </article>
        @empty
            <div class="my-review-order p-5 text-center text-secondary">
                <i class="bi bi-chat-square-text fs-1 d-block mb-2"></i>
                Belum ada produk dari pesanan selesai yang dapat diulas.
            </div>
        @endforelse
    </div>
</main>

<x-confirm-modal
    id="hapusUlasanSayaModal"
    title="Hapus ulasan?"
    message="Ulasan yang dihapus tidak dapat dikembalikan."
    confirm-text="Ya, Hapus"
/>
@endsection
