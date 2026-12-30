<?php

namespace App\Services;

use App\Events\PesananStatusChanged;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use LogicException;

class ExpireUnpaidPesananService
{
    public function expireOverdue(): int
    {
        $cutoff = now()->subHours(24);
        $expiredCount = 0;

        Pesanan::query()
            ->where('status_pesanan', 'menunggu_pembayaran')
            ->where('tanggal_pesan', '<=', $cutoff)
            ->chunkById(100, function ($orders) use ($cutoff, &$expiredCount) {
                foreach ($orders as $order) {
                    if ($this->expireOrder($order->id, $cutoff)) {
                        $expiredCount++;
                    }
                }
            });

        return $expiredCount;
    }

    private function expireOrder(int $pesananId, $cutoff): bool
    {
        return DB::transaction(function () use ($pesananId, $cutoff) {
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->find($pesananId);

            if (
                $pesanan === null
                || $pesanan->status_pesanan !== 'menunggu_pembayaran'
                || $pesanan->tanggal_pesan->greaterThan($cutoff)
                || $this->hasProtectedPayment($pesanan->id)
            ) {
                return false;
            }

            $details = DetailPesanan::query()
                ->where('id_pesanan', $pesanan->id)
                ->orderBy('id_produk')
                ->get();
            $productIds = $details->pluck('id_produk')->unique()->values();
            $products = Produk::query()
                ->whereIn('id_produk', $productIds)
                ->orderBy('id_produk')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_produk');

            if ($products->count() !== $productIds->count()) {
                throw new LogicException("Produk untuk pesanan #{$pesanan->id} tidak lengkap.");
            }

            $pesanan->update(['status_pesanan' => 'kadaluarsa']);

            foreach ($details as $detail) {
                $products->get($detail->id_produk)->increment('stok', $detail->jumlah);
            }

            PesananStatusChanged::dispatch(
                $pesanan,
                'menunggu_pembayaran',
                'kadaluarsa',
                ['source' => 'scheduler']
            );

            return true;
        }, 3);
    }

    private function hasProtectedPayment(int $pesananId): bool
    {
        $pembayaran = Pembayaran::query()
            ->where('id_pesanan', $pesananId)
            ->first();

        if ($pembayaran === null) {
            return false;
        }

        return in_array($pembayaran->status_pembayaran, [
            'menunggu_verifikasi',
            'valid',
        ], true) || $pembayaran->bukti_bayar !== null;
    }
}
