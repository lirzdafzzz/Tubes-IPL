@extends('layouts.admin')

@section('title', 'Laporan Transaksi — CHO&CO')

@section('admin-content')
    <div class="panel-header">
        <div>
            <h1>Laporan Transaksi</h1>
            <p class="text-muted mb-0">Data pesanan dan total omzet langsung dari tabel <code>pesanans</code>.</p>
        </div>
    </div>

    <div class="kpi-grid" style="grid-template-columns: repeat(3, 1fr);">
        <div class="kpi-card">
            <span>Total Transaksi</span>
            <h2>{{ number_format($totalTransaksi) }}</h2>
        </div>
        <div class="kpi-card">
            <span>Transaksi Selesai</span>
            <h2>{{ number_format($transaksiSelesai) }}</h2>
        </div>
        <div class="kpi-card">
            <span>Total Omzet (Dibayar ke Atas)</span>
            <h2>{{ format_rupiah($totalOmzet) }}</h2>
        </div>
    </div>

    <div class="panel-box">
        <div class="panel-header">
            <h3>Daftar Transaksi Pesanan</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Total Harga</th>
                        <th>Status Pesanan</th>
                        <th>Status Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanans as $pesanan)
                        <tr>
                            <td><strong>#{{ $pesanan->id }}</strong></td>
                            <td>{{ format_tanggal($pesanan->tanggal_pesan) }}</td>
                            <td>{{ $pesanan->pembeli->user->name ?? 'Pembeli' }}</td>
                            <td><strong>{{ format_rupiah($pesanan->total_harga) }}</strong></td>
                            <td>
                                <span class="status-pill {{ in_array($pesanan->status_pesanan, ['selesai', 'dibayar', 'dikirim', 'diproses']) ? 'status-active' : 'status-pending' }}">
                                    {{ str_replace('_', ' ', $pesanan->status_pesanan) }}
                                </span>
                            </td>
                            <td>{{ str_replace('_', ' ', $pesanan->pembayaran->status_pembayaran ?? 'belum_bayar') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data transaksi pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$pesanans" />
    </div>
@endsection
