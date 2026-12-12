@extends('layouts.admin')

@section('title', 'Moderasi Produk — CHO&CO')

@section('admin-content')
    <div class="panel-header">
        <div>
            <h1>Moderasi Produk</h1>
            <p class="text-muted mb-0">Setujui atau tolak produk baru yang berstatus <code>menunggu</code>.</p>
        </div>
    </div>

    <div class="kpi-grid" style="grid-template-columns: repeat(3, 1fr);">
        <div class="kpi-card">
            <span>Menunggu Moderasi</span>
            <h2>{{ number_format($totalMenunggu) }}</h2>
        </div>
        <div class="kpi-card">
            <span>Disetujui</span>
            <h2>{{ number_format($totalDisetujui) }}</h2>
        </div>
        <div class="kpi-card">
            <span>Ditolak</span>
            <h2>{{ number_format($totalDitolak) }}</h2>
        </div>
    </div>

    <div class="panel-box">
        <div class="panel-header">
            <h3>Daftar Produk Menunggu Moderasi</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Penjual</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produkMenunggu as $produk)
                        <tr>
                            <td><strong>{{ $produk->nama_produk }}</strong></td>
                            <td>{{ $produk->penjual->nama_toko ?? '-' }}</td>
                            <td>{{ $produk->kategori }}</td>
                            <td>{{ format_rupiah($produk->harga) }}</td>
                            <td>{{ $produk->stok }}</td>
                            <td><span class="status-pill status-pending">{{ $produk->status }}</span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <form action="{{ route('admin.produk.setujui', $produk) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-sm btn-approve">Setujui</button>
                                    </form>
                                    <form action="{{ route('admin.produk.tolak', $produk) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-sm btn-reject">Tolak</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada produk yang menunggu moderasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$produkMenunggu" />
    </div>
@endsection
