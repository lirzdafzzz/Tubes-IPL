@php
    $fallbackImage = 'https://placehold.co/400x500?text=CHO+%26+CO';
@endphp

<div class="card h-100 border-0 shadow-sm product-card">
    <div class="position-relative">
        <img
            src="{{ $product->gambar ? asset('storage/' . $product->gambar) : $fallbackImage }}"
            class="card-img-top"
            alt="{{ $product->nama_produk }}"
            style="height: 260px; object-fit: cover;"
            @if ($product->gambar)
                onerror="this.onerror=null;this.src='{{ $fallbackImage }}';"
            @endif
        >
        @if ($product->stok <= 0)
            <span class="badge bg-secondary position-absolute top-0 end-0 m-2">Habis</span>
        @endif
    </div>

    <div class="card-body">
        <p class="text-muted small mb-1">
            {{ $product->kategori ?? 'Fashion' }}
        </p>

        <h6 class="card-title mb-2">
            {{ $product->nama_produk }}
        </h6>

        <p class="fw-bold mb-0">
            {{ \App\Support\FormatHelper::rupiah($product->harga) }}
        </p>
    </div>
</div>