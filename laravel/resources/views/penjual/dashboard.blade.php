@extends('layouts.app')

@section('title', 'Dashboard Penjual - CHO & CO')

@section('content')
@include('penjual.partials.topbar')

<!-- RINGKASAN PRODUK (KPI CARDS) -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body">
                <div class="small text-muted fw-semibold mb-1">Total Produk</div>
                <div class="h2 fw-bold mb-1">{{ $ringkasan['total_produk'] }}</div>
                <div class="small text-success">
                    <i class="bi bi-check-circle me-1"></i>{{ $ringkasan['produk_aktif'] }} aktif
                    @if ($ringkasan['produk_nonaktif'] > 0)
                        <span class="text-muted">• {{ $ringkasan['produk_nonaktif'] }} nonaktif</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body">
                <div class="small text-muted fw-semibold mb-1">Total Unit Stok</div>
                <div class="h2 fw-bold mb-1">{{ number_format($ringkasan['total_stok'], 0, ',', '.') }}</div>
                <div class="small text-muted">Seluruh produk di toko Anda</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body">
                <div class="small text-muted fw-semibold mb-1">Stok Perlu Perhatian</div>
                <div class="h2 fw-bold mb-1 text-warning">{{ $ringkasan['stok_menipis'] + $ringkasan['stok_habis'] }}</div>
                <div class="small text-muted">
                    {{ $ringkasan['stok_menipis'] }} menipis (&le; 5) •
                    <span class="text-danger fw-semibold">{{ $ringkasan['stok_habis'] }} habis</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body">
                <div class="small text-muted fw-semibold mb-1">Estimasi Nilai Stok</div>
                <div class="h4 fw-bold mb-1 text-primary">
                    Rp {{ number_format($ringkasan['nilai_inventaris'], 0, ',', '.') }}
                </div>
                <div class="small text-muted">Akumulasi harga &times; stok</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- PRODUK STOK MENIPIS / NONAKTIF -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">
                    <i class="bi bi-exclamation-triangle text-warning me-1"></i>
                    Produk Perlu Kelola Stok / Status
                </h2>
                <a href="{{ route('penjual.produks.index') }}" class="small text-decoration-none fw-semibold">
                    Lihat Semua Produk &rarr;
                </a>
            </div>
            <div class="card-body p-0">
                @if ($produkPerluPerhatian->isEmpty())
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-check2-all fs-3 text-success d-block mb-1"></i>
                        Semua produk Anda aktif dan memiliki stok aman (&gt; 5 unit).
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th style="width: 240px;">Update Cepat Stok &amp; Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produkPerluPerhatian as $produk)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $produk->nama_produk }}</div>
                                            <div class="small text-muted">{{ $produk->formatted_harga }}</div>
                                        </td>
                                        <td><span class="badge text-bg-light border">{{ $produk->kategori }}</span></td>
                                        <td>
                                            <form action="{{ route('penjual.produks.update-stok', $produk) }}" method="POST" class="d-flex gap-1 align-items-center">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="stok" value="{{ $produk->stok }}" min="0"
                                                       class="form-control form-control-sm" style="width: 72px;" aria-label="Stok">
                                                <select name="status" class="form-select form-select-sm" style="width: 96px;" aria-label="Status">
                                                    <option value="active" @selected($produk->status === 'active')>Aktif</option>
                                                    <option value="inactive" @selected($produk->status !== 'active')>Nonaktif</option>
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Simpan">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('penjual.produks.edit', $produk) }}" class="btn btn-sm btn-outline-secondary">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- RINGKASAN PER KATEGORI & PRODUK TERBARU -->
    <div class="col-lg-4 vstack gap-4">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3">
                <h2 class="h6 fw-bold mb-0">
                    <i class="bi bi-pie-chart me-1 text-primary"></i> Ringkasan per Kategori
                </h2>
            </div>
            <div class="card-body">
                @if ($kategoriRingkasan->isEmpty())
                    <p class="text-muted small mb-0">Belum ada data kategori produk.</p>
                @else
                    <div class="vstack gap-2">
                        @foreach ($kategoriRingkasan as $kat)
                            <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light">
                                <div>
                                    <span class="fw-semibold">{{ $kat->kategori }}</span>
                                    <span class="small text-muted ms-1">({{ $kat->jumlah_produk }} produk)</span>
                                </div>
                                <span class="badge text-bg-secondary">{{ $kat->total_stok }} stok</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3">
                <h2 class="h6 fw-bold mb-0">
                    <i class="bi bi-clock-history me-1 text-success"></i> Produk Terbaru Ditambahkan
                </h2>
            </div>
            <div class="card-body">
                @if ($produkTerbaru->isEmpty())
                    <p class="text-muted small mb-0">Belum ada produk. Mulai tambahkan produk pertama Anda.</p>
                @else
                    <div class="vstack gap-2">
                        @foreach ($produkTerbaru as $item)
                            <div class="d-flex align-items-center justify-content-between gap-2 pb-2 border-bottom">
                                <div class="text-truncate">
                                    <div class="small fw-semibold text-truncate">{{ $item->nama_produk }}</div>
                                    <div class="small text-muted">
                                        {{ $item->formatted_harga }} • Stok: {{ $item->stok }}
                                    </div>
                                </div>
                                <a href="{{ route('penjual.produks.edit', $item) }}" class="btn btn-sm btn-light border">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
