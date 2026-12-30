@extends('layouts.admin')

@section('title', 'Detail Pembayaran | CHO & CO')

@section('admin-content')
    <div class="panel-header">
        <div>
            <h1>Detail Pembayaran #{{ $pembayaran->id }}</h1>
            <p class="text-muted mb-0">Pesanan #{{ $pembayaran->id_pesanan }}</p>
        </div>
        <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-outline-secondary">Kembali ke antrean</a>
    </div>

    @include('components.alert')

    <div class="panel-box mb-4">
        <h2 class="h5 mb-3">Informasi pesanan dan pembeli</h2>
        <dl class="row mb-0">
            <dt class="col-sm-4">Pembeli</dt>
            <dd class="col-sm-8">{{ $pembayaran->pesanan?->pembeli?->user?->name ?? 'Pembeli tidak tersedia' }}</dd>
            <dt class="col-sm-4">Email</dt>
            <dd class="col-sm-8">{{ $pembayaran->pesanan?->pembeli?->user?->email ?? '-' }}</dd>
            <dt class="col-sm-4">Nominal</dt>
            <dd class="col-sm-8">{{ format_rupiah($pembayaran->pesanan?->total_harga) }}</dd>
            <dt class="col-sm-4">Status pesanan</dt>
            <dd class="col-sm-8">{{ str_replace('_', ' ', $pembayaran->pesanan?->status_pesanan ?? '-') }}</dd>
            <dt class="col-sm-4">Alamat pengiriman</dt>
            <dd class="col-sm-8">{{ $pembayaran->pesanan?->alamat_pengiriman ?? '-' }}</dd>
        </dl>
    </div>

    <div class="panel-box mb-4">
        <h2 class="h5 mb-3">Informasi pembayaran</h2>
        <dl class="row mb-0">
            <dt class="col-sm-4">Metode</dt>
            <dd class="col-sm-8">{{ strtoupper(str_replace('_', ' ', $pembayaran->metode_pembayaran)) }}</dd>
            <dt class="col-sm-4">Status pembayaran</dt>
            <dd class="col-sm-8">{{ str_replace('_', ' ', $pembayaran->status_pembayaran) }}</dd>
            <dt class="col-sm-4">Tanggal bayar</dt>
            <dd class="col-sm-8">
                {{ $pembayaran->tanggal_bayar
                    ? format_tanggal($pembayaran->tanggal_bayar) . ' ' . $pembayaran->tanggal_bayar->format('H:i')
                    : '-' }}
            </dd>
            <dt class="col-sm-4">Bukti pembayaran</dt>
            <dd class="col-sm-8">
                @if ($pembayaran->bukti_bayar)
                    <a href="{{ route('admin.pembayaran.bukti', $pembayaran) }}">Unduh bukti secara privat</a>
                @else
                    Tidak ada bukti yang tersimpan.
                @endif
            </dd>
        </dl>
    </div>

    @if ($pembayaran->alasan_tolak)
        <div class="alert alert-warning">
            Alasan penolakan sebelumnya: {{ $pembayaran->alasan_tolak }}
        </div>
    @endif

    @if (
        $pembayaran->status_pembayaran === 'menunggu_verifikasi'
        && $pembayaran->pesanan?->status_pesanan === 'menunggu_pembayaran'
    )
        <div class="panel-box">
            <h2 class="h5 mb-3">Keputusan verifikasi</h2>
            <div class="d-flex flex-wrap gap-3 mb-4">
                <form action="{{ route('admin.pembayaran.approve', $pembayaran) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success" type="submit">Setujui pembayaran</button>
                </form>
            </div>

            <form action="{{ route('admin.pembayaran.reject', $pembayaran) }}" method="POST">
                @csrf
                @method('PATCH')
                <label for="alasan_tolak" class="form-label fw-semibold">Alasan penolakan</label>
                <textarea
                    class="form-control mb-2"
                    id="alasan_tolak"
                    name="alasan_tolak"
                    rows="3"
                    maxlength="255"
                    required>{{ old('alasan_tolak') }}</textarea>
                @error('alasan_tolak')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror
                <button class="btn btn-danger" type="submit">Tolak pembayaran</button>
            </form>
        </div>
    @endif
@endsection
