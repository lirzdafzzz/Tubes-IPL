@extends('layouts.app')

@section('title', 'Dashboard Penjual - CHO&CO')

@push('styles')
<style>
    .seller-dashboard {
        max-width: 1200px;
        margin: 32px auto;
        padding: 0 24px;
    }

    .seller-dashboard h1 {
        margin-bottom: 8px;
        color: #2e6f9e;
    }

    .seller-dashboard-welcome {
        margin-bottom: 24px;
        color: #5b5149;
    }

    .seller-dashboard-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }

    .seller-dashboard-card {
        padding: 20px;
        border: 1px solid #e5e5e5;
        border-radius: 12px;
        background: #fff;
    }

    .seller-dashboard-card h2 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #5b5149;
    }

    .seller-dashboard-card p {
        margin: 0;
        color: #2e6f9e;
        font-size: 24px;
        font-weight: 700;
    }

    /* Notifikasi Produk Ditolak */
    .seller-notif-box {
        padding: 18px 20px;
        border: 1px solid #fecaca;
        border-radius: 12px;
        background: #fef2f2;
        color: #991b1b;
    }

    .seller-notif-box h3 {
        margin: 0 0 12px;
        font-size: 16px;
        font-weight: 700;
    }

    .seller-notif-item {
        padding: 12px 14px;
        background: #fff;
        border: 1px solid #fecaca;
        border-radius: 8px;
        margin-bottom: 10px;
        font-size: 13.5px;
    }

    .seller-notif-item:last-child {
        margin-bottom: 0;
    }

    @media (max-width: 800px) {
        .seller-dashboard-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 480px) {
        .seller-dashboard-cards {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $penjual = auth()->user()->penjual;
    $namaToko = $penjual ? $penjual->nama_toko : 'Nama toko belum diatur';

    $produkPenjual = $penjual
        ? \App\Models\Produk::where('id_penjual', $penjual->id_penjual ?? $penjual->id)->get()
        : collect();

    $totalProduk = $produkPenjual->count();
    $stokMenipis = $produkPenjual->where('stok', '<=', 5)->count();
    $produkDitolak = $produkPenjual->filter(fn ($p) => strtolower($p->status ?? '') === 'ditolak');
@endphp

<main class="seller-dashboard">
    <h1>Dashboard Penjual</h1>
    <p class="seller-dashboard-welcome">Selamat datang, {{ $namaToko }}</p>

    <div class="seller-dashboard-cards">
        <section class="seller-dashboard-card">
            <h2>Total Produk</h2>
            <p>{{ $totalProduk }}</p>
        </section>
        <section class="seller-dashboard-card">
            <h2>Pesanan Masuk</h2>
            <p>0</p>
        </section>
        <section class="seller-dashboard-card">
            <h2>Pendapatan</h2>
            <p>Rp 0</p>
        </section>
        <section class="seller-dashboard-card">
            <h2>Stok Menipis</h2>
            <p>{{ $stokMenipis }}</p>
        </section>
    </div>

    @if ($produkDitolak->isNotEmpty())
        <section class="seller-notif-box">
            <h3>Notifikasi: Produk Ditolak Admin ({{ $produkDitolak->count() }})</h3>
            @foreach ($produkDitolak as $produk)
                <div class="seller-notif-item">
                    <strong>{{ $produk->nama_produk }}</strong><br>
                    <span>Alasan penolakan: {{ $produk->alasan_penolakan ?: 'Tidak ada alasan yang dicantumkan.' }}</span>
                </div>
            @endforeach
        </section>
    @endif
</main>
@endsection