@extends('layouts.app')

@section('title', 'Kelola Produk Penjual - CHO & CO')

@section('content')
@include('penjual.partials.topbar')

<div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
    <div class="card-body">
        <form action="{{ route('penjual.produks.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Cari Produk</label>
                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="form-control form-control-sm"
                    placeholder="Nama, ukuran, atau warna...">
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-semibold">Kategori</label>
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat }}" @selected(($filters['kategori'] ?? '') === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="menunggu" @selected(($filters['status'] ?? '') === 'menunggu')>Menunggu</option>
                    <option value="disetujui" @selected(($filters['status'] ?? '') === 'disetujui')>Disetujui</option>
                    <option value="ditolak" @selected(($filters['status'] ?? '') === 'ditolak')>Ditolak</option>
                    <option value="nonaktif" @selected(($filters['status'] ?? '') === 'nonaktif')>Nonaktif</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-semibold">Kondisi Stok</label>
                <select name="stok_filter" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="tersedia" @selected(($filters['stok_filter'] ?? '') === 'tersedia')>Aman (&gt; 5)</option>
                    <option value="menipis" @selected(($filters['stok_filter'] ?? '') === 'menipis')>Menipis (1-5)</option>
                    <option value="habis" @selected(($filters['stok_filter'] ?? '') === 'habis')>Habis (0)</option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-cho btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('penjual.produks.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 14px;">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0">Daftar Produk Milik Toko ({{ $produks->total() }})</h2>
        <a href="{{ route('penjual.produks.create') }}" class="btn btn-cho btn-sm fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk Baru
        </a>
    </div>

    <div class="card-body p-0">
        @if ($produks->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-box2 display-4 d-block mb-2"></i>
                <h3 class="h6 fw-bold">Belum Ada Produk</h3>
                <p class="small mb-3">Tambahkan produk fashion baru atau ubah filter pencarian Anda.</p>
                <a href="{{ route('penjual.produks.create') }}" class="btn btn-cho btn-sm">
                    + Tambah Produk
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status Moderasi</th>
                            <th style="width: 240px;">Kelola Stok</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produks as $produk)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img
                                            src="{{ $produk->gambar_url }}"
                                            alt="{{ $produk->nama_produk }}"
                                            class="rounded border"
                                            style="width: 52px; height: 64px; object-fit: cover;">
                                        <div>
                                            <div class="fw-semibold">{{ $produk->nama_produk }}</div>
                                            <div class="small text-muted">
                                                Ukuran: {{ $produk->ukuran }} • Warna: {{ $produk->warna }}
                                            </div>
                                            @if ($produk->status === \App\Models\Produk::STATUS_DITOLAK && $produk->alasan_penolakan)
                                                <div class="small text-danger mt-1">
                                                    <i class="bi bi-exclamation-circle-fill me-1"></i>
                                                    <strong>Alasan Ditolak:</strong> {{ $produk->alasan_penolakan }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge text-bg-light border">{{ $produk->kategori }}</span>
                                </td>
                                <td class="fw-semibold">{{ $produk->formatted_harga }}</td>
                                <td>
                                    <span class="badge {{ $produk->status_badge_class }}">
                                        {{ $produk->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <form action="{{ route('penjual.produks.update-stok', $produk) }}" method="POST" class="d-flex align-items-center gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="number"
                                            name="stok"
                                            value="{{ $produk->stok }}"
                                            min="0"
                                            class="form-control form-control-sm"
                                            style="width: 72px;"
                                            aria-label="Stok">
                                        @if (in_array($produk->status, [\App\Models\Produk::STATUS_DISETUJUI, \App\Models\Produk::STATUS_NONAKTIF], true))
                                            <select name="status" class="form-select form-select-sm" style="width: 108px;" aria-label="Status">
                                                <option value="disetujui" @selected($produk->status === 'disetujui')>Disetujui</option>
                                                <option value="nonaktif" @selected($produk->status === 'nonaktif')>Nonaktif</option>
                                            </select>
                                        @endif
                                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Simpan stok">
                                            <i class="bi bi-save"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        @if ($produk->status === \App\Models\Produk::STATUS_DISETUJUI)
                                            <a href="{{ route('katalog.show', $produk) }}" class="btn btn-outline-info" title="Lihat di Katalog">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('penjual.produks.edit', $produk) }}"
                                           class="btn {{ $produk->status === \App\Models\Produk::STATUS_DITOLAK ? 'btn-warning' : 'btn-outline-secondary' }}"
                                           title="{{ $produk->status === \App\Models\Produk::STATUS_DITOLAK ? 'Revisi & Ajukan Ulang' : 'Edit' }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('penjual.produks.destroy', $produk) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($produk->nama_produk) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-start-0" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if ($produks->hasPages())
        <div class="card-footer bg-white py-3 d-flex justify-content-center">
            {{ $produks->links() }}
        </div>
    @endif
</div>
@endsection
