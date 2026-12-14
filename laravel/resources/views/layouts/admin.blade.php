@extends('layouts.app')

@push('styles')
<style>
    .admin-layout {
        max-width: 1280px;
        margin: 24px auto;
        padding: 0 24px;
        display: grid;
        grid-template-columns: 240px 1fr;
        gap: 24px;
    }

    /* Sidebar Admin */
    .admin-sidebar {
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 16px;
        height: fit-content;
    }
    .sidebar-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--text-muted);
        margin: 8px 12px;
        letter-spacing: 0.6px;
    }
    .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 4px; padding: 0; margin: 0; }
    .sidebar-menu a {
        display: block;
        padding: 10px 12px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-dark);
    }
    .sidebar-menu a.active, .sidebar-menu a:hover {
        background: #fff7ed;
        color: var(--brand-orange);
    }

    /* Main Panel Admin */
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    .kpi-card {
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 18px;
    }
    .kpi-card span { font-size: 12.5px; color: var(--text-muted); font-weight: 600; }
    .kpi-card h2 { font-size: 24px; margin-top: 6px; color: var(--text-dark); }

    /* Tabel Data */
    .panel-box {
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }
    .panel-box table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .panel-box th, .panel-box td {
        text-align: left;
        padding: 12px 10px;
        border-bottom: 1px solid var(--border-color);
    }
    .panel-box th { color: var(--text-muted); font-weight: 600; font-size: 12px; text-transform: uppercase; }
    .status-pill {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-active { background: #dcfce7; color: #166534; }
    .status-pending { background: #fef9c3; color: #854d0e; }
    .status-rejected { background: #fee2e2; color: #991b1b; }
    .btn-sm {
        padding: 5px 10px;
        border-radius: 6px;
        border: 1px solid var(--border-color);
        background: #fff;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        color: var(--text-dark);
        display: inline-block;
    }
    .btn-sm:hover { border-color: var(--brand-orange); color: var(--brand-orange); }
    .btn-approve { background: #166534; color: #fff; border-color: #166534; }
    .btn-approve:hover { background: #14532d; color: #fff; border-color: #14532d; }
    .btn-reject { background: #dc2626; color: #fff; border-color: #dc2626; }
    .btn-reject:hover { background: #b91c1c; color: #fff; border-color: #b91c1c; }

    .admin-filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
    }
    .admin-input {
        padding: 8px 12px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 13.5px;
    }
    .admin-alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 13.5px;
        font-weight: 600;
    }
    .admin-alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .admin-alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    @media (max-width: 900px) {
        .admin-layout { grid-template-columns: 1fr; }
        .kpi-grid { grid-template-columns: repeat(2, 1fr); }
    }

    .chart-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .chart-grid canvas {
        max-height: 280px;
    }

    @media (max-width: 700px) {
        .chart-grid { grid-template-columns: 1fr; }
    }
</style>
@stack('admin-styles')
@endpush

@section('content')
<div class="admin-layout">
    {{-- Sidebar Navigasi Admin --}}
    <aside class="admin-sidebar">
        <div class="sidebar-title">Panel Admin</div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    📊 Ringkasan Platform
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pengguna.index') }}" class="{{ request()->routeIs('admin.pengguna.*') || request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    👥 Kelola Pengguna
                </a>
            </li>
            <li>
                <a href="{{ route('admin.penjual.verifikasi') }}" class="{{ request()->routeIs('admin.penjual.*') ? 'active' : '' }}">
                    🏪 Verifikasi Penjual
                </a>
            </li>
            <li>
                <a href="{{ route('admin.produk.moderasi') }}" class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                    📦 Moderasi Produk
                </a>
            </li>
            <li>
                <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                    💳 Laporan Transaksi
                </a>
            </li>
            <li>
                <a href="{{ route('admin.kategori.index') }}" class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    🏷️ Kategori &amp; Banner
                </a>
            </li>
        </ul>
    </aside>

    {{-- Konten Utama Admin --}}
    <main>
        @if (session('success'))
            <div class="admin-alert admin-alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="admin-alert admin-alert-error">{{ session('error') }}</div>
        @endif

        @yield('admin-content')
    </main>
</div>
@endsection
