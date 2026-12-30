@extends('layouts.admin')

@section('title', 'Kategori & Banner — CHO&CO')

@section('admin-content')
    <div class="panel-header">
        <div>
            <h1>Kategori &amp; Banner</h1>
            <p class="text-muted mb-0">Kelola kategori produk dari database <code>tb_produk</code> serta pratinjau banner beranda.</p>
        </div>
    </div>

    <div class="panel-box">
        <div class="panel-header">
            <h3>Tambah Kategori Baru</h3>
        </div>
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="admin-filter-form mb-0">
            @csrf
            <input type="text" name="nama" class="admin-input" placeholder="Contoh: Sepatu atau Tas" required style="min-width: 260px;">
            <button type="submit" class="btn-sm btn-approve">+ Tambah Kategori</button>
        </form>
        @error('nama')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div class="panel-box">
        <div class="panel-header">
            <h3>Daftar Kategori Aktif</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Jumlah Produk di Database</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoris as $kategori)
                        <tr>
                            <td><strong>{{ $kategori['nama'] }}</strong></td>
                            <td>{{ number_format($kategori['total_produk']) }} produk</td>
                            <td>
                                <form action="{{ route('admin.kategori.destroy', ['kategori' => $kategori['nama']]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-reject">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Belum ada kategori tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel-box">
        <div class="panel-header">
            <h3>Banner Beranda Aktif</h3>
            <a href="{{ route('home') }}" class="btn-sm">Lihat Beranda</a>
        </div>
        <p class="mb-0 text-muted">Banner utama saat ini: <strong>NEW &amp; NOW — Koleksi Terbaru 2026</strong> (sesuai ketentuan PRD banner statis).</p>
    </div>
@endsection
