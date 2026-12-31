@extends('layouts.app')

@section('title', 'Kelola Review - CHO & CO')

@section('content')
<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Kelola Review</h1>
            <p class="text-secondary mb-0">Moderasi ulasan pembeli di seluruh platform.</p>
        </div>
        <span class="badge rounded-pill text-bg-light border text-dark">{{ $reviews->total() }} ulasan</span>
    </div>

    @include('components.alert')

    <form method="GET" action="{{ route('admin.reviews.index') }}" class="card border-0 shadow-sm mb-3">
        <div class="card-body d-flex flex-wrap align-items-end gap-3">
            <div>
                <label for="status" class="form-label fw-semibold">Filter Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="tampil" @selected($status === 'tampil')>Tampil</option>
                    <option value="disembunyikan" @selected($status === 'disembunyikan')>Disembunyikan</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Pembeli</th>
                        <th>Produk</th>
                        <th>Bintang</th>
                        <th>Komentar</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td>{{ optional(optional($review->pembeli)->user)->name ?? $review->nama_pengulas }}</td>
                            <td>{{ optional($review->produk)->nama_produk ?? 'Produk tidak tersedia' }}</td>
                            <td class="text-nowrap">
                                <span class="text-warning">
                                    @for ($bintang = 1; $bintang <= 5; $bintang++)
                                        <i class="bi {{ $bintang <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    @endfor
                                </span>
                                <span class="small">{{ $review->rating }}/5</span>
                            </td>
                            <td class="review-admin-comment">{{ $review->komentar ?: '-' }}</td>
                            <td class="text-nowrap">{{ format_tanggal($review->tanggal_review) }}</td>
                            <td>
                                <span class="badge {{ $review->status === 'tampil' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ ucfirst($review->status) }}
                                </span>
                                @if ($review->alasan_moderasi)
                                    <div class="small text-secondary mt-1">{{ $review->alasan_moderasi }}</div>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($review->status === 'tampil')
                                    <button
                                        type="button"
                                        class="btn btn-outline-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#reviewModerationModal"
                                        data-review-action="{{ route('admin.reviews.sembunyikan', $review->id) }}"
                                        data-review-method="PATCH"
                                        data-review-id="{{ $review->id }}"
                                        data-review-aksi="sembunyikan"
                                        data-review-title="Sembunyikan ulasan?"
                                        data-review-confirm="Ulasan tidak akan terlihat oleh pembeli."
                                        data-review-button="Sembunyikan"
                                    >
                                        Sembunyikan
                                    </button>
                                @else
                                    <form method="POST" action="{{ route('admin.reviews.tampilkan', $review->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-success btn-sm">Tampilkan</button>
                                    </form>
                                @endif
                                <button
                                    type="button"
                                    class="btn btn-outline-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#reviewModerationModal"
                                    data-review-action="{{ route('admin.reviews.destroy', $review->id) }}"
                                    data-review-method="DELETE"
                                    data-review-id="{{ $review->id }}"
                                    data-review-aksi="hapus"
                                    data-review-title="Hapus ulasan?"
                                    data-review-confirm="Ulasan akan dihapus permanen. Alasan wajib diisi untuk konfirmasi."
                                    data-review-button="Hapus Permanen"
                                >
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-5 text-center text-secondary">Belum ada review untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($reviews->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $reviews->links('pagination::bootstrap-5') }}
        </div>
    @endif
</main>

<div class="modal fade" id="reviewModerationModal" tabindex="-1" aria-labelledby="reviewModerationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h2 class="modal-title fs-5 fw-bold" id="reviewModerationModalLabel">Konfirmasi moderasi</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="reviewModerationForm" method="POST" action="">
                @csrf
                <input type="hidden" name="_method" id="reviewModerationMethod" value="PATCH">
                <input type="hidden" name="review_id" id="reviewModerationId" value="{{ old('review_id') }}">
                <input type="hidden" name="aksi" id="reviewModerationAction" value="{{ old('aksi') }}">
                <div class="modal-body">
                    <p id="reviewModerationMessage" class="text-secondary"></p>
                    <label for="alasanModerasi" class="form-label fw-semibold">Alasan</label>
                    <textarea
                        id="alasanModerasi"
                        name="alasan"
                        class="form-control @error('alasan') is-invalid @enderror"
                        rows="3"
                        maxlength="1000"
                        required
                        placeholder="Tuliskan alasan moderasi..."
                    >{{ old('alasan') }}</textarea>
                    @error('alasan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="reviewModerationSubmit" class="btn btn-danger">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    .review-admin-comment {
        min-width: 220px;
        max-width: 360px;
        white-space: pre-line;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('reviewModerationModal');
    const form = document.getElementById('reviewModerationForm');

    modal.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        form.action = trigger.getAttribute('data-review-action');
        document.getElementById('reviewModerationMethod').value = trigger.getAttribute('data-review-method');
        document.getElementById('reviewModerationId').value = trigger.getAttribute('data-review-id');
        document.getElementById('reviewModerationAction').value = trigger.getAttribute('data-review-aksi');
        document.getElementById('reviewModerationModalLabel').textContent = trigger.getAttribute('data-review-title');
        document.getElementById('reviewModerationMessage').textContent = trigger.getAttribute('data-review-confirm');
        document.getElementById('reviewModerationSubmit').textContent = trigger.getAttribute('data-review-button');
    });

    @if ($errors->has('alasan') && old('review_id') && old('aksi'))
        const previousReviewId = @json((int) old('review_id'));
        const previousAction = @json(old('aksi'));
        const trigger = Array.from(document.querySelectorAll('[data-review-action]')).find(function (button) {
            return button.dataset.reviewId === String(previousReviewId)
                && button.dataset.reviewAksi === previousAction;
        });

        if (trigger) {
            bootstrap.Modal.getOrCreateInstance(modal).show(trigger);
        }
    @endif
});
</script>
@endpush
@endsection
