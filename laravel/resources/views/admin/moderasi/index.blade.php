@extends('layouts.app')

@section('title', 'Moderasi Produk Admin - CHO & CO')

@section('content')
<div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; border: 1px solid #e7d9ca !important;">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge text-bg-dark mb-1">Panel Moderasi Admin</span>
            <h1 class="h4 fw-bold mb-0">Antrean Moderasi Produk Penjual</h1>
            <p class="text-muted small mb-0">
                Tinjau produk baru atau hasil revisi penjual. Setujui agar tampil di katalog, atau tolak dengan alasan wajib.
            </p>
        </div>

        <form action="{{ route('admin.moderasi.index') }}" method="GET" class="d-flex gap-2">
            <input type="hidden" name="status" value="{{ $statusFilter }}">
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                class="form-control form-control-sm"
                placeholder="Cari produk atau toko...">
            <button type="submit" class="btn btn-cho btn-sm">Cari</button>
        </form>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger shadow-sm">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Gagal memproses moderasi:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- TAB STATUS ANTREAN -->
<ul class="nav nav-pills mb-4 gap-2">
    <li class="nav-item">
        <a class="nav-link {{ $statusFilter === 'menunggu' ? 'active bg-warning text-dark fw-semibold' : 'bg-white border text-dark' }}"
           href="{{ route('admin.moderasi.index', ['status' => 'menunggu']) }}">
            Menunggu <span class="badge text-bg-dark ms-1">{{ $counts['menunggu'] }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $statusFilter === 'disetujui' ? 'active bg-success fw-semibold' : 'bg-white border text-dark' }}"
           href="{{ route('admin.moderasi.index', ['status' => 'disetujui']) }}">
            Disetujui <span class="badge text-bg-light text-dark ms-1">{{ $counts['disetujui'] }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $statusFilter === 'ditolak' ? 'active bg-danger fw-semibold' : 'bg-white border text-dark' }}"
           href="{{ route('admin.moderasi.index', ['status' => 'ditolak']) }}">
            Ditolak <span class="badge text-bg-light text-dark ms-1">{{ $counts['ditolak'] }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $statusFilter === 'semua' ? 'active bg-secondary fw-semibold' : 'bg-white border text-dark' }}"
           href="{{ route('admin.moderasi.index', ['status' => 'semua']) }}">
            Semua <span class="badge text-bg-light text-dark ms-1">{{ $counts['semua'] }}</span>
        </a>
    </li>
</ul>

<div class="card border-0 shadow-sm" style="border-radius: 14px;">
    <div class="card-body p-0">
        @if ($produks->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-check2-circle display-4 text-success d-block mb-2"></i>
                <h2 class="h6 fw-bold">Tidak Ada Produk pada Antrean Ini</h2>
                <p class="small mb-0">Semua produk pada filter status <strong>{{ $statusFilter }}</strong> sudah ditangani.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Produk &amp; Toko</th>
                            <th>Detail</th>
                            <th>Status</th>
                            <th style="width: 340px;">Tindakan Moderasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produks as $produk)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-start gap-3">
                                        <img
                                            src="{{ $produk->gambar_url }}"
                                            alt="{{ $produk->nama_produk }}"
                                            class="rounded border"
                                            style="width: 58px; height: 72px; object-fit: cover;">
                                        <div>
                                            <div class="fw-bold">{{ $produk->nama_produk }}</div>
                                            <div class="small text-muted mb-1">
                                                <i class="bi bi-shop me-1"></i>{{ $produk->penjual->nama_toko ?? '-' }}
                                            </div>
                                            <div class="small text-secondary">{{ \Illuminate\Support\Str::limit($produk->deskripsi, 90) }}</div>
                                            @if ($produk->alasan_penolakan)
                                                <div class="small text-danger mt-1">
                                                    <strong>Alasan sebelumnya:</strong> {{ $produk->alasan_penolakan }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="small">
                                    <div><strong>Kategori:</strong> {{ $produk->kategori }}</div>
                                    <div><strong>Harga:</strong> {{ $produk->formatted_harga }}</div>
                                    <div><strong>Ukuran:</strong> {{ $produk->ukuran }}</div>
                                    <div><strong>Stok:</strong> {{ $produk->stok }} pcs</div>
                                </td>
                                <td>
                                    <span class="badge {{ $produk->status_badge_class }}">{{ $produk->status_label }}</span>
                                    @if ($produk->moderated_at)
                                        <div class="small text-muted mt-1">{{ $produk->moderated_at->format('d M Y H:i') }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="vstack gap-2">
                                        @if ($produk->status !== \App\Models\Produk::STATUS_DISETUJUI)
                                            <form action="{{ route('admin.moderasi.approve', $produk) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success w-100 fw-semibold">
                                                    <i class="bi bi-check-circle me-1"></i> Setujui Produk
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.moderasi.reject', $produk) }}" method="POST" class="d-flex flex-column gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <textarea
                                                name="alasan_penolakan"
                                                rows="2"
                                                class="form-control form-control-sm"
                                                placeholder="Tulis alasan penolakan wajib (min. 5 karakter)..."
                                                required></textarea>
                                            <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">
                                                <i class="bi bi-x-circle me-1"></i> Tolak &amp; Kirim Notifikasi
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
