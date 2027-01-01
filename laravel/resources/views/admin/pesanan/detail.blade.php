@extends('layouts.admin')

@section('title', 'Detail Pesanan — CHO&CO')
@section('page-title', 'Detail Pesanan')

@section('admin-content')
    @php
        $statusRaw = strtolower((string) $pesanan->status_pesanan);
        $statusClass = match (true) {
            in_array($statusRaw, ['selesai', 'completed', 'diterima', 'dikirim', 'lunas'], true) => 'status-active',
            in_array($statusRaw, ['dibatalkan', 'batal', 'ditolak', 'gagal', 'cancelled'], true) => 'status-rejected',
            default => 'status-pending',
        };
    @endphp

    <div class="panel-box">
        <div class="panel-header">
            <div>
                <h2 style="font-size: 18px; font-weight: 700; margin: 0 0 4px;">
                    Detail Pesanan #{{ $pesanan->id }}
                </h2>
                <p style="font-size: 13px; color: var(--admin-muted); margin: 0;">
                    Informasi lengkap pesanan dan rincian produk yang dibeli.
                </p>
            </div>
            <a href="{{ route('admin.pesanan.index') }}" class="btn-sm">
                &larr; Kembali ke Daftar Pesanan
            </a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; padding-top: 6px;">
            <div>
                <div style="font-size: 11.5px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">
                    ID Pesanan
                </div>
                <div style="font-weight: 700;">#{{ $pesanan->id }}</div>
            </div>

            <div>
                <div style="font-size: 11.5px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">
                    Nama Pembeli
                </div>
                <div style="font-weight: 600;">{{ $pesanan->pembeli?->user?->name ?? '-' }}</div>
            </div>

            <div>
                <div style="font-size: 11.5px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">
                    Tanggal Pesan
                </div>
                <div>
                    {{ $pesanan->tanggal_pesan ? \Carbon\Carbon::parse($pesanan->tanggal_pesan)->format('d M Y, H:i') : '-' }}
                </div>
            </div>

            <div>
                <div style="font-size: 11.5px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">
                    Status Pesanan
                </div>
                <div>
                    <span class="status-pill {{ $statusClass }}">
                        {{ ucfirst($pesanan->status_pesanan) }}
                    </span>
                </div>
            </div>

            <div style="grid-column: 1 / -1;">
                <div style="font-size: 11.5px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">
                    Alamat Pengiriman
                </div>
                <div>{{ $pesanan->alamat_pengiriman ?? '-' }}</div>
            </div>

            <div>
                <div style="font-size: 11.5px; color: var(--admin-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 4px;">
                    Total Harga
                </div>
                <div style="font-size: 16px; font-weight: 800;">
                    Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    <div class="panel-box">
        <div class="panel-header">
            <h3 style="font-size: 16px; font-weight: 700; margin: 0;">Detail Produk</h3>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Ukuran</th>
                    <th>Warna</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanan->detailPesanans as $detail)
                    @php
                        $subtotal = (float) $detail->jumlah * (float) $detail->harga_satuan;
                    @endphp
                    <tr>
                        <td style="font-weight: 600;">{{ $detail->produk?->nama_produk ?? 'Produk tidak tersedia' }}</td>
                        <td>{{ $detail->produk?->ukuran ?? '-' }}</td>
                        <td>{{ $detail->produk?->warna ?? '-' }}</td>
                        <td>{{ $detail->jumlah }}</td>
                        <td>Rp {{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}</td>
                        <td style="font-weight: 600;">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 24px; color: var(--admin-muted);">
                            Tidak ada detail produk pada pesanan ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
