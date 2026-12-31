@extends('layouts.admin')

@section('title', 'Dashboard Admin — CHO & CO')
@section('page-title', 'Dashboard Admin')

@push('admin-styles')
<style>
    .dash-header {
        margin-bottom: 18px;
    }

    .dash-kicker {
        font-size: 10.5px;
        font-weight: 700;
        color: var(--cho-green);
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .dash-title {
        font-size: 22px;
        font-weight: 800;
        color: var(--admin-text);
        margin: 0;
    }

    .dash-subtitle {
        font-size: 12.5px;
        color: var(--admin-muted);
        margin: 4px 0 0;
    }

    /* Welcome Banner */
    .welcome-banner {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        background: linear-gradient(120deg, #4b6c29 0%, #68913f 55%, #84ad58 100%);
        border-radius: 16px;
        padding: 30px 34px;
        color: #fff;
        margin-bottom: 24px;
        box-shadow: 0 8px 22px rgba(75, 108, 41, 0.2);
    }

    .welcome-banner-content {
        position: relative;
        z-index: 2;
        max-width: 540px;
    }

    .welcome-banner-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #f4faee;
        font-size: 11.5px;
        font-weight: 600;
        margin-bottom: 14px;
    }

    .welcome-banner h2 {
        font-size: 26px;
        font-weight: 800;
        line-height: 1.25;
        color: #ffffff;
        margin: 0 0 8px;
    }

    .welcome-banner p {
        font-size: 13.5px;
        line-height: 1.5;
        margin: 0 0 20px;
        color: rgba(255, 255, 255, 0.9);
    }

    .welcome-banner-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 10px;
        border: none;
        background: #ffffff;
        color: var(--cho-green-dark);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .welcome-banner-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 14px rgba(0, 0, 0, 0.14);
    }

    .welcome-banner-visual {
        position: relative;
        width: 240px;
        height: 150px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        z-index: 1;
    }

    .wb-circle-lg {
        position: absolute;
        width: 156px;
        height: 156px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.11);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    .wb-circle-sm {
        position: absolute;
        right: 6px;
        top: 6px;
        width: 68px;
        height: 68px;
        border-radius: 999px;
        background: rgba(238, 244, 231, 0.14);
    }

    .wb-icon-main {
        position: relative;
        z-index: 2;
        font-size: 68px;
        color: rgba(255, 255, 255, 0.92);
        filter: drop-shadow(0 6px 14px rgba(0, 0, 0, 0.12));
    }

    .wb-icon-float {
        position: absolute;
        z-index: 3;
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #eef7e6;
        font-size: 18px;
        backdrop-filter: blur(2px);
    }

    .wb-icon-chart { left: 10px; top: 14px; }
    .wb-icon-cart { left: 18px; bottom: 10px; }
    .wb-icon-bag { right: 12px; bottom: 14px; }

    /* Stats Grid */
    .dash-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .dash-stat-card {
        background: #ffffff;
        border: 1px solid var(--admin-border);
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }

    .dash-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .dash-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .dash-stat-blue .dash-stat-icon { background: #e0f2fe; color: #0284c7; }
    .dash-stat-orange .dash-stat-icon { background: #ffedd5; color: #ea580c; }
    .dash-stat-purple .dash-stat-icon { background: #f3e8ff; color: #7c3aed; }
    .dash-stat-green .dash-stat-icon { background: #dcfce7; color: #15803d; }

    .dash-stat-label {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--admin-muted);
        margin: 0 0 4px;
    }

    .dash-stat-value {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
        margin: 0;
    }

    .dash-stat-badge {
        display: inline-flex;
        align-items: center;
        width: fit-content;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
    }

    a.dash-stat-badge {
        cursor: pointer;
        transition: filter 0.15s ease, transform 0.15s ease;
    }

    a.dash-stat-badge:hover {
        filter: brightness(0.95);
        transform: translateY(-1px);
    }

    .dash-stat-blue .dash-stat-badge { background: #e0f2fe; color: #0369a1; }
    .dash-stat-orange .dash-stat-badge { background: #ffedd5; color: #c2410c; }
    .dash-stat-purple .dash-stat-badge { background: #f3e8ff; color: #6d28d9; }
    .dash-stat-green .dash-stat-badge { background: #dcfce7; color: #166534; }

    /* Section Title */
    .section-head {
        margin-bottom: 14px;
    }
    .section-head h3 {
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        color: var(--admin-text);
    }
    .section-head p {
        font-size: 12px;
        color: var(--admin-muted);
        margin: 2px 0 0;
    }

    /* Quick Access Grid */
    .quick-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .quick-card {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #fff;
        border: 1px solid var(--admin-border);
        border-radius: 14px;
        padding: 18px 20px;
        text-decoration: none;
        color: inherit;
        transition: all 0.15s ease;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }

    .quick-card:hover {
        border-color: var(--cho-green);
        box-shadow: 0 6px 16px rgba(109, 148, 68, 0.12);
        transform: translateY(-1px);
    }

    .quick-card:hover .quick-arrow {
        color: var(--cho-green-dark);
        transform: translateX(2px);
    }

    .quick-card.is-pending {
        background: #f8fafc;
        opacity: 0.78;
        cursor: not-allowed;
        box-shadow: none;
    }

    .quick-card.is-pending:hover {
        border-color: var(--admin-border);
        box-shadow: none;
        transform: none;
    }

    .quick-card.is-pending:hover .quick-arrow {
        color: #cbd5e1;
        transform: none;
    }

    .quick-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: var(--cho-green-light);
        color: var(--cho-green-dark);
        display: grid;
        place-items: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .quick-blue .quick-icon { background: #e0f2fe; color: #0284c7; }
    .quick-green .quick-icon { background: #dcfce7; color: #15803d; }
    .quick-orange .quick-icon { background: #ffedd5; color: #ea580c; }
    .quick-purple .quick-icon { background: #f3e8ff; color: #7c3aed; }
    .quick-pink .quick-icon { background: #fce7f3; color: #db2777; }

    .quick-body {
        flex: 1;
        min-width: 0;
    }

    .quick-body h4 {
        font-size: 14.5px;
        font-weight: 700;
        margin: 0 0 3px;
        color: var(--admin-text);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .quick-body p {
        font-size: 12.5px;
        color: var(--admin-muted);
        margin: 0;
        line-height: 1.4;
    }

    .quick-arrow {
        color: #94a3b8;
        font-size: 16px;
        flex-shrink: 0;
        transition: color 0.15s ease, transform 0.15s ease;
    }

    @media (max-width: 900px) {
        .dash-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .quick-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 560px) {
        .dash-stats-grid { grid-template-columns: 1fr; }
        .quick-grid { grid-template-columns: 1fr; }
        .welcome-banner { padding: 24px 20px; }
        .welcome-banner-visual { display: none; }
    }
</style>
@endpush

@section('admin-content')
    <div class="dash-header">
        <div class="dash-kicker">Administrator</div>
        <h1 class="dash-title">Dashboard Admin</h1>
        <p class="dash-subtitle">Kelola data dan operasional e-commerce CHO & CO dari satu tempat.</p>
    </div>

    <div class="welcome-banner">
        <div class="welcome-banner-content">
            <span class="welcome-banner-badge">✦ Dashboard Admin</span>
            <h2>Selamat Datang, {{ auth()->user()->name ?? 'Admin Utama' }}</h2>
            <p>Gunakan menu berikut untuk mengelola operasional e-commerce.</p>
            <button type="button" class="welcome-banner-btn">
                <i class="bi bi-bar-chart-line"></i> Lihat Laporan
            </button>
        </div>

        <div class="welcome-banner-visual" aria-hidden="true">
            <div class="wb-circle-lg"></div>
            <div class="wb-circle-sm"></div>
            <i class="bi bi-clipboard-data wb-icon-main"></i>
            <span class="wb-icon-float wb-icon-chart"><i class="bi bi-bar-chart-fill"></i></span>
            <span class="wb-icon-float wb-icon-cart"><i class="bi bi-cart3"></i></span>
            <span class="wb-icon-float wb-icon-bag"><i class="bi bi-bag-check"></i></span>
        </div>
    </div>

    <div class="dash-stats-grid">
        <div class="dash-stat-card dash-stat-blue">
            <div class="dash-stat-top">
                <div>
                    <p class="dash-stat-label">Total Pengguna</p>
                    <h3 class="dash-stat-value">{{ number_format($totalPengguna) }}</h3>
                </div>
                <div class="dash-stat-icon"><i class="bi bi-people"></i></div>
            </div>
            <a href="{{ route('admin.pengguna.index') }}" class="dash-stat-badge">Semua akun terdaftar</a>
        </div>

        <div class="dash-stat-card dash-stat-orange">
            <div class="dash-stat-top">
                <div>
                    <p class="dash-stat-label">Produk Menunggu Moderasi</p>
                    <h3 class="dash-stat-value">{{ number_format($produkMenunggu) }}</h3>
                </div>
                <div class="dash-stat-icon"><i class="bi bi-box-seam"></i></div>
            </div>
            <a href="{{ route('admin.produk.moderasi', ['status' => 'menunggu']) }}" class="dash-stat-badge">Perlu ditinjau</a>
        </div>

        <div class="dash-stat-card dash-stat-purple">
            <div class="dash-stat-top">
                <div>
                    <p class="dash-stat-label">Pembayaran Perlu Verifikasi</p>
                    <h3 class="dash-stat-value">{{ number_format($pembayaranPerluVerifikasi) }}</h3>
                </div>
                <div class="dash-stat-icon"><i class="bi bi-credit-card"></i></div>
            </div>
            <span class="dash-stat-badge">Menunggu konfirmasi</span>
        </div>

        <div class="dash-stat-card dash-stat-green">
            <div class="dash-stat-top">
                <div>
                    <p class="dash-stat-label">Total Pesanan</p>
                    <h3 class="dash-stat-value">{{ number_format($totalPesanan) }}</h3>
                </div>
                <div class="dash-stat-icon"><i class="bi bi-receipt"></i></div>
            </div>
            <a href="{{ route('admin.pesanan.index') }}" class="dash-stat-badge">Seluruh transaksi</a>
        </div>
    </div>

    <div class="section-head">
        <h3>Administrasi E-Commerce</h3>
        <p>Pilih menu untuk mengelola operasional platform.</p>
    </div>

    <div class="quick-grid">
        {{-- AKTIF --}}
        <a href="{{ route('admin.pengguna.index') }}" class="quick-card quick-blue">
            <div class="quick-icon"><i class="bi bi-people"></i></div>
            <div class="quick-body">
                <h4>Kelola Pengguna</h4>
                <p>Kelola akun pembeli dan penjual.</p>
            </div>
            <i class="bi bi-chevron-right quick-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('admin.penjual.verifikasi') }}" class="quick-card quick-green">
            <div class="quick-icon"><i class="bi bi-patch-check"></i></div>
            <div class="quick-body">
                <h4>Verifikasi Penjual</h4>
                <p>Tinjau pengajuan akun penjual.</p>
            </div>
            <i class="bi bi-chevron-right quick-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('admin.produk.moderasi') }}" class="quick-card quick-orange">
            <div class="quick-icon"><i class="bi bi-box-seam"></i></div>
            <div class="quick-body">
                <h4>Moderasi Produk</h4>
                <p>Setujui atau tolak produk penjual.</p>
            </div>
            <i class="bi bi-chevron-right quick-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('admin.pesanan.index') }}" class="quick-card quick-purple">
            <div class="quick-icon"><i class="bi bi-receipt"></i></div>
            <div class="quick-body">
                <h4>Data Pesanan</h4>
                <p>Lihat dan kelola pesanan masuk.</p>
            </div>
            <i class="bi bi-chevron-right quick-arrow" aria-hidden="true"></i>
        </a>

        {{-- PENDING --}}
        <div class="quick-card quick-pink is-pending" title="Fitur sedang dalam pengembangan">
            <div class="quick-icon"><i class="bi bi-credit-card"></i></div>
            <div class="quick-body">
                <h4>Pembayaran <span class="badge-pending">Pending</span></h4>
                <p>Verifikasi pembayaran pembeli.</p>
            </div>
            <i class="bi bi-chevron-right quick-arrow" aria-hidden="true"></i>
        </div>

        <div class="quick-card quick-green is-pending" title="Fitur sedang dalam pengembangan">
            <div class="quick-icon"><i class="bi bi-bar-chart"></i></div>
            <div class="quick-body">
                <h4>Laporan <span class="badge-pending">Pending</span></h4>
                <p>Lihat laporan transaksi dan penjualan.</p>
            </div>
            <i class="bi bi-chevron-right quick-arrow" aria-hidden="true"></i>
        </div>
    </div>
@endsection