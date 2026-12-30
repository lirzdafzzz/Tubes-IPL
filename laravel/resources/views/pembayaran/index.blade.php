@extends('layouts.app')

@section('title', 'Pembayaran | CHO & CO')

@push('styles')
    <style>
        .payment-page {
            color: #222;
        }

        .payment-page-heading {
            color: #222;
            font-weight: 700;
        }

        .payment-accent {
            color: #b76e79;
        }

        .payment-panel {
            border: 1px solid #eee;
            border-radius: 0.875rem;
            background: #fff;
            box-shadow: 0 0.25rem 1rem rgba(34, 34, 34, 0.04);
        }

        .payment-method-input {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .payment-method-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            min-height: 5.25rem;
            padding: 1rem;
            border: 1px solid #e6e2e1;
            border-radius: 0.75rem;
            background: #fff;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .payment-method-card:hover {
            border-color: #d7adb2;
        }

        .payment-method-input:checked + .payment-method-card {
            border-color: #b76e79;
            background: #fff8f8;
            box-shadow: 0 0 0 2px rgba(183, 110, 121, 0.12);
        }

        .payment-method-input:focus-visible + .payment-method-card {
            outline: 2px solid #b76e79;
            outline-offset: 3px;
        }

        .payment-method-icon {
            display: grid;
            width: 2.75rem;
            height: 2.75rem;
            flex: 0 0 2.75rem;
            place-items: center;
            border-radius: 0.75rem;
            background: #f8f5f4;
            color: #b76e79;
            font-size: 1.25rem;
        }

        .payment-method-indicator {
            display: grid;
            width: 1.375rem;
            height: 1.375rem;
            flex: 0 0 1.375rem;
            place-items: center;
            margin-left: auto;
            border: 1px solid #c9c4c3;
            border-radius: 50%;
            color: transparent;
            font-size: 0.8rem;
        }

        .payment-method-input:checked + .payment-method-card .payment-method-indicator {
            border-color: #b76e79;
            background: #b76e79;
            color: #fff;
        }

        .payment-info-panel {
            border: 1px solid #ead8da;
            border-radius: 0.75rem;
            background: #fff8f8;
        }

        .payment-placeholder {
            border: 1px dashed #d8cecc;
            border-radius: 0.75rem;
            background: #fcfbfa;
        }

        @media (max-width: 575.98px) {
            .payment-page {
                padding-top: 1.5rem !important;
                padding-bottom: 1.5rem !important;
            }

            .payment-method-card {
                gap: 0.75rem;
                padding: 0.875rem;
            }
        }
    </style>
@endpush

@section('content')
    <section class="payment-page py-4 py-lg-5">
        <div class="container">
            <header class="mb-4 mb-lg-5">
                <p class="payment-accent text-uppercase small fw-semibold mb-2">Checkout</p>
                <h1 class="payment-page-heading h2 mb-2">Pembayaran</h1>
                <p class="text-muted mb-0">
                    Pilih metode pembayaran yang sesuai untuk menyelesaikan pesananmu.
                </p>
            </header>

            <div class="row g-4 g-lg-5">
                <div class="col-lg-7">
                    <form
                        action="{{ route('pembayaran.bukti.store', $pesanan) }}"
                        method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <section class="payment-panel p-3 p-md-4 mb-4" aria-labelledby="payment-method-heading">
                            <div class="mb-3">
                                <h2 class="h5 fw-bold mb-1" id="payment-method-heading">Pilih metode pembayaran</h2>
                                <p class="small text-muted mb-0">Pilih salah satu metode pembayaran manual berikut.</p>
                            </div>

                            <fieldset class="border-0 p-0 m-0">
                                <legend class="visually-hidden">Metode pembayaran</legend>
                                <div class="d-grid gap-3">
                                    @foreach ($metodePembayaran as $kode => $metode)
                                        <div class="position-relative">
                                            <input
                                                class="payment-method-input"
                                                type="radio"
                                                name="metode_pembayaran"
                                                id="metode-pembayaran-{{ $kode }}"
                                                value="{{ $kode }}"
                                                @checked(old('metode_pembayaran', $pembayaran?->metode_pembayaran) === $kode)
                                                required>
                                            <label class="payment-method-card" for="metode-pembayaran-{{ $kode }}">
                                                <span class="payment-method-icon" aria-hidden="true">
                                                    <i class="bi bi-wallet2"></i>
                                                </span>
                                                <span class="flex-grow-1">
                                                    <span class="d-block fw-semibold">{{ $metode['nama'] }}</span>
                                                    <span class="d-block small text-muted">{{ $metode['deskripsi'] }}</span>
                                                    <span class="d-block small fw-semibold mt-2">
                                                        Identitas tujuan DEMO:
                                                        <span class="font-monospace">{{ $metode['tujuan_demo'] }}</span>
                                                    </span>
                                                    <span class="d-block small text-muted">Kode simulasi, bukan rekening atau akun aktif.</span>
                                                </span>
                                                <span class="payment-method-indicator" aria-hidden="true">
                                                    <i class="bi bi-check-lg"></i>
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </fieldset>
                        </section>

                        <section class="alert alert-warning mb-4" aria-labelledby="payment-simulation-heading">
                            <h2 class="h6 fw-bold" id="payment-simulation-heading">Pembayaran simulasi/manual</h2>
                            <p class="small mb-2">
                                Halaman ini tidak terhubung ke payment gateway. Identitas tujuan DEMO bukan rekening
                                atau akun aktif. Jangan melakukan transfer atau mengirim uang sungguhan.
                            </p>
                            <ol class="small ps-3 mb-2">
                                <li>Pilih salah satu metode dan gunakan nominal serta nomor pesanan pada ringkasan.</li>
                                <li>Untuk demonstrasi, siapkan bukti contoh yang diberi tanda jelas “SIMULASI”.</li>
                                <li>Unggah bukti tersebut; Admin dapat mendemonstrasikan pemeriksaan manual di aplikasi.</li>
                            </ol>
                            <p class="small mb-0">
                                Perubahan status di aplikasi hanya simulasi alur dan bukan konfirmasi transaksi nyata.
                                Sistem tidak menghubungi bank/e-wallet, memverifikasi transfer otomatis, atau mengirim dana.
                            </p>
                        </section>

                        <section class="payment-info-panel p-3 p-md-4 mb-4" aria-labelledby="payment-deadline-heading">
                            <div class="d-flex align-items-start gap-3">
                                <span class="payment-method-icon flex-shrink-0" aria-hidden="true">
                                    <i class="bi bi-clock-history"></i>
                                </span>
                                <div>
                                    <h2 class="h6 fw-bold mb-1" id="payment-deadline-heading">Batas pembayaran 24 jam</h2>
                                    <p class="small text-muted mb-0">
                                        Unggah bukti simulasi paling lambat
                                        <strong>{{ format_tanggal($batasBayar) }} pukul {{ $batasBayar->format('H:i') }}</strong>.
                                        Batas ini juga divalidasi oleh server.
                                    </p>
                                </div>
                            </div>
                        </section>

                        <section class="payment-panel p-3 p-md-4" aria-labelledby="payment-proof-heading">
                            <div class="mb-3">
                                <h2 class="h5 fw-bold mb-1" id="payment-proof-heading">Bukti pembayaran</h2>
                                <p class="small text-muted mb-0">
                                    Unggah bukti transfer dalam format JPG, PNG, atau PDF, maksimal 2 MB.
                                </p>
                            </div>

                            @if ($pembayaran?->status_pembayaran === 'menunggu_verifikasi')
                                <div class="alert alert-info" role="status">
                                    Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi Admin.
                                </div>
                            @endif

                            <label for="bukti_bayar" class="form-label fw-semibold">Pilih file bukti</label>
                            <input
                                class="form-control"
                                type="file"
                                id="bukti_bayar"
                                name="bukti_bayar"
                                accept=".jpg,.jpeg,.png,.pdf"
                                required>
                            <div class="form-text mb-3">JPG, PNG, atau PDF; ukuran maksimal 2 MB.</div>
                            <button class="btn btn-cho" type="submit">Kirim bukti pembayaran</button>
                        </section>
                    </form>
                </div>

                <aside class="col-lg-5" aria-labelledby="order-summary-heading">
                    <section class="payment-panel p-3 p-md-4">
                        <h2 class="h5 fw-bold mb-3" id="order-summary-heading">Ringkasan pesanan</h2>

                        <dl class="row small mb-3">
                            <dt class="col-5">Nomor pesanan</dt>
                            <dd class="col-7">#{{ $pesanan->id }}</dd>
                            <dt class="col-5">Tanggal</dt>
                            <dd class="col-7">{{ format_tanggal($pesanan->tanggal_pesan) }}</dd>
                            <dt class="col-5">Status</dt>
                            <dd class="col-7">{{ str_replace('_', ' ', $pesanan->status_pesanan) }}</dd>
                        </dl>

                        <div class="border-top border-bottom py-3 mb-3">
                            @forelse ($pesanan->detailPesanans as $detail)
                                <div class="d-flex justify-content-between gap-3 small mb-2">
                                    <span>
                                        {{ $detail->produk?->nama_produk ?? 'Produk' }}
                                        &times; {{ $detail->jumlah }}
                                    </span>
                                    <span class="text-nowrap">
                                        {{ format_rupiah($detail->harga_satuan * $detail->jumlah) }}
                                    </span>
                                </div>
                            @empty
                                <p class="small text-muted mb-0">Detail produk tidak tersedia.</p>
                            @endforelse
                        </div>

                        <div class="d-flex justify-content-between align-items-start gap-3 border-top pt-3">
                            <span class="fw-semibold">Nominal pembayaran (simulasi)</span>
                            <strong class="text-end">{{ format_rupiah($pesanan->total_harga) }}</strong>
                        </div>
                    </section>
                </aside>
            </div>
        </div>
    </section>
@endsection
