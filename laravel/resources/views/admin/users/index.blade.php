@extends('layouts.admin')

@section('title', 'Kelola Pengguna — CHO & CO')
@section('page-title', 'Kelola Pengguna')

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

  .vp-filters-row {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
  }
  .vp-tabs { display: flex; flex-wrap: wrap; gap: 10px; }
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
  .vp-tab-pill {
    display: inline-flex;
    align-items: center;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 600;
    border: 1px solid var(--admin-border);
    background: #fff;
    color: #475569;
    text-decoration: none;
  }
  .vp-tab-pill:hover { background: #f8fafc; color: #0f172a; }
  .vp-tab-pill.active { background: #0f172a; border-color: #0f172a; color: #fff; }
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
    padding: 16px 20px;
    font-size: 13.5px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
  }
  .vp-table tbody tr:last-child td { border-bottom: none; }
  .vp-store-cell { display: flex; gap: 14px; align-items: center; }
  .vp-thumb {
    width: 44px;
    height: 44px;
    border-radius: 999px;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 800;
    flex-shrink: 0;
  }
  .vp-store-title { font-size: 14.5px; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
  .vp-store-owner { font-size: 12.5px; color: var(--admin-muted); }

  .vp-status { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
  .vp-status-menunggu { background: #fde047; color: #713f12; }
  .vp-status-aktif { background: #d1fae5; color: #065f46; }
  .vp-role-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    background: #f1f5f9;
    color: #334155;
    border: 1px solid #e2e8f0;
    text-transform: capitalize;
  }

  .vp-action-group { display: flex; flex-wrap: wrap; gap: 6px; justify-content: flex-end; }
  .vp-btn-sm {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    border: 1px solid transparent;
    text-decoration: none;
    white-space: nowrap;
  }
  .vp-btn-edit { background: #fff; color: #0f172a; border-color: #cbd5e1; }
  .vp-btn-edit:hover { background: #f8fafc; }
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
  $totalAktif    = $users->getCollection()->where('status', 'aktif')->count();
  $totalNonaktif = $users->getCollection()->where('status', 'nonaktif')->count();
  $totalSemua    = $users->total();
@endphp

<div class="vp-wrap">
  @if (session('success'))
    <div class="vp-alert vp-alert-success">{{ session('success') }}</div>
  @endif

  @if (session('error'))
    <div class="vp-alert vp-alert-error">{{ session('error') }}</div>
  @endif

  <div class="vp-header">
    <div>
      <h1>Kelola Pengguna</h1>
      <p>Tinjau, cari, ubah data, atur jabatan admin, aktifkan/nonaktifkan, atau hapus akun pengguna.</p>
    </div>
    <form action="{{ route('admin.users.index') }}" method="GET" class="vp-search-box">
      @if ($role !== '')
        <input type="hidden" name="role" value="{{ $role }}">
      @endif
      @if ($status !== '')
        <input type="hidden" name="status" value="{{ $status }}">
      @endif
      <input type="text" id="q" name="q" value="{{ $search }}" placeholder="Cari nama atau email..." />
      <button type="submit">Cari</button>
    </form>
  </div>

  @if ($search !== '')
    <div style="margin-top: -10px; margin-bottom: 16px;">
      <a href="{{ route('admin.users.index', array_filter(['role' => $role, 'status' => $status])) }}" style="font-size: 12.5px; color: var(--admin-muted); text-decoration: none;">
        ✕ Hapus pencarian "{{ $search }}"
      </a>
    </div>
  @endif

  <div class="vp-stats">
    <div class="vp-stat-card">
      <div class="vp-stat-label">Nonaktif (Halaman Ini)</div>
      <div class="vp-stat-num">{{ $totalNonaktif }}</div>
    </div>
    <div class="vp-stat-card">
      <div class="vp-stat-label">Aktif (Halaman Ini)</div>
      <div class="vp-stat-num">{{ $totalAktif }}</div>
    </div>
    <div class="vp-stat-card">
      <div class="vp-stat-label">Total Pengguna</div>
      <div class="vp-stat-num">{{ $totalSemua }}</div>
    </div>
  </div>

  <div class="vp-filters-row">
    <div class="vp-tabs">
      @php
        $roleTabs = [
          ''        => 'Semua Role',
          'pembeli' => 'Pembeli',
          'penjual' => 'Penjual',
          'admin'   => 'Admin',
        ];
      @endphp
      @foreach ($roleTabs as $key => $label)
        @php $isActive = ($role === $key); @endphp
        <a href="{{ route('admin.users.index', array_filter(['q' => $search, 'role' => $key, 'status' => $status])) }}"
           class="vp-tab {{ $isActive ? 'active' : '' }}">
          {{ $label }}
          @if ($key === '')
            <span class="vp-tab-count">{{ $totalSemua }}</span>
          @endif
        </a>
      @endforeach
    </div>

    <div class="vp-tabs">
      @php
        $statusTabs = [
          ''         => 'Semua Status',
          'aktif'    => 'Aktif',
          'nonaktif' => 'Nonaktif',
        ];
      @endphp
      @foreach ($statusTabs as $key => $label)
        @php $isActive = ($status === $key); @endphp
        <a href="{{ route('admin.users.index', array_filter(['q' => $search, 'role' => $role, 'status' => $key])) }}"
           class="vp-tab-pill {{ $isActive ? 'active' : '' }}">
          {{ $label }}
        </a>
      @endforeach
    </div>
  </div>

  <div class="vp-table-card">
    <table class="vp-table">
      <thead>
        <tr>
          <th style="width: 60px;">#</th>
          <th style="width: 30%;">Nama & Email</th>
          <th style="width: 12%;">Role</th>
          <th style="width: 16%;">Jabatan Admin</th>
          <th style="width: 12%;">Status</th>
          <th style="width: 24%; text-align: right;">Tindakan</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($users as $item)
          @php
            $isSelf = auth()->id() === $item->id;
          @endphp
          <tr>
            <td style="color: var(--admin-muted); font-size: 12.5px;">{{ $item->id }}</td>
            <td>
              <div class="vp-store-cell">
                <div class="vp-thumb">{{ strtoupper(substr($item->name, 0, 1)) }}</div>
                <div>
                  <div class="vp-store-title">
                    {{ $item->name }}
                    @if ($isSelf)
                      <span style="font-size: 11px; background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 999px; margin-left: 4px; font-weight: 600;">Akun Anda</span>
                    @endif
                  </div>
                  <div class="vp-store-owner">{{ $item->email }}</div>
                </div>
              </div>
            </td>
            <td>
              <span class="vp-role-badge">{{ $item->role }}</span>
            </td>
            <td style="font-size: 13px;">
              @if ($item->role === 'admin')
                <span style="font-weight: 600; color: #0f172a;">{{ $item->admin->jabatan ?? 'Belum diatur' }}</span>
              @else
                <span style="color: var(--admin-muted);">-</span>
              @endif
            </td>
            <td>
              @if ($item->status === 'aktif')
                <span class="vp-status vp-status-aktif">Aktif</span>
              @else
                <span class="vp-status vp-status-menunggu">Nonaktif</span>
              @endif
            </td>
            <td>
              <div class="vp-action-group">
                <a href="{{ route('admin.users.edit', $item) }}" class="vp-btn-sm vp-btn-edit">Ubah</a>

                @if (!$isSelf)
                  <form action="{{ route('admin.users.toggle-status', $item) }}" method="POST" style="margin: 0;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="vp-btn-sm {{ $item->status === 'aktif' ? 'vp-btn-reject' : 'vp-btn-approve' }}">
                      {{ $item->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                  </form>

                  <button
                    type="button"
                    class="vp-btn-sm vp-btn-reject"
                    data-bs-toggle="modal"
                    data-bs-target="#globalConfirmModal"
                    data-confirm-action="{{ route('admin.users.destroy', $item) }}"
                    data-confirm-method="DELETE"
                    data-confirm-title="Hapus Pengguna"
                    data-confirm-message="Apakah Anda yakin ingin menghapus akun {{ $item->name }} ({{ $item->email }})? Tindakan ini tidak dapat dibatalkan."
                    data-confirm-btn="Ya, Hapus"
                    data-confirm-btn-class="btn-danger">
                    Hapus
                  </button>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="vp-empty">Tidak ada pengguna yang cocok dengan filter pencarian.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="vp-pagination">
    <x-pagination :paginator="$users" />
  </div>
</div>
@endsection