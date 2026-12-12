@extends('layouts.app')

@section('title', 'Kelola User - Dashboard Admin')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Kelola Pengguna</h1>
            <p class="text-muted mb-0">Cari, filter, ubah data, atur jabatan admin, aktifkan/nonaktifkan, atau hapus akun.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
        </a>
    </div>

    {{-- FORM PENCARIAN & FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label for="q" class="form-label small fw-semibold">Cari Nama atau Email</label>
                    <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="Contoh: Rina atau pembeli@demo.test">
                </div>

                <div class="col-6 col-md-3">
                    <label for="role" class="form-label small fw-semibold">Filter Role</label>
                    <select id="role" name="role" class="form-select">
                        <option value="">Semua Role</option>
                        <option value="pembeli" {{ $role === 'pembeli' ? 'selected' : '' }}>Pembeli</option>
                        <option value="penjual" {{ $role === 'penjual' ? 'selected' : '' }}>Penjual</option>
                        <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label for="status" class="form-label small fw-semibold">Filter Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                    @if ($search !== '' || $role !== '' || $status !== '')
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL PENGGUNA --}}
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama &amp; Email</th>
                        <th>Role</th>
                        <th>Jabatan Admin</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        @php
                            $isSelf = auth()->id() === $item->id;
                        @endphp
                        <tr>
                            <td class="text-muted small">{{ $item->id }}</td>
                            <td>
                                <div class="fw-semibold">
                                    {{ $item->name }}
                                    @if ($isSelf)
                                        <span class="badge text-bg-info text-dark ms-1">Akun Anda</span>
                                    @endif
                                </div>
                                <div class="small text-muted">{{ $item->email }}</div>
                            </td>
                            <td>
                                <span class="badge text-bg-light border text-capitalize">{{ $item->role }}</span>
                            </td>
                            <td class="small">
                                @if ($item->role === 'admin')
                                    {{ $item->admin->jabatan ?? 'Belum diatur' }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $item->status === 'aktif' ? 'text-bg-success' : 'text-bg-secondary' }} text-capitalize">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                    <a href="{{ route('admin.users.edit', $item) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil-square"></i> Ubah
                                    </a>

                                    @if (!$isSelf)
                                        <form action="{{ route('admin.users.toggle-status', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $item->status === 'aktif' ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                                {{ $item->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#globalConfirmModal"
                                            data-confirm-action="{{ route('admin.users.destroy', $item) }}"
                                            data-confirm-method="DELETE"
                                            data-confirm-title="Hapus Pengguna"
                                            data-confirm-message="Apakah Anda yakin ingin menghapus akun {{ $item->name }} ({{ $item->email }})? Tindakan ini tidak dapat dibatalkan."
                                            data-confirm-btn="Ya, Hapus"
                                            data-confirm-btn-class="btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                Tidak ada pengguna yang cocok dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body border-top">
            <x-pagination :paginator="$users" />
        </div>
    </div>
@endsection
