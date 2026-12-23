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
                    <section class="payment-panel p-3 p-md-4 mb-4" aria-labelledby="payment-method-heading">
                        <div class="mb-3">
                            <h2 class="h5 fw-bold mb-1" id="payment-method-heading">Pilih metode pembayaran</h2>
                            <p class="small text-muted mb-0">Pilih salah satu metode berikut.</p>
                        </div>

                        <fieldset class="border-0 p-0 m-0">
                            <legend class="visually-hidden">Metode pembayaran</legend>
                            <div class="d-grid gap-3">
                                @forelse ($metodePembayaran as $index => $metode)
                                    <div class="position-relative">
                                        <input
                                            class="payment-method-input"
                                            type="radio"
                                            name="metode_pembayaran"
                                            id="metode-pembayaran-{{ $index }}"
                                            value="{{ $metode['nama'] }}">
                                        <label class="payment-method-card" for="metode-pembayaran-{{ $index }}">
                                            <span class="payment-method-icon" aria-hidden="true">
                                                <i class="bi bi-wallet2"></i>
                                            </span>
                                            <span class="flex-grow-1">
                                                <span class="d-block fw-semibold">{{ $metode['nama'] }}</span>
                                                <span class="d-block small text-muted">{{ $metode['deskripsi'] }}</span>
                                            </span>
                                            <span class="payment-method-indicator" aria-hidden="true">
                                                <i class="bi bi-check-lg"></i>
                                            </span>
                                        </label>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">Belum ada metode pembayaran yang tersedia.</p>
                                @endforelse
                            </div>
                        </fieldset>
                    </section>

                    <section class="payment-info-panel p-3 p-md-4 mb-4" aria-labelledby="payment-deadline-heading">
                        <div class="d-flex align-items-start gap-3">
                            <span class="payment-method-icon flex-shrink-0" aria-hidden="true">
                                <i class="bi bi-clock-history"></i>
                            </span>
                            <div>
                                <h2 class="h6 fw-bold mb-1" id="payment-deadline-heading">Batas pembayaran 24 jam</h2>
                                <p class="small text-muted mb-0">
                                    Pembayaran Transfer Bank dan E-Wallet perlu diselesaikan dalam 24 jam.
                                    Waktu mulai dan tenggat untuk pesananmu akan ditampilkan setelah data checkout terhubung.
                                    Ketentuan COD mengikuti proses serah terima barang.
                                </p>
                            </div>
                        </div>
                    </section>

                    <section class="payment-panel p-3 p-md-4" aria-labelledby="payment-proof-heading">
                        <div class="mb-3">
                            <h2 class="h5 fw-bold mb-1" id="payment-proof-heading">Bukti pembayaran</h2>
                            <p class="small text-muted mb-0">
                                Area unggah akan tersedia setelah proses pembayaran terhubung.
                            </p>
                        </div>

                        <div class="payment-placeholder p-4 text-center">
                            <i class="bi bi-cloud-arrow-up payment-accent fs-2" aria-hidden="true"></i>
                            <p class="fw-semibold mt-2 mb-1">Unggah bukti pembayaran</p>
                            <p class="small text-muted mb-3">
                                Pilihan file belum tersedia pada tahap tampilan ini.
                            </p>
                            <button class="btn btn-outline-secondary" type="button" disabled>
                                Pilih file
                            </button>
                        </div>
                    </section>
                </div>

                <aside class="col-lg-5" aria-labelledby="order-summary-heading">
                    <section class="payment-panel p-3 p-md-4">
                        <h2 class="h5 fw-bold mb-3" id="order-summary-heading">Ringkasan pesanan</h2>

                        <div class="payment-placeholder p-3 mb-4">
                            <p class="small fw-semibold mb-1">Detail pesanan belum tersedia</p>
                            <p class="small text-muted mb-0">
                                Ringkasan akan ditampilkan setelah halaman terhubung dengan data checkout.
                            </p>
                        </div>

                        <div class="d-flex justify-content-between align-items-start gap-3 border-top pt-3">
                            <span class="fw-semibold">Total pembayaran</span>
                            <span class="text-end">
                                <span class="d-block fw-bold">Belum tersedia</span>
                                <span class="d-block small text-muted">Menunggu data pesanan</span>
                            </span>
                        </div>
                    </section>
                </aside>
            </div>
        </div>
    </section>
@endsection
