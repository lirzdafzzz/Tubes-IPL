@extends('layouts.app')

@section('title', 'Ulasan Produk Toko - CHO & CO')

@section('content')
<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Ulasan Produk Toko</h1>
            <p class="text-secondary mb-0">Lihat ulasan pembeli dan balas ulasan produk milik toko Anda.</p>
        </div>
        <span class="badge rounded-pill text-bg-light border text-dark">
            {{ $reviews->total() }} ulasan
        </span>
    </div>

    @include('components.alert')

    <div class="d-flex flex-column gap-3">
        @forelse ($reviews as $review)
            <article class="card border-0 shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                        <div>
                            <h2 class="h5 fw-semibold mb-1">{{ $review->produk->nama_produk }}</h2>
                            <div class="small text-secondary">
                                Pembeli: {{ optional(optional($review->pembeli)->user)->name ?? $review->nama_pengulas }}
                                <span class="mx-1">·</span>
                                {{ format_tanggal($review->tanggal_review) }}
                            </div>
                        </div>
                        <span class="badge {{ $review->status === 'tampil' ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ ucfirst($review->status) }}
                        </span>
                    </div>

                    <div class="text-warning mb-2" aria-label="Rating {{ $review->rating }} dari 5">
                        @for ($bintang = 1; $bintang <= 5; $bintang++)
                            <i class="bi {{ $bintang <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                        <span class="text-dark small fw-semibold ms-1">{{ $review->rating }}/5</span>
                    </div>

                    @if ($review->komentar)
                        <p class="mb-3" style="white-space: pre-line;">{{ $review->komentar }}</p>
                    @endif

                    @if ($review->balasan)
                        <div class="rounded bg-light p-3 mb-3">
                            <div class="small fw-semibold mb-1">Balasan Anda</div>
                            <p class="small mb-1" style="white-space: pre-line;">{{ $review->balasan }}</p>
                            @if ($review->balasan_at)
                                <time class="small text-secondary" datetime="{{ $review->balasan_at->toDateString() }}">
                                    {{ format_tanggal($review->balasan_at) }}
                                </time>
                            @endif
                        </div>
                    @endif

                    <form method="POST" action="{{ route('penjual.reviews.balas', $review->id) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="review_id" value="{{ $review->id }}">
                        <label for="balasan-{{ $review->id }}" class="form-label fw-semibold">
                            {{ $review->balasan ? 'Ubah Balasan' : 'Balas Ulasan' }}
                        </label>
                        <textarea
                            id="balasan-{{ $review->id }}"
                            name="balasan"
                            class="form-control @if ($errors->has('balasan') && (int) old('review_id') === (int) $review->id) is-invalid @endif"
                            rows="3"
                            maxlength="500"
                            placeholder="Tulis balasan untuk pembeli..."
                        >{{ (int) old('review_id') === (int) $review->id ? old('balasan') : $review->balasan }}</textarea>
                        @if ($errors->has('balasan') && (int) old('review_id') === (int) $review->id)
                            <div class="invalid-feedback">{{ $errors->first('balasan') }}</div>
                        @endif
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-secondary">Maksimal 500 karakter</small>
                            <button type="submit" class="btn btn-success btn-sm">
                                {{ $review->balasan ? 'Simpan Balasan' : 'Kirim Balasan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </article>
        @empty
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5 text-center text-secondary">
                    <i class="bi bi-chat-square-text fs-1 d-block mb-2"></i>
                    Belum ada ulasan untuk produk toko Anda.
                </div>
            </div>
        @endforelse
    </div>

    @if ($reviews->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $reviews->links('pagination::bootstrap-5') }}
        </div>
    @endif
</main>
@endsection
