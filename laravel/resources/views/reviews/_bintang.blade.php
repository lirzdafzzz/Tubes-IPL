@php
    $nilaiRating = (float) $rating;
    $bintangPenuh = (int) floor($nilaiRating);
    $bintangSetengah = $nilaiRating - $bintangPenuh >= 0.5;
@endphp

<span class="review-stars" role="img" aria-label="Rating {{ number_format($nilaiRating, 1, ',', '.') }} dari 5">
    @for ($bintang = 1; $bintang <= 5; $bintang++)
        @php
            $ikonBintang = $bintang <= $bintangPenuh
                ? 'bi-star-fill'
                : ($bintangSetengah && $bintang === $bintangPenuh + 1 ? 'bi-star-half' : 'bi-star');
        @endphp
        <i class="bi {{ $ikonBintang }}"></i>
    @endfor
</span>

@once
@push('styles')
<style>
    .review-stars {
        color: #e9ab26;
        letter-spacing: .03em;
    }
</style>
@endpush
@endonce
