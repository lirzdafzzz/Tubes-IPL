@extends('layouts.app')

@section('title', $produk->nama_produk . ' - CHO & CO')

@push('styles')
<style>
    .detail-card {
        background: #fff;
        border: 1px solid #e7d9ca;
        border-radius: 16px;
    }

    .detail-image-box {
        background: #f8f5f2;
        border-radius: 14px;
        overflow: hidden;
        aspect-ratio: 4 / 5;
    }

    .detail-image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .gallery-thumb {
        width: 68px;
        height: 82px;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid transparent;
        padding: 0;
        background: #f8f5f2;
        cursor: pointer;
    }

    .gallery-thumb.active,
    .gallery-thumb:hover {
        border-color: #d77b13;
    }

    .gallery-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .option-chip {
        border: 1px solid #d4c3b0;
        background: #fff;
        color: #3a2e25;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .option-chip:hover,
    .option-chip.active {
        border-color: #d77b13;
        background: #fff4e6;
        color: #a9562c;
        font-weight: 700;
    }

    .review-item {
        border-bottom: 1px solid #eee5dc;
    }

    .review-item:last-child {
        border-bottom: none;
    }
</style>
@endpush

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}" class="text-decoration-none">Katalog</a></li>
        <li class="breadcrumb-item">
            <a href="{{ route('katalog.index', ['kategori' => $produk->kategori]) }}" class="text-decoration-none">
                {{ $produk->kategori }}
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">{{ $produk->nama_produk }}</li>
    </ol>
</nav>

<div class="detail-card p-3 p-md-4 shadow-sm mb-4">
    <div class="row g-4 align-items-start">
        <!-- GALERI GAMBAR PRODUK -->
        <div class="col-md-5">
            <div class="detail-image-box border mb-2">
                <img id="main-gallery-image" src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}">
            </div>
            @if (!empty($galeri) && count($galeri) > 1)
                <div class="d-flex gap-2 flex-wrap">
                    @foreach ($galeri as $idx => $imgUrl)
                        <button
                            type="button"
                            class="gallery-thumb {{ $idx === 0 ? 'active' : '' }}"
                            data-gallery-src="{{ $imgUrl }}"
                            aria-label="Lihat gambar {{ $idx + 1 }}">
                            <img src="{{ $imgUrl }}" alt="Thumbnail {{ $idx + 1 }}">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- INFO DETAIL PRODUK -->
        <div class="col-md-7">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge text-bg-light border text-dark">{{ $produk->kategori }}</span>
                <span class="small text-muted">
                    <i class="bi bi-shop me-1"></i>{{ $produk->penjual->nama_toko ?? 'CHO & CO Studio' }}
                </span>
            </div>

            <h1 class="h3 fw-bold mb-2">{{ $produk->nama_produk }}</h1>

            <div class="d-flex align-items-center gap-2 mb-3">
                @php
                    $avg = $produk->reviews_avg_rating ? round((float) $produk->reviews_avg_rating, 1) : 0;
                @endphp
                <div class="text-warning">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="bi {{ $i <= round($avg) ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                </div>
                <span class="fw-semibold">{{ $avg > 0 ? number_format($avg, 1) : 'Belum ada rating' }}</span>
                <span class="text-muted small">({{ $produk->reviews_count }} review)</span>
            </div>

            <div class="h2 fw-bold text-dark mb-3">{{ $produk->formatted_harga }}</div>

            <div class="mb-3">
                @if ($produk->stok > 5)
                    <span class="badge text-bg-success">
                        <i class="bi bi-check-circle me-1"></i>Stok Tersedia ({{ $produk->stok }} pcs)
                    </span>
                @elseif ($produk->stok > 0)
                    <span class="badge text-bg-warning text-dark">
                        <i class="bi bi-exclamation-circle me-1"></i>Stok Menipis (Tersisa {{ $produk->stok }} pcs)
                    </span>
                @else
                    <span class="badge text-bg-danger">
                        <i class="bi bi-x-circle me-1"></i>Stok Habis
                    </span>
                @endif
            </div>

            <!-- PILIHAN UKURAN -->
            <div class="mb-3">
                <div class="small fw-semibold text-uppercase text-muted mb-2">
                    Ukuran Tersedia: <span id="selected-ukuran-label" class="text-dark">{{ $produk->ukuran_options[0] ?? $produk->ukuran }}</span>
                </div>
                <div class="d-flex flex-wrap gap-2" data-option-group="ukuran">
                    @foreach ($produk->ukuran_options as $index => $uk)
                        <button
                            type="button"
                            class="option-chip {{ $index === 0 ? 'active' : '' }}"
                            data-value="{{ $uk }}">
                            {{ $uk }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- PILIHAN WARNA -->
            <div class="mb-4">
                <div class="small fw-semibold text-uppercase text-muted mb-2">
                    Pilihan Warna: <span id="selected-warna-label" class="text-dark">{{ $produk->warna_options[0] ?? $produk->warna }}</span>
                </div>
                <div class="d-flex flex-wrap gap-2" data-option-group="warna">
                    @foreach ($produk->warna_options as $index => $wr)
                        <button
                            type="button"
                            class="option-chip {{ $index === 0 ? 'active' : '' }}"
                            data-value="{{ $wr }}">
                            {{ $wr }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- DESKRIPSI -->
            <div class="p-3 rounded-3 bg-light border mb-4">
                <h2 class="h6 fw-bold mb-2">Deskripsi Produk</h2>
                <p class="mb-0 text-secondary" style="white-space: pre-line;">{{ $produk->deskripsi }}</p>
            </div>

            <!-- CEK STOK & JUMLAH + FORM KERANJANG (F4) -->
            <form action="{{ route('cart.tambah', $produk->id_produk) }}" method="POST" class="mb-3">
                @csrf
                <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                    <div class="small fw-semibold text-uppercase text-muted">Jumlah:</div>
                    <div class="input-group input-group-sm" style="width: 130px;">
                        <button type="button" class="btn btn-outline-secondary" id="qty-minus" @disabled($produk->stok <= 0)>-</button>
                        <input
                            type="number"
                            id="qty-input"
                            name="jumlah"
                            class="form-control text-center"
                            value="{{ $produk->stok > 0 ? 1 : 0 }}"
                            min="{{ $produk->stok > 0 ? 1 : 0 }}"
                            max="{{ $produk->stok }}"
                            data-max-stok="{{ $produk->stok }}"
                            @disabled($produk->stok <= 0)>
                        <button type="button" class="btn btn-outline-secondary" id="qty-plus" @disabled($produk->stok <= 0)>+</button>
                    </div>
                    <span id="stok-check-msg" class="small {{ $produk->stok > 0 ? 'text-success' : 'text-danger' }}">
                        @if ($produk->stok > 0)
                            Stok siap dikirim (maks. {{ $produk->stok }} pcs)
                        @else
                            Maaf, stok tidak mencukupi
                        @endif
                    </span>
                </div>

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <button
                        type="submit"
                        class="btn btn-cho px-4 py-2 fw-semibold"
                        id="btn-keranjang-info"
                        @disabled($produk->stok <= 0)>
                        <i class="bi bi-bag-plus me-1"></i>
                        {{ $produk->stok > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                    </button>
                    <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary px-3 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SLOT REVIEW DARI F6 -->
@if (View::exists('reviews.partials.product_reviews'))
    @include('reviews.partials.product_reviews', ['produk' => $produk])
@else
<div class="detail-card p-3 p-md-4 shadow-sm mb-4" id="review-section">
    <div class="row g-4">
        <div class="col-lg-5">
            <h2 class="h5 fw-bold mb-3">
                <i class="bi bi-chat-square-quote me-1 text-warning"></i> Ulasan Pembeli
            </h2>

            <div class="p-3 rounded-3 bg-light border mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="display-5 fw-bold mb-0">{{ $avg > 0 ? number_format($avg, 1) : '0.0' }}</div>
                    <div>
                        <div class="text-warning fs-5">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= round($avg) ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </div>
                        <div class="small text-muted">Dari {{ $produk->reviews_count }} ulasan produk</div>
                    </div>
                </div>
            </div>

            <h3 class="h6 fw-bold mb-2">Tulis Review Anda</h3>
            <form action="{{ route('katalog.reviews.store', $produk) }}" method="POST" class="vstack gap-3">
                @csrf

                @guest
                    <div>
                        <label for="nama_pengulas" class="form-label small fw-semibold">Nama Anda</label>
                        <input
                            type="text"
                            id="nama_pengulas"
                            name="nama_pengulas"
                            value="{{ old('nama_pengulas') }}"
                            class="form-control form-control-sm @error('nama_pengulas') is-invalid @enderror"
                            placeholder="Contoh: Sinta (opsional)">
                        @error('nama_pengulas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endguest

                <div>
                    <label for="rating" class="form-label small fw-semibold">Rating</label>
                    <select id="rating" name="rating" class="form-select form-select-sm @error('rating') is-invalid @enderror" required>
                        <option value="5" @selected(old('rating', 5) == 5)>5 Bintang - Sangat Puas</option>
                        <option value="4" @selected(old('rating') == 4)>4 Bintang - Bagus</option>
                        <option value="3" @selected(old('rating') == 3)>3 Bintang - Cukup</option>
                        <option value="2" @selected(old('rating') == 2)>2 Bintang - Kurang</option>
                        <option value="1" @selected(old('rating') == 1)>1 Bintang - Kecewa</option>
                    </select>
                    @error('rating')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="komentar" class="form-label small fw-semibold">Komentar</label>
                    <textarea
                        id="komentar"
                        name="komentar"
                        rows="3"
                        class="form-control form-control-sm @error('komentar') is-invalid @enderror"
                        placeholder="Bagikan pengalaman Anda tentang kualitas bahan, ukuran, dan warna..."
                        required>{{ old('komentar') }}</textarea>
                    @error('komentar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-cho btn-sm fw-semibold align-self-start px-4">
                    <i class="bi bi-send me-1"></i> Kirim Review
                </button>
            </form>
        </div>

        <div class="col-lg-7">
            <h3 class="h6 fw-bold mb-3">Daftar Review ({{ $produk->reviews_count }})</h3>

            @if ($produk->reviews->isEmpty())
                <div class="p-4 rounded-3 bg-light border text-center text-muted">
                    <i class="bi bi-star fs-3 d-block mb-2"></i>
                    Belum ada review untuk produk ini. Jadilah yang pertama memberikan ulasan!
                </div>
            @else
                <div class="border rounded-3 px-3">
                    @foreach ($produk->reviews as $review)
                        <div class="review-item py-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold">{{ $review->nama_pengulas }}</span>
                                <span class="small text-muted">
                                    {{ ($review->tanggal_review ?? $review->created_at)?->format('d M Y') }}
                                </span>
                            </div>
                            <div class="text-warning small mb-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </div>
                            <p class="mb-0 text-secondary small">{{ $review->komentar }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endif

@if ($produkTerkait->isNotEmpty())
    <section class="mt-4">
        <h2 class="h5 fw-bold mb-3">Produk Serupa di Kategori {{ $produk->kategori }}</h2>
        <div class="row g-3">
            @foreach ($produkTerkait as $item)
                <div class="col-6 col-md-3">
                    <a href="{{ route('katalog.show', $item) }}" class="card h-100 text-decoration-none text-dark border shadow-sm">
                        <div style="aspect-ratio: 4/5; overflow: hidden; background: #f8f5f2;">
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_produk }}" class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="card-body p-2 p-md-3">
                            <div class="small fw-bold text-truncate">{{ $item->nama_produk }}</div>
                            <div class="small text-muted">{{ $item->formatted_harga }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>
@endif
@endsection

@push('scripts')
<script>
    const mainGallery = document.getElementById('main-gallery-image');
    document.querySelectorAll('.gallery-thumb').forEach(thumb => {
        thumb.addEventListener('click', () => {
            document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
            if (mainGallery) {
                mainGallery.src = thumb.getAttribute('data-gallery-src');
            }
        });
    });

    document.querySelectorAll('[data-option-group]').forEach(group => {
        const groupName = group.getAttribute('data-option-group');
        const label = document.getElementById(`selected-${groupName}-label`);

        group.querySelectorAll('.option-chip').forEach(btn => {
            btn.addEventListener('click', () => {
                group.querySelectorAll('.option-chip').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                if (label) {
                    label.textContent = btn.getAttribute('data-value');
                }
            });
        });
    });

    const qtyInput = document.getElementById('qty-input');
    const qtyMinus = document.getElementById('qty-minus');
    const qtyPlus = document.getElementById('qty-plus');
    const stokMsg = document.getElementById('stok-check-msg');
    const btnKeranjang = document.getElementById('btn-keranjang-info');

    function validateQty() {
        if (!qtyInput) return;
        const maxStok = parseInt(qtyInput.getAttribute('data-max-stok') || '0', 10);
        let val = parseInt(qtyInput.value || '1', 10);
        if (isNaN(val) || val < 1) val = maxStok > 0 ? 1 : 0;

        if (maxStok <= 0 || val > maxStok) {
            if (stokMsg) {
                stokMsg.textContent = `Maaf, stok tidak mencukupi (tersedia ${maxStok} pcs)`;
                stokMsg.className = 'small text-danger fw-semibold';
            }
            if (btnKeranjang) btnKeranjang.disabled = true;
        } else {
            if (stokMsg) {
                stokMsg.textContent = `Stok siap dikirim (maks. ${maxStok} pcs)`;
                stokMsg.className = 'small text-success';
            }
            if (btnKeranjang) btnKeranjang.disabled = false;
        }
    }

    qtyMinus?.addEventListener('click', () => {
        const cur = parseInt(qtyInput.value || '1', 10);
        if (cur > 1) qtyInput.value = cur - 1;
        validateQty();
    });

    qtyPlus?.addEventListener('click', () => {
        const cur = parseInt(qtyInput.value || '1', 10);
        const maxStok = parseInt(qtyInput.getAttribute('data-max-stok') || '0', 10);
        if (cur < maxStok) qtyInput.value = cur + 1;
        validateQty();
    });

    qtyInput?.addEventListener('input', validateQty);

    if (btnKeranjang) {
        btnKeranjang.addEventListener('click', () => {
            const uk = document.getElementById('selected-ukuran-label')?.textContent || '-';
            const wr = document.getElementById('selected-warna-label')?.textContent || '-';
            const qty = qtyInput?.value || '1';
            const summary = document.getElementById('summary-varian');
            const feedback = document.getElementById('keranjang-feedback');
            if (summary && feedback) {
                summary.textContent = `Ukuran ${uk}, Warna ${wr}, Jumlah ${qty}`;
                feedback.classList.remove('d-none');
            }
        });
    }
</script>
@endpush
