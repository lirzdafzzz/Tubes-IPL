@extends('layouts.admin')

@section('title', 'Kelola Pengguna — CHO&CO')

@section('admin-content')
    <div class="panel-header">
        <div>
            <h1>Kelola Pengguna</h1>
            <p class="text-muted mb-0">Daftar pengguna dari tabel <code>users</code> beserta profil pembeli dan penjual.</p>
        </div>
    </div>

    <div class="panel-box">
        <form action="{{ route('admin.pengguna.index') }}" method="GET" class="admin-filter-form">
            <input type="text" name="q" value="{{ $search }}" class="admin-input" placeholder="Cari nama atau email..." style="min-width: 240px;">
            <select name="role" class="admin-input">
                <option value="">Semua Role</option>
                <option value="pembeli" {{ $role === 'pembeli' ? 'selected' : '' }}>Pembeli</option>
                <option value="penjual" {{ $role === 'penjual' ? 'selected' : '' }}>Penjual</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            <select name="status" class="admin-input">
                <option value="">Semua Status</option>
                <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit" class="btn-sm">Cari / Filter</button>
            @if ($search !== '' || $role !== '' || $status !== '')
                <a href="{{ route('admin.pengguna.index') }}" class="btn-sm">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Detail Profil</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        @php $isSelf = auth()->id() === $item->id; @endphp
                        <tr>
                            <td>
                                <strong>{{ $item->name }}</strong>
                                @if ($isSelf)
                                    <span class="status-pill status-pending">Anda</span>
                                @endif
                            </td>
                            <td>{{ $item->email }}</td>
                            <td class="text-capitalize">{{ $item->role }}</td>
                            <td>
                                @if ($item->role === 'penjual')
                                    Toko: {{ $item->penjual->nama_toko ?? '-' }}
                                @elseif ($item->role === 'pembeli')
                                    {{ \Illuminate\Support\Str::limit($item->pembeli->alamat_pengiriman ?? '-', 35) }}
                                @else
                                    Jabatan: {{ $item->admin->jabatan ?? 'Admin' }}
                                @endif
                            </td>
                            <td>
                                <span class="status-pill {{ $item->status === 'aktif' ? 'status-active' : 'status-rejected' }} text-capitalize">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('admin.users.edit', $item) }}" class="btn-sm">Ubah</a>
                                    @if (!$isSelf)
                                        <form action="{{ route('admin.pengguna.toggle-status', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-sm">
                                                {{ $item->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada pengguna ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$users" />
    </div>
@endsection
