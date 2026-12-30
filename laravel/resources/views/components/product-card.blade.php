@props([
    'produk',
    'badge' => null,
])

@php
    $fallbackImage = asset('images/demo/placeholder-product.svg');
    $hargaFormat = format_rupiah($produk->harga);
    $gambarUrl = $produk->gambar_url ?? null;

    if (empty($gambarUrl)) {
        if (! empty($produk->gambar)) {
            $gambarUrl = \Illuminate\Support\Str::startsWith($produk->gambar, ['http://', 'https://', '/'])
                ? $produk->gambar
                : (\Illuminate\Support\Str::startsWith($produk->gambar, 'images/')
                    ? asset($produk->gambar)
                    : asset('storage/' . ltrim($produk->gambar, '/')));
        } else {
            $gambarUrl = $fallbackImage;
        }
    }

    $namaToko = $produk->penjual->nama_toko ?? 'Toko Resmi';
    $detailUrl = route('produk.show', $produk->id_produk);
@endphp

<div class="card h-100 border-0 shadow-sm product-card">
    <div class="position-relative bg-light rounded-top overflow-hidden" style="height: 210px;">
        <img
            src="{{ $gambarUrl }}"
            class="w-100 h-100 object-fit-cover"
            alt="{{ $produk->nama_produk }}"
            onerror="this.onerror=null;this.src='{{ $fallbackImage }}';"
        >

        <span class="badge text-bg-dark position-absolute top-0 start-0 m-2 text-capitalize">
            {{ $produk->kategori }}
        </span>

        @if ($badge || $produk->stok <= 0)
            <div class="position-absolute top-0 end-0 m-2 d-flex flex-column align-items-end gap-1">
                @if ($badge)
                    <span class="badge text-bg-warning">{{ $badge }}</span>
                @endif
                @if ($produk->stok <= 0)
                    <span class="badge bg-secondary">Habis</span>
                @endif
            </div>
        @endif
    </div>

    <div class="card-body d-flex flex-column">
        <div class="small text-muted mb-1">
            <i class="bi bi-shop me-1"></i>{{ $namaToko }}
        </div>
        <h6 class="card-title fw-semibold mb-1 text-truncate" title="{{ $produk->nama_produk }}">
            <a href="{{ $detailUrl }}" class="text-decoration-none text-reset">
                {{ $produk->nama_produk }}
            </a>
        </h6>
        <div class="small text-muted mb-2">
            Ukuran: {{ $produk->ukuran ?? '-' }} &middot; Stok: {{ $produk->stok }}
        </div>

        <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
            <span class="fw-bold text-primary">{{ $hargaFormat }}</span>
            <a href="{{ $detailUrl }}" class="btn btn-sm btn-outline-dark rounded-pill">
                Lihat
            </a>
        </div>
    </div>
</div>
