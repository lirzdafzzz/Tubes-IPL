<?php

namespace App\Services;

use App\Events\PesananStatusChanged;
use App\Models\DetailPesanan;
use App\Models\Keranjang;
use App\Models\Pembeli;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function checkout(Pembeli $pembeli, string $alamatPengiriman): Pesanan
    {
        return DB::transaction(function () use ($pembeli, $alamatPengiriman) {
            $keranjang = Keranjang::where('id_pembeli', $pembeli->id)
                ->lockForUpdate()
                ->firstOrFail();

            $items = $keranjang->itemKeranjangs()
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'keranjang' => 'Keranjang masih kosong.',
                ]);
            }

            $produk = Produk::whereIn('id_produk', $items->pluck('id_produk'))
                ->orderBy('id_produk')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_produk');

            $penjualIds = [];
            $totalSen = 0;

            foreach ($items as $item) {
                $product = $produk->get($item->id_produk);

                if (!$product || $product->status !== 'disetujui') {
                    throw ValidationException::withMessages([
                        'stok' => 'Produk tidak lagi tersedia. Silakan periksa keranjang.',
                    ]);
                }

                if ($item->jumlah > $product->stok) {
                    throw ValidationException::withMessages([
                        'stok' => 'Stok produk tidak mencukupi. Silakan periksa keranjang.',
                    ]);
                }

                $penjualIds[$product->id_penjual] = true;
                $hargaSen = (int) round((float) $product->harga * 100);
                $totalSen += $hargaSen * $item->jumlah;
            }

            if (count($penjualIds) !== 1) {
                throw ValidationException::withMessages([
                    'keranjang' => 'Keranjang hanya dapat berisi produk dari satu penjual.',
                ]);
            }

            $pesanan = Pesanan::create([
                'id_pembeli' => $pembeli->id,
                'tanggal_pesan' => now(),
                'status_pesanan' => 'menunggu_pembayaran',
                'total_harga' => number_format($totalSen / 100, 2, '.', ''),
                'alamat_pengiriman' => $alamatPengiriman,
            ]);

            foreach ($items as $item) {
                $product = $produk->get($item->id_produk);

                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id,
                    'id_produk' => $product->id_produk,
                    'jumlah' => $item->jumlah,
                    'harga_satuan' => $product->harga,
                ]);

                $product->decrement('stok', $item->jumlah);
            }

            $keranjang->itemKeranjangs()->delete();

            PesananStatusChanged::dispatch(
                $pesanan,
                null,
                'menunggu_pembayaran',
                ['source' => 'checkout']
            );

            return $pesanan;
        });
    }
}
