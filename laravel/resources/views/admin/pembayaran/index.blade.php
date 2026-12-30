@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran | CHO & CO')

@section('admin-content')
    <div class="panel-header">
        <div>
            <h1>Verifikasi Pembayaran</h1>
            <p class="text-muted mb-0">Pembayaran yang menunggu verifikasi Admin.</p>
        </div>
        <span class="badge rounded-pill text-bg-warning">{{ $pembayarans->total() }} menunggu</span>
    </div>

    @include('components.alert')

    <div class="panel-box">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Pesanan</th>
                        <th>Pembeli</th>
                        <th>Nominal</th>
                        <th>Metode</th>
                        <th>Tanggal Bayar</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembayarans as $pembayaran)
                        <tr>
                            <td>#{{ $pembayaran->pesanan?->id ?? $pembayaran->id_pesanan }}</td>
                            <td>{{ $pembayaran->pesanan?->pembeli?->user?->name ?? 'Pembeli tidak tersedia' }}</td>
                            <td>{{ format_rupiah($pembayaran->pesanan?->total_harga) }}</td>
                            <td>{{ strtoupper(str_replace('_', ' ', $pembayaran->metode_pembayaran)) }}</td>
                            <td>
                                {{ $pembayaran->tanggal_bayar
                                    ? format_tanggal($pembayaran->tanggal_bayar) . ' ' . $pembayaran->tanggal_bayar->format('H:i')
                                    : '-' }}
                            </td>
                            <td class="text-end">
                                <a
                                    class="btn btn-sm btn-outline-primary"
                                    href="{{ route('admin.pembayaran.show', $pembayaran) }}">
                                    Tinjau
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Tidak ada pembayaran yang menunggu verifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$pembayarans" />
    </div>
@endsection
