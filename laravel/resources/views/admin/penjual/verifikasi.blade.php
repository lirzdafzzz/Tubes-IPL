@extends('layouts.admin')

@section('title', 'Verifikasi Penjual — CHO&CO')

@section('admin-content')
    <div class="panel-header">
        <div>
            <h1>Verifikasi Penjual</h1>
            <p class="text-muted mb-0">Kelola persetujuan akun toko penjual dari tabel <code>penjuals</code> dan <code>users</code>.</p>
        </div>
    </div>

    <div class="panel-box">
        <div class="panel-header">
            <h3>Penjual Menunggu Verifikasi / Nonaktif ({{ $penjualMenunggu->count() }})</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama Toko</th>
                        <th>Pemilik</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penjualMenunggu as $penjual)
                        <tr>
                            <td><strong>{{ $penjual->nama_toko }}</strong></td>
                            <td>{{ $penjual->user->name ?? '-' }}</td>
                            <td>{{ $penjual->user->email ?? '-' }}</td>
                            <td><span class="status-pill status-pending">Menunggu / Nonaktif</span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <form action="{{ route('admin.penjual.setujui', $penjual) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-sm btn-approve">Setujui</button>
                                    </form>
                                    <form action="{{ route('admin.penjual.tolak', $penjual) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-sm btn-reject">Tolak</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada penjual yang menunggu verifikasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel-box">
        <div class="panel-header">
            <h3>Semua Penjual Terdaftar</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama Toko</th>
                        <th>Pemilik</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semuaPenjual as $penjual)
                        @php $aktif = ($penjual->user->status ?? 'nonaktif') === 'aktif'; @endphp
                        <tr>
                            <td><strong>{{ $penjual->nama_toko }}</strong></td>
                            <td>{{ $penjual->user->name ?? '-' }}</td>
                            <td>{{ $penjual->user->email ?? '-' }}</td>
                            <td>
                                <span class="status-pill {{ $aktif ? 'status-active' : 'status-pending' }}">
                                    {{ $aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    @if (!$aktif)
                                        <form action="{{ route('admin.penjual.setujui', $penjual) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-sm btn-approve">Setujui</button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.penjual.tolak', $penjual) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-sm btn-reject">Nonaktifkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data penjual.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$semuaPenjual" />
    </div>
@endsection
