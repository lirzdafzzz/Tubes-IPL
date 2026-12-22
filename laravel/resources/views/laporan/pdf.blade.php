<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $lingkup === 'platform' ? 'Laporan Penjualan Platform' : 'Laporan Penjualan Toko' }}</title>
    <style>
        @page {
            margin: 28px;
        }

        body {
            color: #202124;
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        h1 {
            color: #173b57;
            font-size: 21px;
            margin: 0 0 6px;
        }

        h2 {
            border-bottom: 1px solid #d8dee4;
            color: #173b57;
            font-size: 14px;
            margin: 22px 0 8px;
            padding-bottom: 5px;
        }

        p {
            margin: 4px 0;
        }

        .muted {
            color: #5f6b76;
        }

        .summary {
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 14px 0;
            width: 100%;
        }

        .summary td {
            background: #f2f6f9;
            border: 1px solid #e1e8ed;
            padding: 10px;
            width: 50%;
        }

        .summary strong {
            display: block;
            font-size: 16px;
            margin-top: 5px;
        }

        table.data {
            border-collapse: collapse;
            width: 100%;
        }

        table.data th,
        table.data td {
            border: 1px solid #d8dee4;
            padding: 7px;
            text-align: left;
        }

        table.data th {
            background: #edf2f6;
        }

        .number {
            text-align: right !important;
        }

        .empty {
            color: #5f6b76;
            text-align: center !important;
        }
    </style>
</head>
<body>
    <h1>Laporan Penjualan</h1>
    <p><strong>Lingkup:</strong> {{ $namaToko ? 'Toko ' . $namaToko : 'Seluruh platform' }}</p>
    <p class="muted">
        Periode: {{ format_tanggal($periodeAwal) }} – {{ format_tanggal($periodeAkhir) }}
    </p>

    <table class="summary">
        <tr>
            <td>Total Transaksi<strong>{{ number_format($laporan['total_transaksi'], 0, ',', '.') }}</strong></td>
            <td>Total Pendapatan<strong>{{ format_rupiah($laporan['total_pendapatan']) }}</strong></td>
        </tr>
    </table>

    <h2>Produk Terlaris</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Produk</th>
                <th class="number">Jumlah Terjual</th>
                <th class="number">Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan['produk_terlaris'] as $produk)
                <tr>
                    <td>{{ $produk->nama_produk }}</td>
                    <td class="number">{{ number_format($produk->jumlah_terjual, 0, ',', '.') }}</td>
                    <td class="number">{{ format_rupiah($produk->total_pendapatan) }}</td>
                </tr>
            @empty
                <tr><td class="empty" colspan="3">Belum ada penjualan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Rekap per Penjual</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Nama Toko</th>
                <th class="number">Total Transaksi</th>
                <th class="number">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan['per_penjual'] as $rekap)
                <tr>
                    <td>{{ $rekap->nama_toko }}</td>
                    <td class="number">{{ number_format($rekap->total_transaksi, 0, ',', '.') }}</td>
                    <td class="number">{{ format_rupiah($rekap->total_pendapatan) }}</td>
                </tr>
            @empty
                <tr><td class="empty" colspan="3">Belum ada penjualan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
