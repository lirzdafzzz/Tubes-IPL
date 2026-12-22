@php($ringkasanUlasan = \App\Models\Review::ringkasanUntukProduk($produk))

<a href="{{ route('produk.ulasan', $produk->id_produk) }}" class="review-summary-link">
    <span class="fw-semibold">{{ number_format($ringkasanUlasan['rata_rata'], 1, ',', '.') }}</span>
    @include('reviews._bintang', ['rating' => $ringkasanUlasan['rata_rata']])
    <span class="text-decoration-underline">({{ $ringkasanUlasan['jumlah'] }} Ulasan)</span>
</a>

@once
@push('styles')
<style>
    .review-summary-link {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        color: inherit;
        font-size: .9rem;
        text-decoration: none;
    }
</style>
@endpush
@endonce
