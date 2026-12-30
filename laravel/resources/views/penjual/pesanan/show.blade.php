@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $pesanan->id . ' - CHO & CO')

@section('content')
@include('penjual.partials.topbar', ['isDemoMode' => false])

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Pesanan #{{ $pesanan->id }}</h1>
        <span class="badge text-bg-secondary">{{ str_replace('_', ' ', $pesanan->status_pesanan) }}</span>
    </div>
    <a href="{{ route('penjual.pesanan.index') }}" class="btn btn-outline-secondary">Kembali ke pesanan</a>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <section class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white"><h2 class="h6 fw-bold mb-0">Rincian produk</h2></div>
            <div class="card-body">
                @foreach ($pesanan->detailPesanans as $detail)
                    <div class="d-flex justify-content-between gap-3 {{ !$loop->last ? 'border-bottom pb-2 mb-2' : '' }}">
                        <span>{{ $detail->produk?->nama_produk ?? 'Produk' }} &times; {{ $detail->jumlah }}</span>
                        <span class="text-nowrap">{{ format_rupiah($detail->harga_satuan * $detail->jumlah) }}</span>
                    </div>
                @endforeach
                <div class="d-flex justify-content-between border-top pt-3 mt-3 fw-bold">
                    <span>Total</span><span>{{ format_rupiah($pesanan->total_harga) }}</span>
                </div>
            </div>
        </section>

        <section class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h2 class="h6 fw-bold mb-0">Pembeli dan pengiriman</h2></div>
            <dl class="row card-body mb-0">
                <dt class="col-sm-4">Pembeli</dt>
                <dd class="col-sm-8">{{ $pesanan->pembeli?->user?->name ?? 'Pembeli' }}</dd>
                <dt class="col-sm-4">Alamat</dt>
                <dd class="col-sm-8">{{ $pesanan->alamat_pengiriman }}</dd>
                <dt class="col-sm-4">Nomor resi</dt>
                <dd class="col-sm-8">{{ $pesanan->no_resi ?: 'Belum diisi' }}</dd>
            </dl>
        </section>
    </div>

    <div class="col-lg-5">
        <section class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h2 class="h6 fw-bold mb-0">Tindakan pesanan</h2></div>
            <div class="card-body">
                @if ($pesanan->status_pesanan === 'dibayar')
                    <button
                        type="button"
                        class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#processOrderConfirm"
                        data-confirm-action="{{ route('penjual.pesanan.process', $pesanan) }}"
                        data-confirm-method="PATCH"
                        data-confirm-title="Mulai proses pesanan"
                        data-confirm-message="Tandai pesanan ini sedang diproses?"
                        data-confirm-btn="Ya, proses">
                        Mulai proses
                    </button>
                    <x-confirm-modal id="processOrderConfirm" title="Mulai proses pesanan" confirmText="Ya, proses" />
                @elseif ($pesanan->status_pesanan === 'diproses')
                    <form action="{{ route('penjual.pesanan.ship', $pesanan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <label for="no_resi" class="form-label fw-semibold">Nomor resi</label>
                        <input
                            id="no_resi"
                            name="no_resi"
                            value="{{ old('no_resi', $pesanan->no_resi) }}"
                            maxlength="50"
                            required
                            class="form-control @error('no_resi') is-invalid @enderror">
                        @error('no_resi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <button class="btn btn-primary mt-3" type="submit">Simpan resi dan tandai dikirim</button>
                    </form>
                @else
                    <p class="text-muted mb-0">Tidak ada tindakan penjual yang tersedia untuk status ini.</p>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
