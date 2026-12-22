@php
    $modalId = 'beriUlasan' . $produk->id_produk;
@endphp

<div class="modal fade review-write-modal" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('produk.ulasan.store', $produk->id_produk) }}" method="POST">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $produk->id_produk }}">
                <input type="hidden" name="kembali_ke" value="ulasan-saya">

                <div class="modal-header">
                    <h2 class="modal-title fs-5 fw-bold" id="{{ $modalId }}Label">Beri Ulasan Produk</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        @if ($gambarUrl)
                            <img src="{{ $gambarUrl }}" alt="{{ $produk->nama_produk }}" class="review-modal-product-image">
                        @else
                            <div class="review-modal-product-image d-flex align-items-center justify-content-center text-secondary" role="img" aria-label="Gambar produk belum tersedia">
                                <i class="bi bi-image fs-4"></i>
                            </div>
                        @endif
                        <div>
                            <div class="fw-semibold">{{ $produk->nama_produk }}</div>
                            <div class="small text-secondary">
                                Toko: {{ optional($produk->penjual)->nama_toko ?? 'Toko CHO & CO' }}
                                @if ($produk->ukuran || $produk->warna)
                                    <span class="mx-1">•</span>
                                    @if ($produk->ukuran) Ukuran: {{ $produk->ukuran }} @endif
                                    @if ($produk->ukuran && $produk->warna), @endif
                                    @if ($produk->warna) Warna: {{ $produk->warna }} @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <label class="form-label fw-semibold mb-1">Pilih Rating Produk</label>
                    <div class="review-modal-stars mb-1" role="radiogroup" aria-label="Pilih rating produk">
                        @foreach (range(5, 1) as $rating)
                            <input
                                type="radio"
                                name="rating"
                                id="{{ $modalId }}-rating-{{ $rating }}"
                                value="{{ $rating }}"
                                @checked((string) old('rating', 5) === (string) $rating)
                                required
                            >
                            <label for="{{ $modalId }}-rating-{{ $rating }}" title="{{ $rating }} dari 5 bintang" aria-label="{{ $rating }} bintang">★</label>
                        @endforeach
                    </div>
                    @error('rating')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror

                    <label for="{{ $modalId }}-komentar" class="form-label fw-semibold mb-1">Ulasan Anda</label>
                    <textarea
                        class="form-control mb-3"
                        id="{{ $modalId }}-komentar"
                        name="komentar"
                        rows="4"
                        maxlength="1000"
                        placeholder="Bagikan pengalaman Anda menggunakan produk ini..."
                    >{{ old('komentar') }}</textarea>
                    @error('komentar')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror

                    <div class="review-modal-upload-placeholder" aria-disabled="true">
                        <i class="bi bi-camera fs-4 text-secondary"></i>
                        <div>
                            <div class="fw-semibold">+ Tambah Foto/Video</div>
                            <div class="small text-secondary">Segera hadir. Fitur unggah belum tersedia.</div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-send me-1"></i> Kirim Ulasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if ($errors->any() && (int) old('produk_id') === (int) $produk->id_produk)
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('{{ $modalId }}');
            if (modal) {
                bootstrap.Modal.getOrCreateInstance(modal).show();
            }
        });
    </script>
    @endpush
@endif

@once
@push('styles')
<style>
    .review-modal-product-image {
        width: 56px;
        height: 56px;
        flex: 0 0 56px;
        border-radius: 9px;
        object-fit: cover;
        background: #e4f4f1;
    }

    .review-modal-stars {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: .12rem;
    }

    .review-modal-stars input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .review-modal-stars label {
        color: #cbd0d5;
        cursor: pointer;
        font-size: 1.8rem;
        line-height: 1;
    }

    .review-modal-stars input:checked ~ label,
    .review-modal-stars label:hover,
    .review-modal-stars label:hover ~ label {
        color: #e9ab26;
    }

    .review-modal-upload-placeholder {
        display: flex;
        align-items: center;
        gap: .75rem;
        border: 1px dashed #cfd5da;
        border-radius: 8px;
        background: #fcfcfc;
        padding: .65rem .8rem;
    }
</style>
@endpush
@endonce
