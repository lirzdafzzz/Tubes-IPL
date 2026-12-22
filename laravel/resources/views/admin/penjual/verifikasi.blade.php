@extends('layouts.admin')

@section('title', 'Verifikasi Penjual — CHO & CO')
@section('page-title', 'Verifikasi Penjual')

@push('admin-styles')
<style>
  .vp-wrap {
    max-width: 1180px;
    margin: 0 auto;
    padding: 4px 0 40px;
    color: var(--admin-text);
  }
  .vp-alert {
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 16px;
    font-size: 13.5px;
    font-weight: 500;
  }
  .vp-alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
  .vp-alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

  .vp-header {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-end;
    gap: 16px;
    margin-bottom: 20px;
  }
  .vp-header h1 { font-size: 26px; font-weight: 800; color: #0f172a; margin: 0 0 4px; }
  .vp-header p { font-size: 13.5px; color: var(--admin-muted); margin: 0; }
  .vp-search-box {
    display: flex;
    align-items: center;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
  }
  .vp-search-box input { border: none; padding: 9px 14px; font-size: 13.5px; width: 240px; outline: none; }
  .vp-search-box button {
    background: #f8fafc;
    border: none;
    border-left: 1px solid #e2e8f0;
    padding: 9px 18px;
    font-size: 13.5px;
    font-weight: 700;
    color: #334155;
    cursor: pointer;
  }
  .vp-search-box button:hover { background: #f1f5f9; }

  .vp-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
  }
  .vp-stat-card {
    background: #fff;
    border: 1px solid var(--admin-border);
    border-radius: 12px;
    padding: 18px 22px;
  }
  .vp-stat-label { font-size: 12.5px; font-weight: 600; color: var(--admin-muted); margin-bottom: 6px; }
  .vp-stat-num { font-size: 26px; font-weight: 800; color: #0f172a; }

  .vp-tabs { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 16px; }
  .vp-tab {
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
    text-decoration: none;
  }
  .vp-tab:hover { background: #f8fafc; color: #0f172a; }
  .vp-tab.active { background: #fbbf24; border-color: #f59e0b; color: #0f172a; }
  .vp-tab-count { background: #f1f5f9; color: #0f172a; font-size: 11.5px; font-weight: 700; padding: 2px 8px; border-radius: 999px; }
  .vp-tab.active .vp-tab-count { background: #0f172a; color: #fff; }

  .vp-table-card {
    background: #fff;
    border: 1px solid var(--admin-border);
    border-radius: 14px;
    overflow-x: auto;
  }
  .vp-table { width: 100%; border-collapse: collapse; text-align: left; min-width: 820px; }
  .vp-table thead th {
    background: #f8fafc;
    padding: 13px 20px;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    border-bottom: 1px solid var(--admin-border);
  }
  .vp-table tbody td {
    padding: 18px 20px;
    font-size: 13.5px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
  }
  .vp-table tbody tr:last-child td { border-bottom: none; }
  .vp-store-cell { display: flex; gap: 14px; align-items: flex-start; }
  .vp-thumb {
    width: 56px;
    height: 56px;
    border-radius: 10px;
    background: #f3ece4;
    border: 1px solid #e5e0d8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    flex-shrink: 0;
  }
  .vp-store-title { font-size: 14.5px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
  .vp-store-owner { font-size: 12.5px; color: var(--admin-muted); margin-bottom: 5px; }
  .vp-store-desc { font-size: 12.5px; color: var(--admin-muted); line-height: 1.4; }
  .vp-detail-list { display: flex; flex-direction: column; gap: 4px; font-size: 13px; white-space: nowrap; }

  .vp-status { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
  .vp-status-menunggu { background: #fde047; color: #713f12; }
  .vp-status-aktif { background: #d1fae5; color: #065f46; }

  .vp-action-box { display: flex; flex-direction: column; gap: 8px; max-width: 240px; }
  .vp-btn {
    width: 100%;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: 1px solid transparent;
  }
  .vp-btn-approve { background: #15803d; color: #fff; }
  .vp-btn-approve:hover { background: #166534; }
  .vp-btn-reject { background: #fff; color: #dc2626; border-color: #fca5a5; }
  .vp-btn-reject:hover { background: #fef2f2; }
  .vp-empty { text-align: center; padding: 36px 20px; color: var(--admin-muted); }
  .vp-pagination { margin-top: 16px; display: flex; justify-content: flex-end; }
  @media (max-width: 900px) { .vp-stats { grid-template-columns: 1fr; } }
</style>
@endpush

@section('admin-content')
@php
  $activeStatus = $status ?? request('status', 'semua');
  $searchQuery = $search ?? request('q', '');
  $listPenjual = $penjuals ?? $semuaPenjual ?? collect();
@endphp

<div class="vp-wrap">
  @if (session('success'))
    <div class="vp-alert vp-alert-success">{{ session('success') }}</div>
  @endif

  @if (session('error'))
    <div class="vp-alert vp-alert-error">{{ session('error') }}</div>
  @endif

  @if ($errors->any())
    <div class="vp-alert vp-alert-error">
      <ul style="margin: 0 0 0 18px; padding: 0;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="vp-header">
    <div>
      <h1>Verifikasi Penjual</h1>
      <p>Tinjau pendaftaran toko penjual. Setujui untuk mengaktifkan akun toko, atau tolak / nonaktifkan.</p>
    </div>
    <form method="GET" action="{{ url()->current() }}" class="vp-search-box">
      <input type="hidden" name="status" value="{{ $activeStatus }}">
      <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Cari nama toko atau pemilik..." />
      <button type="submit">Cari</button>
    </form>
  </div>

  <div class="vp-stats">
    <div class="vp-stat-card">
      <div class="vp-stat-label">Menunggu / Nonaktif</div>
      <div class="vp-stat-num">{{ $totalMenunggu ?? 0 }}</div>
    </div>
    <div class="vp-stat-card">
      <div class="vp-stat-label">Aktif / Disetujui</div>
      <div class="vp-stat-num">{{ $totalAktif ?? 0 }}</div>
    </div>
    <div class="vp-stat-card">
      <div class="vp-stat-label">Total Penjual</div>
      <div class="vp-stat-num">{{ $totalSemua ?? (($totalMenunggu ?? 0) + ($totalAktif ?? 0)) }}</div>
    </div>
  </div>

  <div class="vp-tabs">
    <a href="{{ request()->fullUrlWithQuery(['status' => 'menunggu', 'page' => 1]) }}" class="vp-tab {{ in_array($activeStatus, ['menunggu', 'nonaktif']) ? 'active' : '' }}">
      Menunggu / Nonaktif <span class="vp-tab-count">{{ $totalMenunggu ?? 0 }}</span>
    </a>
    <a href="{{ request()->fullUrlWithQuery(['status' => 'aktif', 'page' => 1]) }}" class="vp-tab {{ $activeStatus === 'aktif' ? 'active' : '' }}">
      Aktif <span class="vp-tab-count">{{ $totalAktif ?? 0 }}</span>
    </a>
    <a href="{{ request()->fullUrlWithQuery(['status' => 'semua', 'page' => 1]) }}" class="vp-tab {{ $activeStatus === 'semua' ? 'active' : '' }}">
      Semua <span class="vp-tab-count">{{ $totalSemua ?? (($totalMenunggu ?? 0) + ($totalAktif ?? 0)) }}</span>
    </a>
  </div>

  <div class="vp-table-card">
    <table class="vp-table">
      <thead>
        <tr>
          <th style="width: 36%;">Toko & Pemilik</th>
          <th style="width: 22%;">Informasi Akun</th>
          <th style="width: 16%;">Status</th>
          <th style="width: 26%;">Tindakan Verifikasi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($listPenjual as $penjual)
          @php
            $userStatus = strtolower($penjual->user->status ?? 'nonaktif');
            $isAktif = $userStatus === 'aktif';
            $id = $penjual->id;
          @endphp
          <tr>
            <td>
              <div class="vp-store-cell">
                <div class="vp-thumb">🏪</div>
                <div>
                  <div class="vp-store-title">{{ $penjual->nama_toko ?? '-' }}</div>
                  <div class="vp-store-owner">👤 {{ $penjual->user->name ?? '-' }}</div>
                  <div class="vp-store-desc">{{ $penjual->deskripsi_toko ?? 'Tidak ada deskripsi toko.' }}</div>
                </div>
              </div>
            </td>
            <td>
              <div class="vp-detail-list">
                <div><strong>Email:</strong> {{ $penjual->user->email ?? '-' }}</div>
                <div><strong>Produk:</strong> {{ method_exists($penjual, 'produks') ? $penjual->produks->count() : 0 }} item</div>
              </div>
            </td>
            <td>
              @if ($isAktif)
                <span class="vp-status vp-status-aktif">Aktif / Disetujui</span>
              @else
                <span class="vp-status vp-status-menunggu">Menunggu / Nonaktif</span>
              @endif
            </td>
            <td>
              <div class="vp-action-box">
                @if (!$isAktif)
                  <form action="{{ route('admin.penjual.setujui', $id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="vp-btn vp-btn-approve">✓ Setujui Penjual</button>
                  </form>
                  <form action="{{ route('admin.penjual.tolak', $id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="vp-btn vp-btn-reject">✕ Tolak Penjual</button>
                  </form>
                @else
                  <form action="{{ route('admin.penjual.tolak', $id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="vp-btn vp-btn-reject">✕ Nonaktifkan Penjual</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="vp-empty">Tidak ada data penjual yang cocok.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if (method_exists($listPenjual, 'links'))
    <div class="vp-pagination">
      {{ $listPenjual->links() }}
    </div>
  @endif
</div>
@endsection