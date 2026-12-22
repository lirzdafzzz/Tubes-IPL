@props([
    'produk',
    'badge' => null,
])

@php
    $hargaFormat = format_rupiah($produk->harga);
    $gambarUrl = $produk->gambar ? asset('storage/' . $produk->gambar) : null;
    $namaToko = $produk->penjual->nama_toko ?? 'Toko Resmi';
@endphp

<div class="card h-100 border-0 shadow-sm product-card">
    <div class="position-relative bg-light rounded-top overflow-hidden" style="height: 210px;">
        @if ($gambarUrl)
            <img src="{{ $gambarUrl }}" class="w-100 h-100 object-fit-cover" alt="{{ $produk->nama_produk }}">
        @else
            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted" style="background: linear-gradient(135deg, #f3ede5 0%, #e5eef3 100%);">
                <i class="bi bi-bag-heart fs-1 mb-1 text-secondary"></i>
                <span class="small text-uppercase fw-semibold">{{ $produk->kategori }}</span>
            </div>
        @endif

        <span class="badge text-bg-dark position-absolute top-0 start-0 m-2 text-capitalize">
            {{ $produk->kategori }}
        </span>

        @if ($badge)
            <span class="badge text-bg-warning position-absolute top-0 end-0 m-2">
                {{ $badge }}
            </span>
        @endif
    </div>

    <div class="card-body d-flex flex-column">
        <div class="small text-muted mb-1">
            <i class="bi bi-shop me-1"></i>{{ $namaToko }}
        </div>
        <h6 class="card-title fw-semibold mb-1 text-truncate" title="{{ $produk->nama_produk }}">
            <a href="{{ route('produk.show', $produk->id_produk) }}" class="text-decoration-none text-reset">
                {{ $produk->nama_produk }}
            </a>
        </h6>
        <div class="small text-muted mb-2">
            Ukuran: {{ $produk->ukuran }} &middot; Stok: {{ $produk->stok }}
        </div>

        <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
            <span class="fw-bold text-primary">{{ $hargaFormat }}</span>
            <a href="{{ route('produk.show', $produk->id_produk) }}" class="btn btn-sm btn-outline-dark rounded-pill">
                Lihat
            </a>
        </div>
    </div>
</div>
