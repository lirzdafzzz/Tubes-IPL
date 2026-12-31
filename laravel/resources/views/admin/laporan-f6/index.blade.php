@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Laporan Penjualan</h1>
            <p class="text-muted mb-0">Rekap transaksi dengan status dibayar, diproses, dikirim, dan selesai.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.laporan-f6.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="periode_awal" class="form-label">Periode awal</label>
                    <input type="date" id="periode_awal" name="periode_awal" class="form-control"
                           value="{{ $periodeAwal }}">
                </div>
                <div class="col-md-4">
                    <label for="periode_akhir" class="form-label">Periode akhir</label>
                    <input type="date" id="periode_akhir" name="periode_akhir" class="form-control"
                           value="{{ $periodeAkhir }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
                    <a href="{{ route('admin.laporan-f6.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    @if ($periodeAwal && $periodeAkhir)
        <p class="text-muted mb-3">
            Periode: {{ format_tanggal($periodeAwal) }} – {{ format_tanggal($periodeAkhir) }}
        </p>
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a class="btn btn-outline-danger"
               href="{{ route('admin.laporan-f6.pdf', ['periode_awal' => $periodeAwal, 'periode_akhir' => $periodeAkhir]) }}">
                Unduh PDF
            </a>
            <a class="btn btn-outline-success"
               href="{{ route('admin.laporan-f6.csv', ['periode_awal' => $periodeAwal, 'periode_akhir' => $periodeAkhir]) }}">
                Unduh CSV
            </a>
        </div>
    @else
        <p class="text-muted mb-3">Pilih periode untuk membuat laporan.</p>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Total Transaksi</div>
                    <div class="display-6 fw-semibold">{{ number_format($laporan['total_transaksi'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Total Pendapatan</div>
                    <div class="display-6 fw-semibold">{{ format_rupiah($laporan['total_pendapatan']) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Produk Terlaris</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="text-end">Jumlah Terjual</th>
                        <th class="text-end">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan['produk_terlaris'] as $produk)
                        <tr>
                            <td>{{ $produk->nama_produk }}</td>
                            <td class="text-end">{{ number_format($produk->jumlah_terjual, 0, ',', '.') }}</td>
                            <td class="text-end">{{ format_rupiah($produk->total_pendapatan) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada penjualan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Rekap per Penjual</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Toko</th>
                        <th class="text-end">Total Transaksi</th>
                        <th class="text-end">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan['per_penjual'] as $rekap)
                        <tr>
                            <td>{{ $rekap->nama_toko }}</td>
                            <td class="text-end">{{ number_format($rekap->total_transaksi, 0, ',', '.') }}</td>
                            <td class="text-end">{{ format_rupiah($rekap->total_pendapatan) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada penjualan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
