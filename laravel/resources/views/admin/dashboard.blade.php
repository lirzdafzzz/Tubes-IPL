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
        background: linear-gradient(135deg, #567a32 0%, #6d9444 65%, #7ea356 100%);
        border-radius: 12px;
        padding: 26px 28px;
        color: #fff;
        margin-bottom: 24px;
        box-shadow: 0 4px 14px rgba(86, 122, 50, 0.18);
    }

    .welcome-banner small {
        display: block;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        opacity: 0.88;
        margin-bottom: 6px;
    }

    .welcome-banner h2 {
        font-size: 21px;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .welcome-banner p {
        font-size: 12.5px;
        margin: 0;
        opacity: 0.92;
        max-width: 520px;
    }

    .welcome-banner-icon {
        position: absolute;
        right: 28px;
        top: 50%;
        transform: translateY(-50%) rotate(-10deg);
        font-size: 88px;
        color: rgba(255, 255, 255, 0.14);
        pointer-events: none;
    }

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
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .quick-card {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        background: #fff;
        border: 1px solid var(--admin-border);
        border-radius: 10px;
        padding: 16px;
        text-decoration: none;
        color: inherit;
        transition: all 0.15s ease;
    }

    .quick-card:hover {
        border-color: var(--cho-green);
        box-shadow: 0 4px 12px rgba(109, 148, 68, 0.1);
        transform: translateY(-1px);
    }

    .quick-card.is-pending {
        background: #f8fafc;
        opacity: 0.72;
        cursor: not-allowed;
    }

    .quick-card.is-pending:hover {
        border-color: var(--admin-border);
        box-shadow: none;
        transform: none;
    }

    .quick-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: var(--cho-green-light);
        color: var(--cho-green-dark);
        display: grid;
        place-items: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .quick-card.is-pending .quick-icon {
        background: #e2e8f0;
        color: #94a3b8;
    }

    .quick-body {
        flex: 1;
        min-width: 0;
    }

    .quick-body h4 {
        font-size: 13.5px;
        font-weight: 700;
        margin: 0 0 3px;
        color: var(--admin-text);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
    }

    .quick-body p {
        font-size: 11.5px;
        color: var(--admin-muted);
        margin: 0;
        line-height: 1.4;
    }

    .quick-arrow {
        color: #cbd5e1;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .quick-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 560px) {
        .quick-grid { grid-template-columns: 1fr; }
        .welcome-banner-icon { display: none; }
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
        <small>Selamat Datang</small>
        <h2>{{ auth()->user()->name ?? 'Admin Utama' }} 👋</h2>
        <p>Gunakan menu berikut untuk mengelola pengguna, verifikasi penjual, dan moderasi produk di platform CHO & CO.</p>
        <i class="bi bi-bag-check welcome-banner-icon" aria-hidden="true"></i>
    </div>

    <div class="section-head">
        <h3>Administrasi E-Commerce</h3>
        <p>Akses cepat ke modul pengelolaan</p>
    </div>

    <div class="quick-grid">
        {{-- AKTIF --}}
        <a href="{{ route('admin.pengguna.index') }}" class="quick-card">
            <div class="quick-icon"><i class="bi bi-people"></i></div>
            <div class="quick-body">
                <h4>Kelola Pengguna <i class="bi bi-arrow-up-right quick-arrow"></i></h4>
                <p>Lihat, cari, dan atur status akun pembeli maupun penjual.</p>
            </div>
        </a>

        <a href="{{ route('admin.penjual.verifikasi') }}" class="quick-card">
            <div class="quick-icon"><i class="bi bi-shop"></i></div>
            <div class="quick-body">
                <h4>Verifikasi Penjual <i class="bi bi-arrow-up-right quick-arrow"></i></h4>
                <p>Tinjau dan setujui pendaftaran toko atau penjual baru.</p>
            </div>
        </a>

        <a href="{{ route('admin.produk.moderasi') }}" class="quick-card">
            <div class="quick-icon"><i class="bi bi-box-seam"></i></div>
            <div class="quick-body">
                <h4>Moderasi Produk <i class="bi bi-arrow-up-right quick-arrow"></i></h4>
                <p>Periksa kelayakan produk sebelum ditayangkan di katalog.</p>
            </div>
        </a>

        {{-- PENDING --}}
        <div class="quick-card is-pending" title="Fitur sedang dalam pengembangan">
            <div class="quick-icon"><i class="bi bi-receipt"></i></div>
            <div class="quick-body">
                <h4>Data Pesanan <span class="badge-pending">Pending</span></h4>
                <p>Pantau riwayat pesanan masuk dan status pengiriman.</p>
            </div>
        </div>

        <div class="quick-card is-pending" title="Fitur sedang dalam pengembangan">
            <div class="quick-icon"><i class="bi bi-credit-card"></i></div>
            <div class="quick-body">
                <h4>Pembayaran <span class="badge-pending">Pending</span></h4>
                <p>Kelola konfirmasi pembayaran dan transaksi pengguna.</p>
            </div>
        </div>

        <div class="quick-card is-pending" title="Fitur sedang dalam pengembangan">
            <div class="quick-icon"><i class="bi bi-bar-chart-line"></i></div>
            <div class="quick-body">
                <h4>Laporan & Reviews <span class="badge-pending">Pending</span></h4>
                <p>Rekapitulasi performa penjualan dan ulasan pembeli.</p>
            </div>
        </div>
    </div>
@endsection