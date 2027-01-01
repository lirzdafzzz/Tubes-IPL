@extends('layouts.admin')

@section('title', 'Kelola Pesanan — CHO&CO')
@section('page-title', 'Kelola Pesanan')

@section('admin-content')
    <div class="panel-box">
        <div class="panel-header">
            <div>
                <h2 style="font-size: 18px; font-weight: 700; margin: 0 0 4px;">Daftar Pesanan</h2>
                <p style="font-size: 13px; color: var(--admin-muted); margin: 0;">
                    Pantau pesanan pembeli, status transaksi, dan detail item pesanan.
                </p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.pesanan.index') }}" class="admin-filter-form">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari ID pesanan atau nama pembeli..."
                class="admin-input"
                style="min-width: 240px;"
            >

            <select name="status" class="admin-input">
                <option value="">Semua Status</option>
                @foreach ($statusList as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-sm">Filter</button>

            @if (request()->filled('search') || request()->filled('status'))
                <a href="{{ route('admin.pesanan.index') }}" class="btn-sm">Reset</a>
            @endif
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Pembeli</th>
                    <th>Tanggal</th>
                    <th>Total Item</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $pesanan)
                    @php
                        $statusRaw = strtolower((string) $pesanan->status_pesanan);
                        $statusClass = match (true) {
                            in_array($statusRaw, ['selesai', 'completed', 'diterima', 'dikirim', 'lunas'], true) => 'status-active',
                            in_array($statusRaw, ['dibatalkan', 'batal', 'ditolak', 'gagal', 'cancelled'], true) => 'status-rejected',
                            default => 'status-pending',
                        };
                    @endphp
                    <tr>
                        <td>#{{ $pesanan->id }}</td>
                        <td>{{ $pesanan->pembeli?->user?->name ?? '-' }}</td>
                        <td>
                            {{ $pesanan->tanggal_pesan ? \Carbon\Carbon::parse($pesanan->tanggal_pesan)->format('d M Y, H:i') : '-' }}
                        </td>
                        <td>{{ $pesanan->detailPesanans->sum('jumlah') }} item</td>
                        <td>Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="status-pill {{ $statusClass }}">
                                {{ ucfirst($pesanan->status_pesanan) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.pesanan.show', $pesanan) }}" class="btn-sm">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 28px; color: var(--admin-muted);">
                            Belum ada data pesanan yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($pesanans->hasPages())
            <div style="margin-top: 16px; display: flex; justify-content: flex-end;">
                {{ $pesanans->links() }}
            </div>
        @endif
    </div>
@endsection
