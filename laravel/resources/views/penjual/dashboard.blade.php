@extends('layouts.app')

@section('title', 'Dashboard Penjual - CHO & CO')

@section('content')
@include('penjual.partials.topbar')

<!-- STATISTIK UTAMA DASHBOARD PENJUAL -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body">
                <div class="small text-muted fw-semibold mb-1">
                    <i class="bi bi-box-seam me-1 text-primary"></i>Jumlah Produk
                </div>
                <div class="h2 fw-bold mb-1">{{ $ringkasan['total_produk'] }}</div>
                <div class="small text-muted">
                    <span class="text-success fw-semibold">{{ $ringkasan['produk_disetujui'] }} disetujui</span> •
                    <span class="text-warning fw-semibold">{{ $ringkasan['produk_menunggu'] }} menunggu</span>
                    @if ($ringkasan['produk_ditolak'] > 0)
                        • <span class="text-danger fw-semibold">{{ $ringkasan['produk_ditolak'] }} ditolak</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body">
                <div class="small text-muted fw-semibold mb-1">
                    <i class="bi bi-exclamation-triangle me-1 text-warning"></i>Stok Menipis (&le; 5)
                </div>
                <div class="h2 fw-bold mb-1 text-warning">{{ $ringkasan['stok_menipis_total'] }}</div>
                <div class="small text-muted">
                    {{ $ringkasan['stok_menipis'] }} menipis •
                    <span class="text-danger fw-semibold">{{ $ringkasan['stok_habis'] }} habis</span>
                    (Total: {{ number_format($ringkasan['total_stok'], 0, ',', '.') }} unit)
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body">
                <div class="small text-muted fw-semibold mb-1">
                    <i class="bi bi-bag-check me-1 text-info"></i>Pesanan Masuk
                </div>
                <div class="h2 fw-bold mb-1 text-dark">{{ number_format($ringkasan['pesanan_masuk'], 0, ',', '.') }}</div>
                <div class="small text-muted">Pesanan aktif untuk produk toko Anda</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body">
                <div class="small text-muted fw-semibold mb-1">
                    <i class="bi bi-cash-stack me-1 text-success"></i>Pendapatan
                </div>
                <div class="h4 fw-bold mb-1 text-success">
                    Rp {{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}
                </div>
                <div class="small text-muted">Total penjualan produk toko</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- PRODUK PERLU PERHATIAN (STOK <= 5 ATAU DITOLAK ADMIN) -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">
                    <i class="bi bi-exclamation-triangle text-warning me-1"></i>
                    Produk Perlu Perhatian (Stok &le; 5 / Ditolak Admin)
                </h2>
                <a href="{{ route('penjual.produks.index') }}" class="small text-decoration-none fw-semibold">
                    Kelola Semua Produk &rarr;
                </a>
            </div>
            <div class="card-body p-0">
                @if ($produkPerluPerhatian->isEmpty())
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-check2-all fs-3 text-success d-block mb-1"></i>
                        Semua produk Anda memiliki stok aman (&gt; 5 unit) dan tidak ada yang ditolak Admin.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Produk</th>
                                    <th>Status</th>
                                    <th style="width: 190px;">Update Stok</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produkPerluPerhatian as $produk)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $produk->nama_produk }}</div>
                                            <div class="small text-muted">{{ $produk->kategori }} • {{ $produk->formatted_harga }}</div>
                                            @if ($produk->status === \App\Models\Produk::STATUS_DITOLAK && $produk->alasan_penolakan)
                                                <div class="small text-danger mt-1">
                                                    <strong>Ditolak:</strong> {{ $produk->alasan_penolakan }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $produk->status_badge_class }}">{{ $produk->status_label }}</span>
                                        </td>
                                        <td>
                                            <form action="{{ route('penjual.produks.update-stok', $produk) }}" method="POST" class="d-flex gap-1 align-items-center">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="stok" value="{{ $produk->stok }}" min="0"
                                                       class="form-control form-control-sm" style="width: 72px;" aria-label="Stok">
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Simpan stok">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('penjual.produks.edit', $produk) }}"
                                               class="btn btn-sm {{ $produk->status === \App\Models\Produk::STATUS_DITOLAK ? 'btn-warning fw-semibold' : 'btn-outline-secondary' }}">
                                                {{ $produk->status === \App\Models\Produk::STATUS_DITOLAK ? 'Revisi' : 'Edit' }}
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

    <!-- NOTIFIKASI MODERASI & RINGKASAN KATEGORI -->
    <div class="col-lg-4 vstack gap-4">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">
                    <i class="bi bi-bell me-1 text-warning"></i> Notifikasi Moderasi
                </h2>
                @php
                    $unreadCount = $notifikasis->where('status_baca', false)->count();
                @endphp
                @if ($unreadCount > 0)
                    <span class="badge text-bg-danger">{{ $unreadCount }} baru</span>
                @endif
            </div>
            <div class="card-body">
                @if ($notifikasis->isEmpty())
                    <p class="text-muted small mb-0">Belum ada notifikasi moderasi dari Admin.</p>
                @else
                    <div class="vstack gap-2">
                        @foreach ($notifikasis as $notif)
                            <div class="p-2 rounded border {{ $notif->status_baca ? 'bg-white' : 'bg-warning-subtle border-warning' }}">
                                <div class="small mb-1">{{ $notif->isi_pesan }}</div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted" style="font-size: 11px;">
                                        {{ ($notif->tanggal_kirim ?? $notif->created_at)?->format('d M Y H:i') }}
                                    </span>
                                    @if (! $notif->status_baca)
                                        <form action="{{ route('penjual.notifikasis.read', $notif) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none" style="font-size: 11px;">
                                                Tandai dibaca
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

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
    </div>
</div>
@endsection
