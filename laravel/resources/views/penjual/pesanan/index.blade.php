@extends('layouts.app')

@section('title', 'Pesanan Toko - CHO & CO')

@section('content')
@include('penjual.partials.topbar', ['isDemoMode' => false])

<section class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h1 class="h5 fw-bold mb-0">Pesanan Toko</h1>
    </div>
    <div class="card-body p-0">
        @if ($pesanans->isEmpty())
            <p class="text-muted text-center p-4 mb-0">Belum ada pesanan untuk toko Anda.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Pesanan</th>
                            <th>Pembeli</th>
                            <th>Produk</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pesanans as $pesanan)
                            <tr>
                                <td class="fw-semibold">#{{ $pesanan->id }}</td>
                                <td>{{ $pesanan->pembeli?->user?->name ?? 'Pembeli' }}</td>
                                <td>{{ $pesanan->detailPesanans->count() }}</td>
                                <td><span class="badge text-bg-secondary">{{ str_replace('_', ' ', $pesanan->status_pesanan) }}</span></td>
                                <td>{{ format_tanggal($pesanan->created_at) }}</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('penjual.pesanan.show', $pesanan) }}">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>

<div class="mt-3">
    <x-pagination :paginator="$pesanans" />
</div>
@endsection
