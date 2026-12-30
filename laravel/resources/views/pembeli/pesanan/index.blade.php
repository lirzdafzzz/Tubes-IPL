@extends('layouts.app')

@section('title', 'Pesanan Saya - CHO & CO')

@section('content')
<section class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h1 class="h5 fw-bold mb-0">Pesanan Saya</h1>
    </div>
    <div class="card-body p-0">
        @if ($pesanans->isEmpty())
            <p class="text-muted text-center p-4 mb-0">Anda belum memiliki pesanan.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Pesanan</th>
                            <th>Status</th>
                            <th>Nominal</th>
                            <th>Tanggal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pesanans as $pesanan)
                            <tr>
                                <td class="fw-semibold">#{{ $pesanan->id }}</td>
                                <td><span class="badge text-bg-secondary">{{ str_replace('_', ' ', $pesanan->status_pesanan) }}</span></td>
                                <td>{{ format_rupiah($pesanan->total_harga) }}</td>
                                <td>{{ format_tanggal($pesanan->created_at) }}</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('pembeli.pesanan.show', $pesanan) }}">Detail</a>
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
