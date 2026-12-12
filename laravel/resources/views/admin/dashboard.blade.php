@extends('layouts.app')

@section('title', 'Dashboard Admin — CHO&CO')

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
    .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 4px; }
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
        margin-bottom: 16px;
    }
    table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    th, td {
        text-align: left;
        padding: 12px 10px;
        border-bottom: 1px solid var(--border-color);
    }
    th { color: var(--text-muted); font-weight: 600; font-size: 12px; text-transform: uppercase; }
    .status-pill {
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-active { background: #dcfce7; color: #166534; }
    .status-pending { background: #fef9c3; color: #854d0e; }
    .btn-sm {
        padding: 5px 10px;
        border-radius: 6px;
        border: 1px solid var(--border-color);
        background: #fff;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
    }
    .btn-sm:hover { border-color: var(--brand-orange); color: var(--brand-orange); }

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
@endpush

@section('content')
<div class="admin-layout">
    {{-- Sidebar Navigasi Admin --}}
    <aside class="admin-sidebar">
        <div class="sidebar-title">Panel Admin</div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active">📊 Ringkasan Platform</a></li>
            <li><a href="#">👥 Kelola Pengguna</a></li>
            <li><a href="#">🏪 Verifikasi Penjual</a></li>
            <li><a href="#">📦 Moderasi Produk</a></li>
            <li><a href="#">💳 Laporan Transaksi</a></li>
            <li><a href="#">🏷️ Kategori &amp; Banner</a></li>
        </ul>
    </aside>

    {{-- Konten Utama Admin --}}
    <main>
        <h1>Dashboard Admin</h1>

        <div class="kpi-grid">
            <div class="kpi-card">
                <span>Total Pengguna</span>
                <h2>{{ number_format($totalUsers) }}</h2>
            </div>
            <div class="kpi-card">
                <span>Total Penjual Aktif</span>
                <h2>{{ number_format($jumlahPenjual) }}</h2>
            </div>
            <div class="kpi-card">
                <span>Produk Tayang</span>
                <h2>{{ number_format($produkDisetujui) }}</h2>
            </div>
            <div class="kpi-card">
                <span>Omzet Bulan Ini</span>
                <h2>{{ format_rupiah($pendapatanBulanIni) }}</h2>
            </div>
        </div>

        <div class="chart-grid">
            <div class="panel-box">
                <div class="panel-header">
                    <h3>Grafik Penjualan</h3>
                </div>
                <canvas id="sales-chart" aria-label="Grafik Penjualan" role="img"></canvas>
            </div>

            <div class="panel-box">
                <div class="panel-header">
                    <h3>Komposisi Pengguna</h3>
                </div>
                <canvas id="users-chart" aria-label="Komposisi Pengguna" role="img"></canvas>
            </div>
        </div>

        <div class="panel-box">
            <div class="panel-header">
                <h3>Daftar Akun &amp; Verifikasi Penjual</h3>
                <button class="btn-sm">+ Tambah Kategori</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Nama Toko / User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Neveah Official Store</td>
                        <td>neveah@choco.id</td>
                        <td>Penjual</td>
                        <td><span class="status-pill status-active">Aktif</span></td>
                        <td><button class="btn-sm">Detail</button></td>
                    </tr>
                    <tr>
                        <td>Urban Style Bandung</td>
                        <td>urban@choco.id</td>
                        <td>Penjual</td>
                        <td><span class="status-pill status-pending">Menunggu Verifikasi</span></td>
                        <td><button class="btn-sm">Setujui</button></td>
                    </tr>
                    <tr>
                        <td>Rina Amelia</td>
                        <td>rina@gmail.com</td>
                        <td>Pembeli</td>
                        <td><span class="status-pill status-active">Aktif</span></td>
                        <td><button class="btn-sm">Detail</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const salesCanvas = document.getElementById('sales-chart');
        const usersCanvas = document.getElementById('users-chart');

        if (salesCanvas) {
            new Chart(salesCanvas, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Pendapatan',
                        data: @json($chartRevenue),
                        borderColor: '#d77b13',
                        backgroundColor: 'rgba(215, 123, 19, .16)',
                        fill: true,
                        tension: .3
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        if (usersCanvas) {
            new Chart(usersCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Pembeli', 'Penjual', 'Admin'],
                    datasets: [{
                        data: [{{ $jumlahPembeli }}, {{ $jumlahPenjual }}, {{ $jumlahAdmin }}],
                        backgroundColor: ['#6d9444', '#d77b13', '#2e6f9e']
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }
    });
</script>
@endpush