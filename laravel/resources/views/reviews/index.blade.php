@extends('layouts.app')

@section('title', 'Ulasan & Rating Pembeli - ' . $produk->nama_produk)

@push('styles')
<style>
    .review-page {
        max-width: 1000px;
        color: #202630;
        font-size: .88rem;
    }

    .review-product {
        border-bottom: 1px solid #e8ebee;
        padding-bottom: .8rem;
    }

    .review-product-image {
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        object-fit: cover;
        border-radius: 9px;
        background: #e4f4f1;
    }

    .review-panel {
        border: 1px solid #e1e5e9;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(27, 38, 49, .04);
    }

    .review-rating-number {
        font-size: 2.4rem;
        line-height: 1;
        font-weight: 700;
        letter-spacing: -.06em;
    }

    .review-distribution {
        display: grid;
        grid-template-columns: 19px minmax(0, 1fr) 32px 48px;
        align-items: center;
        gap: 7px;
        margin-top: .33rem;
        font-size: .75rem;
    }

    .review-progress {
        height: 7px;
        border-radius: 99px;
        background: #e8ebef;
    }

    .review-progress .progress-bar {
        border-radius: inherit;
        background: #80aa50;
    }

    .review-recommendation {
        border: 1px solid #e3e7e8;
        border-radius: 8px;
        background: #fbfcfc;
        padding: .5rem;
        text-align: center;
        font-size: .76rem;
    }

    .review-filter-list {
        display: flex;
        gap: .4rem;
        overflow-x: auto;
        padding-bottom: .15rem;
    }

    .review-filter {
        white-space: nowrap;
        border: 1px solid #dfe3e7;
        border-radius: 999px;
        background: #fff;
        color: #27313d;
        padding: .3rem .7rem;
        font-size: .75rem;
        text-decoration: none;
    }

    .review-filter.active {
        border-color: #80a94f;
        background: #80a94f;
        color: #fff;
    }

    .review-card {
        border: 1px solid #e0e4e8;
        border-radius: 9px;
        background: #fff;
        padding: .85rem;
    }

    .review-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #eef0f3;
        color: #526170;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: .75rem;
        font-weight: 600;
    }

    .review-comment {
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .review-helpful {
        border: 1px solid #dce1e5;
        border-radius: 999px;
        background: #fff;
        color: #29323b;
        padding: .2rem .55rem;
        font-size: .72rem;
    }

    .review-star-choice {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: .12rem;
    }

    .review-star-choice input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .review-star-choice label {
        color: #cbd0d5;
        cursor: pointer;
        font-size: 1.65rem;
        line-height: 1;
    }

    .review-star-choice input:checked ~ label,
    .review-star-choice label:hover,
    .review-star-choice label:hover ~ label {
        color: #e9ab26;
    }

    @media (max-width: 767.98px) {
        .review-page {
            padding-left: 1rem;
            padding-right: 1rem;
        }
    }
</style>
@endpush

@section('content')
<main class="container review-page py-4">
    <nav aria-label="breadcrumb" class="small text-muted mb-3">
        <a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a>
        <span class="mx-1">/</span>
        <a href="{{ route('katalog.index') }}" class="text-decoration-none text-muted">{{ $produk->kategori }}</a>
        <span class="mx-1">/</span>
        <a href="{{ route('produk.show', $produk->id_produk) }}" class="text-decoration-none text-muted">{{ $produk->nama_produk }}</a>
        <span class="mx-1">/</span>
        <span>Ulasan</span>
    </nav>

    <header class="review-product d-flex align-items-center gap-3 mb-3">
        @if ($gambarUrl)
            <img src="{{ $gambarUrl }}" alt="{{ $produk->nama_produk }}" class="review-product-image">
        @else
            <div class="review-product-image d-flex align-items-center justify-content-center text-secondary" role="img" aria-label="Gambar produk belum tersedia">
                <i class="bi bi-image fs-4"></i>
            </div>
        @endif
        <div>
            <h1 class="h6 fw-bold mb-1">{{ $produk->nama_produk }}</h1>
            <div class="small text-secondary">
                Toko: {{ optional($produk->penjual)->nama_toko ?? 'Toko CHO & CO' }}
            </div>
            <a href="#daftar-ulasan" class="small text-decoration-none text-dark">
                <span class="fw-semibold">{{ number_format($ringkasan['rata_rata'], 1, ',', '.') }}</span>
                @include('reviews._bintang', ['rating' => $ringkasan['rata_rata']])
                <span class="text-secondary">({{ $ringkasan['jumlah'] }} Ulasan)</span>
            </a>
        </div>
    </header>

    @include('components.alert')

    <div class="row g-3">
        <aside class="col-lg-4">
            <section class="review-panel p-3 mb-3" aria-labelledby="ringkasan-ulasan">
                <div class="text-center mb-3">
                    <h2 id="ringkasan-ulasan" class="visually-hidden">Ringkasan ulasan</h2>
                    <div class="d-flex justify-content-center align-items-baseline gap-1">
                        <span class="review-rating-number">{{ number_format($ringkasan['rata_rata'], 1, ',', '.') }}</span>
                        <span class="text-secondary">/ 5,0</span>
                    </div>
                    <div class="fs-5">
                        @include('reviews._bintang', ['rating' => $ringkasan['rata_rata']])
                    </div>
                    <div class="small text-secondary">Berdasarkan {{ $ringkasan['jumlah'] }} ulasan</div>
                </div>

                @foreach (range(5, 1) as $rating)
                    @php
                        $jumlahRating = $ringkasan['per_rating'][$rating];
                        $persentaseRating = $ringkasan['jumlah'] > 0
                            ? (int) round($jumlahRating * 100 / $ringkasan['jumlah'])
                            : 0;
                    @endphp
                    <div class="review-distribution">
                        <span>{{ $rating }} <i class="bi bi-star-fill text-warning"></i></span>
                        <div class="progress review-progress" role="progressbar" aria-label="Ulasan {{ $rating }} bintang" aria-valuenow="{{ $persentaseRating }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: {{ $persentaseRating }}%"></div>
                        </div>
                        <span class="text-end">{{ $persentaseRating }}%</span>
                        <span class="text-secondary text-end">{{ $jumlahRating }} ulasan</span>
                    </div>
                @endforeach

                <div class="review-recommendation mt-3">
                    <strong class="text-success">{{ $ringkasan['rekomendasi'] }}%</strong>
                    pembeli merekomendasikan produk ini
                </div>
            </section>

            <section class="review-panel p-3" aria-labelledby="form-ulasan">
                <h2 id="form-ulasan" class="h6 fw-semibold mb-2">
                    {{ $ulasanSaya ? 'Ubah Ulasan Anda' : 'Tulis Ulasan Anda' }}
                </h2>

                @if ($bolehMengulas)
                    <form
                        action="{{ $ulasanSaya
                            ? route('produk.ulasan.update', [$produk->id_produk, $ulasanSaya->id])
                            : route('produk.ulasan.store', $produk->id_produk) }}"
                        method="POST"
                    >
                        @csrf
                        @if ($ulasanSaya)
                            @method('PUT')
                        @endif

                        <label class="form-label small mb-1">Berikan Rating:</label>
                        <div class="review-star-choice mb-1" role="radiogroup" aria-label="Pilih rating produk">
                            @foreach (range(5, 1) as $rating)
                                <input
                                    type="radio"
                                    name="rating"
                                    id="rating-{{ $rating }}"
                                    value="{{ $rating }}"
                                    @checked((string) old('rating', $ulasanSaya->rating ?? 5) === (string) $rating)
                                    required
                                >
                                <label for="rating-{{ $rating }}" title="{{ $rating }} dari 5 bintang" aria-label="{{ $rating }} bintang">★</label>
                            @endforeach
                        </div>
                        @error('rating')
                            <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror

                        <label for="komentar" class="visually-hidden">Ulasan Anda</label>
                        <textarea
                            class="form-control form-control-sm mb-1"
                            id="komentar"
                            name="komentar"
                            rows="4"
                            maxlength="1000"
                            placeholder="Bagikan pengalaman Anda menggunakan produk ini..."
                        >{{ old('komentar', $ulasanSaya->komentar ?? '') }}</textarea>
                        @error('komentar')
                            <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror
                        <div class="text-end text-secondary small mb-2">Maksimal 1000 karakter</div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-sm">
                                {{ $ulasanSaya ? 'Simpan Perubahan' : 'Kirim Ulasan' }}
                            </button>
                            @if ($ulasanSaya)
                                <button
                                    type="button"
                                    class="btn btn-outline-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#hapusUlasanModal"
                                    data-confirm-action="{{ route('produk.ulasan.destroy', [$produk->id_produk, $ulasanSaya->id]) }}"
                                    data-confirm-title="Hapus ulasan?"
                                    data-confirm-message="Ulasan yang dihapus tidak dapat dikembalikan."
                                    data-confirm-btn="Ya, Hapus"
                                >
                                    Hapus Ulasan
                                </button>
                            @endif
                        </div>
                    </form>
                @elseif (!auth()->check())
                    <p class="small text-secondary mb-0">
                        Login sebagai pembeli yang telah menyelesaikan pesanan produk ini untuk menulis ulasan.
                        <a href="{{ route('login') }}">Login</a>
                    </p>
                @elseif (auth()->user()->isPembeli())
                    <p class="small text-secondary mb-0">
                        Ulasan dapat diberikan setelah pesanan produk ini berstatus selesai.
                    </p>
                @else
                    <p class="small text-secondary mb-0">
                        Fitur ulasan hanya tersedia untuk pembeli.
                    </p>
                @endif
            </section>
        </aside>

        <section class="col-lg-8" id="daftar-ulasan" aria-labelledby="judul-daftar-ulasan">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                <h2 id="judul-daftar-ulasan" class="h6 fw-semibold mb-0">
                    {{ $ringkasan['jumlah'] }} Ulasan Pelanggan
                </h2>
                <form method="GET" action="{{ route('produk.ulasan', $produk->id_produk) }}" class="d-flex align-items-center gap-2">
                    @if ($bintangAktif)
                        <input type="hidden" name="bintang" value="{{ $bintangAktif }}">
                    @endif
                    <label for="urutan" class="visually-hidden">Urutkan ulasan</label>
                    <i class="bi bi-filter text-secondary"></i>
                    <select id="urutan" name="urutan" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Urutkan ulasan">
                        <option value="terbaru" @selected($urutan === 'terbaru')>Terbaru</option>
                        <option value="terlama" @selected($urutan === 'terlama')>Terlama</option>
                    </select>
                </form>
            </div>

            <nav class="review-filter-list mb-2" aria-label="Filter rating">
                <a
                    href="{{ route('produk.ulasan', ['id' => $produk->id_produk, 'urutan' => $urutan]) }}"
                    class="review-filter {{ !$bintangAktif ? 'active' : '' }}"
                >
                    Semua ({{ $ringkasan['jumlah'] }})
                </a>
                @foreach (range(5, 1) as $rating)
                    <a
                        href="{{ route('produk.ulasan', ['id' => $produk->id_produk, 'bintang' => $rating, 'urutan' => $urutan]) }}"
                        class="review-filter {{ (int) $bintangAktif === $rating ? 'active' : '' }}"
                    >
                        {{ $rating }} Bintang ({{ $ringkasan['per_rating'][$rating] }})
                    </a>
                @endforeach
            </nav>

            <div class="d-flex flex-column gap-2">
                @forelse ($ulasan as $itemUlasan)
                    <article class="review-card">
                        <header class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="review-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($itemUlasan->nama_pengulas, 0, 1)) }}</span>
                                <div>
                                    <div class="fw-semibold">{{ $itemUlasan->nama_pengulas }}</div>
                                    <div class="text-success small"><i class="bi bi-patch-check-fill"></i> Pembeli Terverifikasi</div>
                                </div>
                            </div>
                            <time class="text-secondary small text-nowrap" datetime="{{ $itemUlasan->tanggal_review->toDateString() }}">
                                {{ format_tanggal($itemUlasan->tanggal_review) }}
                            </time>
                        </header>
                        <div class="d-flex align-items-center gap-1 mb-1" aria-label="Rating {{ $itemUlasan->rating }} dari 5">
                            @include('reviews._bintang', ['rating' => $itemUlasan->rating])
                            <span class="small fw-semibold">{{ number_format($itemUlasan->rating, 1, ',', '.') }}</span>
                        </div>
                        @if ($itemUlasan->komentar)
                            <p class="review-comment mb-2">{{ $itemUlasan->komentar }}</p>
                        @endif
                        <button type="button" class="review-helpful">
                            <i class="bi bi-hand-thumbs-up"></i> Membantu?
                        </button>

                        @if ($itemUlasan->balasan)
                            <div class="border-start border-3 ps-3 mt-3">
                                <div class="fw-semibold small">
                                    Balasan Penjual{{ optional($produk->penjual)->nama_toko ? ' · ' . $produk->penjual->nama_toko : '' }}
                                </div>
                                @if ($itemUlasan->balasan_at)
                                    <time class="text-secondary small" datetime="{{ $itemUlasan->balasan_at->toDateString() }}">
                                        {{ format_tanggal($itemUlasan->balasan_at) }}
                                    </time>
                                @endif
                                <p class="review-comment small mb-0 mt-1">{{ $itemUlasan->balasan }}</p>
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="review-panel p-4 text-center text-secondary">
                        Belum ada ulasan untuk produk ini.
                    </div>
                @endforelse
            </div>

            @if ($ulasan->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $ulasan->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </section>
    </div>
</main>

@if ($ulasanSaya)
    <x-confirm-modal
        id="hapusUlasanModal"
        title="Hapus ulasan?"
        message="Ulasan yang dihapus tidak dapat dikembalikan."
        confirm-text="Ya, Hapus"
    />
@endif
@endsection
