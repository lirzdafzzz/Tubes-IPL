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
@endphp

<main class="seller-dashboard">
    <h1>Dashboard Penjual</h1>
    <p class="seller-dashboard-welcome">Selamat datang, {{ $namaToko }}</p>

    <div class="seller-dashboard-cards">
        <section class="seller-dashboard-card">
            <h2>Total Produk</h2>
            <p>0</p>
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
            <p>0</p>
        </section>
    </div>
</main>
@endsection
