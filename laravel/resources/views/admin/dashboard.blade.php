@extends('layouts.admin')

@section('title', 'Dashboard Admin — CHO&CO')

@section('admin-content')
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
            <a href="{{ route('admin.kategori.index') }}" class="btn-sm">+ Tambah Kategori</a>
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
                    <td><a href="{{ route('admin.penjual.verifikasi') }}" class="btn-sm">Detail</a></td>
                </tr>
                <tr>
                    <td>Urban Style Bandung</td>
                    <td>urban@choco.id</td>
                    <td>Penjual</td>
                    <td><span class="status-pill status-pending">Menunggu Verifikasi</span></td>
                    <td><a href="{{ route('admin.penjual.verifikasi') }}" class="btn-sm">Setujui</a></td>
                </tr>
                <tr>
                    <td>Rina Amelia</td>
                    <td>rina@gmail.com</td>
                    <td>Pembeli</td>
                    <td><span class="status-pill status-active">Aktif</span></td>
                    <td><a href="{{ route('admin.pengguna.index') }}" class="btn-sm">Detail</a></td>
                </tr>
            </tbody>
        </table>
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
