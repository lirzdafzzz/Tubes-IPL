@extends('layouts.admin')

@section('title', 'Moderasi Produk — CHO & CO')
@section('page-title', 'Moderasi Produk')

@push('admin-styles')
<style>
  .mp-wrap {
    max-width: 1180px;
    margin: 0 auto;
    padding: 4px 0 40px;
    color: var(--admin-text);
  }

  /* Alert */
  .mp-alert {
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 16px;
    font-size: 13.5px;
    font-weight: 500;
  }
  .mp-alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
  .mp-alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

  /* Header + Pencarian */
  .mp-header {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-end;
    gap: 16px;
    margin-bottom: 20px;
  }
  .mp-header h1 {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 4px;
  }
  .mp-header p {
    font-size: 13.5px;
    color: var(--admin-muted);
    margin: 0;
  }
  .mp-search-box {
    display: flex;
    align-items: center;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
  }
  .mp-search-box input {
    border: none;
    padding: 9px 14px;
    font-size: 13.5px;
    width: 240px;
    outline: none;
  }
  .mp-search-box button {
    background: #f8fafc;
    border: none;
    border-left: 1px solid #e2e8f0;
    padding: 9px 18px;
    font-size: 13.5px;
    font-weight: 700;
    color: #334155;
    cursor: pointer;
  }
  .mp-search-box button:hover { background: #f1f5f9; }

  /* 3 Kartu Statistik */
  .mp-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
  }
  .mp-stat-card {
    background: #fff;
    border: 1px solid var(--admin-border);
    border-radius: 12px;
    padding: 18px 22px;
  }
  .mp-stat-label { font-size: 12.5px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px; }
  .mp-stat-num { font-size: 26px; font-weight: 800; color: #0f172a; }

  /* Tab Status */
  .mp-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 16px;
  }
  .mp-tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 600;
    border: 1px solid var(--admin-border);
    background: #fff;
    color: #334155;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.15s ease;
  }
  .mp-tab:hover { background: #f8fafc; color: #0f172a; }
  .mp-tab.active {
    background: #fbbf24;
    border-color: #f59e0b;
    color: #0f172a;
  }
  .mp-tab-count {
    background: #f1f5f9;
    color: #0f172a;
    font-size: 11.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
  }
  .mp-tab.active .mp-tab-count { background: #0f172a; color: #fff; }

  /* Tabel */
  .mp-table-card {
    background: #fff;
    border: 1px solid var(--admin-border);
    border-radius: 14px;
    overflow-x: auto;
  }
  .mp-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    min-width: 820px;
  }
  .mp-table thead th {
    background: #f8fafc;
    padding: 13px 20px;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    border-bottom: 1px solid var(--admin-border);
  }
  .mp-table tbody td {
    padding: 18px 20px;
    font-size: 13.5px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
  }
  .mp-table tbody tr:last-child td { border-bottom: none; }
  .mp-table tbody tr:hover { background: #fcfcfd; }

  .mp-product-cell { display: flex; gap: 14px; align-items: flex-start; }
  .mp-thumb {
    width: 64px;
    height: 64px;
    border-radius: 10px;
    background: #f3ece4;
    border: 1px solid #e5e0d8;
    object-fit: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    flex-shrink: 0;
  }
  .mp-product-title { font-size: 14.5px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
  .mp-product-store { font-size: 12.5px; color: var(--admin-muted); margin-bottom: 5px; }
  .mp-product-desc {
    font-size: 12.5px;
    color: var(--admin-muted);
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .mp-alasan-saved {
    margin-top: 8px;
    padding: 7px 10px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 8px;
    font-size: 12px;
    color: #991b1b;
  }

  .mp-detail-list { display: flex; flex-direction: column; gap: 4px; font-size: 13px; white-space: nowrap; }
  .mp-status {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
  }
  .mp-status-menunggu { background: #fde047; color: #713f12; }
  .mp-status-disetujui { background: #d1fae5; color: #065f46; }
  .mp-status-ditolak { background: #fee2e2; color: #991b1b; }

  /* Kolom Aksi */
  .mp-action-box { display: flex; flex-direction: column; gap: 8px; max-width: 260px; }
  .mp-action-box textarea {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 12.5px;
    font-family: inherit;
    resize: vertical;
    min-height: 58px;
    outline: none;
  }
  .mp-action-box textarea:focus { border-color: #dc2626; }
  .mp-btn {
    width: 100%;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: 1px solid transparent;
    transition: all 0.15s ease;
  }
  .mp-btn-approve { background: #15803d; color: #fff; }
  .mp-btn-approve:hover { background: #166534; }
  .mp-btn-reject { background: #fff; color: #dc2626; border-color: #fca5a5; }
  .mp-btn-reject:hover { background: #fef2f2; }
  .mp-empty { text-align: center; padding: 36px 20px; color: var(--admin-muted); }

  .mp-pagination {
    margin-top: 16px;
    display: flex;
    justify-content: flex-end;
  }

  @media (max-width: 900px) {
    .mp-stats { grid-template-columns: 1fr; }
  }
</style>
@endpush

@section('admin-content')
@php
  $activeStatus = $status ?? request('status', 'semua');
  $searchQuery = $search ?? request('q', '');
@endphp

<div class="mp-wrap">
  {{-- Notifikasi Sukses (Setujui / Tolak) --}}
  @if (session('success'))
    <div class="mp-alert mp-alert-success">
      <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
  @endif

  {{-- Notifikasi Error / Gagal --}}
  @if (session('error'))
    <div class="mp-alert mp-alert-error">
      <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
    </div>
  @endif

  {{-- Notifikasi Validasi (misal alasan kurang dari 5 karakter) --}}
  @if ($errors->any())
    <div class="mp-alert mp-alert-error">
      <i class="bi bi-exclamation-circle-fill"></i>
      <ul style="margin: 4px 0 0 18px; padding: 0;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- Header + Pencarian --}}
  <div class="mp-header">
    <div>
      <h1>Moderasi Produk</h1>
      <p>Tinjau produk berstatus <strong>menunggu</strong>. Setujui agar tayang, atau tolak dengan alasan wajib.</p>
    </div>
    <form method="GET" action="{{ url()->current() }}" class="mp-search-box">
      <input type="hidden" name="status" value="{{ $activeStatus }}">
      <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Cari produk atau toko..." />
      <button type="submit">Cari</button>
    </form>
  </div>

  {{-- 3 Kartu Statistik --}}
  <div class="mp-stats">
    <div class="mp-stat-card">
      <div class="mp-stat-label">Menunggu Moderasi</div>
      <div class="mp-stat-num">{{ $totalMenunggu ?? 0 }}</div>
    </div>
    <div class="mp-stat-card">
      <div class="mp-stat-label">Disetujui</div>
      <div class="mp-stat-num">{{ $totalDisetujui ?? 0 }}</div>
    </div>
    <div class="mp-stat-card">
      <div class="mp-stat-label">Ditolak</div>
      <div class="mp-stat-num">{{ $totalDitolak ?? 0 }}</div>
    </div>
  </div>

  {{-- Tab Filter Status --}}
  <div class="mp-tabs">
    <a href="{{ request()->fullUrlWithQuery(['status' => 'menunggu', 'page' => 1]) }}" class="mp-tab {{ $activeStatus === 'menunggu' ? 'active' : '' }}">
      Menunggu <span class="mp-tab-count">{{ $totalMenunggu ?? 0 }}</span>
    </a>
    <a href="{{ request()->fullUrlWithQuery(['status' => 'disetujui', 'page' => 1]) }}" class="mp-tab {{ $activeStatus === 'disetujui' ? 'active' : '' }}">
      Disetujui <span class="mp-tab-count">{{ $totalDisetujui ?? 0 }}</span>
    </a>
    <a href="{{ request()->fullUrlWithQuery(['status' => 'ditolak', 'page' => 1]) }}" class="mp-tab {{ $activeStatus === 'ditolak' ? 'active' : '' }}">
      Ditolak <span class="mp-tab-count">{{ $totalDitolak ?? 0 }}</span>
    </a>
    <a href="{{ request()->fullUrlWithQuery(['status' => 'semua', 'page' => 1]) }}" class="mp-tab {{ $activeStatus === 'semua' ? 'active' : '' }}">
      Semua <span class="mp-tab-count">{{ $totalSemua ?? (($totalMenunggu ?? 0) + ($totalDisetujui ?? 0) + ($totalDitolak ?? 0)) }}</span>
    </a>
  </div>

  {{-- Tabel Produk --}}
  <div class="mp-table-card">
    <table class="mp-table">
      <thead>
        <tr>
          <th style="width: 36%;">Produk & Toko</th>
          <th style="width: 19%;">Detail</th>
          <th style="width: 16%;">Status</th>
          <th style="width: 29%;">Tindakan Moderasi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($produkMenunggu as $produk)
          @php
            $rawStatus = strtolower($produk->status ?? 'menunggu');
            if (in_array($rawStatus, ['disetujui', 'approved', 'active'])) {
                $group = 'disetujui';
                $label = 'Disetujui';
                $badgeClass = 'mp-status-disetujui';
            } elseif (in_array($rawStatus, ['ditolak', 'rejected'])) {
                $group = 'ditolak';
                $label = 'Ditolak';
                $badgeClass = 'mp-status-ditolak';
            } else {
                $group = 'menunggu';
                $label = 'Menunggu Moderasi';
                $badgeClass = 'mp-status-menunggu';
            }
            $id = $produk->id_produk ?? $produk->id;
          @endphp
          <tr>
            <td>
              <div class="mp-product-cell">
                @if (!empty($produk->gambar))
                  <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk ?? $produk->nama }}" class="mp-thumb">
                @else
                  <div class="mp-thumb">🧥</div>
                @endif
                <div>
                  <div class="mp-product-title">{{ $produk->nama_produk ?? $produk->nama ?? '-' }}</div>
                  <div class="mp-product-store">🏪 {{ $produk->penjual->nama_toko ?? $produk->nama_toko ?? '-' }}</div>
                  <div class="mp-product-desc">{{ $produk->deskripsi ?? '-' }}</div>
                  @if (!empty($produk->alasan_penolakan))
                    <div class="mp-alasan-saved"><strong>Alasan penolakan:</strong> {{ $produk->alasan_penolakan }}</div>
                  @endif
                </div>
              </div>
            </td>
            <td>
              <div class="mp-detail-list">
                <div><strong>Kategori:</strong> {{ $produk->kategori->nama_kategori ?? $produk->kategori ?? '-' }}</div>
                <div><strong>Harga:</strong> Rp {{ number_format($produk->harga ?? 0, 0, ',', '.') }}</div>
                <div><strong>Ukuran:</strong> {{ $produk->ukuran ?? '-' }}</div>
                <div><strong>Stok:</strong> {{ $produk->stok ?? 0 }} pcs</div>
              </div>
            </td>
            <td>
              <span class="mp-status {{ $badgeClass }}">{{ $label }}</span>
            </td>
            <td>
              <div class="mp-action-box">
                @if ($group === 'menunggu')
                  <form action="{{ url('/admin/moderasi-produk/' . $id . '/setujui') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="mp-btn mp-btn-approve">✓ Setujui Produk</button>
                  </form>
                  <form action="{{ url('/admin/moderasi-produk/' . $id . '/tolak') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <textarea name="alasan" required minlength="5" placeholder="Tulis alasan penolakan wajib (min. 5 karakter)...">{{ old('alasan') }}</textarea>
                    <button type="submit" class="mp-btn mp-btn-reject" style="margin-top: 6px;">✕ Tolak & Kirim Notifikasi</button>
                  </form>
                @elseif ($group === 'disetujui')
                  <form action="{{ url('/admin/moderasi-produk/' . $id . '/tolak') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <textarea name="alasan" required minlength="5" placeholder="Tulis alasan penarikan produk (min. 5 karakter)...">{{ old('alasan') }}</textarea>
                    <button type="submit" class="mp-btn mp-btn-reject" style="margin-top: 6px;">✕ Tolak & Tarik Produk</button>
                  </form>
                @else
                  <form action="{{ url('/admin/moderasi-produk/' . $id . '/setujui') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="mp-btn mp-btn-approve">✓ Setujui Kembali</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="mp-empty">Tidak ada produk yang cocok.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if (method_exists($produkMenunggu, 'links'))
    <div class="mp-pagination">
      {{ $produkMenunggu->links() }}
    </div>
  @endif
</div>
@endsection