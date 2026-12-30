@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $pesanan->id . ' - CHO & CO')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">Pesanan #{{ $pesanan->id }}</h1>
        <span class="badge text-bg-secondary">{{ str_replace('_', ' ', $pesanan->status_pesanan) }}</span>
    </div>
    <a href="{{ route('pembeli.pesanan.index') }}" class="btn btn-outline-secondary">Kembali ke pesanan</a>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <section class="card border-0 shadow-sm">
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

        <section class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white"><h2 class="h6 fw-bold mb-0">Informasi pengiriman</h2></div>
            <dl class="row card-body mb-0">
                <dt class="col-sm-4">Alamat</dt>
                <dd class="col-sm-8">{{ $pesanan->alamat_pengiriman }}</dd>
                <dt class="col-sm-4">Nomor resi</dt>
                <dd class="col-sm-8">{{ $pesanan->no_resi ?: 'Belum tersedia' }}</dd>
            </dl>
        </section>
    </div>

    <div class="col-lg-5">
        <section class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h2 class="h6 fw-bold mb-0">Tahapan pesanan</h2></div>
            <ol class="list-group list-group-numbered list-group-flush">
                @php
                    $statusSteps = ['dibayar', 'diproses', 'dikirim', 'selesai'];
                    $currentStep = array_search($pesanan->status_pesanan, $statusSteps, true);
                @endphp
                @foreach (['dibayar' => 'Pembayaran disetujui', 'diproses' => 'Pesanan diproses', 'dikirim' => 'Pesanan dikirim', 'selesai' => 'Pesanan selesai'] as $status => $label)
                    @php $stepIndex = array_search($status, $statusSteps, true); @endphp
                    <li class="list-group-item {{ $currentStep !== false && $stepIndex <= $currentStep ? 'text-success fw-semibold' : 'text-muted' }}">
                        {{ $label }}
                        @if ($status === 'dikirim' && $pesanan->no_resi)
                            <div class="small text-body-secondary fw-normal">Resi: {{ $pesanan->no_resi }}</div>
                        @endif
                    </li>
                @endforeach
            </ol>
            <div class="card-body">
                @if ($pesanan->status_pesanan === 'dikirim')
                    <button
                        type="button"
                        class="btn btn-success"
                        data-bs-toggle="modal"
                        data-bs-target="#confirmReceivedModal"
                        data-confirm-action="{{ route('pembeli.pesanan.confirm-received', $pesanan) }}"
                        data-confirm-method="PATCH"
                        data-confirm-title="Konfirmasi penerimaan"
                        data-confirm-message="Konfirmasi bahwa barang pada pesanan ini sudah diterima?"
                        data-confirm-btn="Ya, barang sudah diterima"
                        data-confirm-btn-class="btn-success">
                        Pesanan Diterima
                    </button>
                    <x-confirm-modal id="confirmReceivedModal" title="Konfirmasi penerimaan" confirmText="Ya, barang sudah diterima" />
                @elseif ($pesanan->status_pesanan === 'selesai')
                    <p class="text-success fw-semibold mb-0">Penerimaan pesanan sudah dikonfirmasi.</p>
                @else
                    <p class="text-muted mb-0">Konfirmasi penerimaan tersedia setelah penjual mengirim pesanan.</p>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
