<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Pembeli;
use App\Models\Produk;
use App\Models\Keranjang;
use App\Models\Pembeli;
use App\Services\CheckoutService;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout.
     */
    public function index()
    {
        $pembeli = Pembeli::where('id_user', Auth::id())
            ->firstOrFail();

        $keranjang = Keranjang::firstOrCreate(
            ['id_pembeli' => $pembeli->id],
            ['tanggal_dibuat' => now()]
        );
        $keranjang->load('itemKeranjangs.produk');

        if ($keranjang->itemKeranjangs->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $total = $keranjang->itemKeranjangs->sum('subtotal');

        $alamat = $pembeli->alamat_pengiriman;

        return view('cart.checkout', compact(
            'pembeli',
            'keranjang',
            'total',
            'alamat'
        ));
    }

    /**
     * Memproses checkout dan membuat pesanan.
     */
    public function proses(CheckoutRequest $request, CheckoutService $checkoutService)
    {
        $pembeli = Pembeli::where('id_user', Auth::id())
            ->firstOrFail();

        $items = $keranjang->itemKeranjangs()
            ->with('produk')
            ->lockForUpdate()
            ->get();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'keranjang' => 'Keranjang masih kosong.',
            ]);
        }

        $total = 0;

        foreach ($items as $item) {
            $produk = $item->produk;

            if (
                !$produk ||
                $produk->status !== Produk::STATUS_DISETUJUI ||
                $item->jumlah > $produk->stok
            ) {
                throw ValidationException::withMessages([
                    'stok' => 'Stok atau ketersediaan produk berubah. Silakan periksa keranjang.',
                ]);
            }

            $total += $produk->harga * $item->jumlah;
        }

        $pesanan = Pesanan::create([
            'id_pembeli' => $pembeli->id,
            'tanggal_pesan' => now(),
            'status_pesanan' => 'pending',
            'total_harga' => $total,
            'alamat_pengiriman' => $request->alamat_pengiriman,
        ]);
    }
    $total += $produk->harga * $item->jumlah;
}

$pesanan = Pesanan::create([
    'id_pembeli' => $pembeli->id,
    'tanggal_pesan' => now(),
    'status_pesanan' => 'pending',
    'total_harga' => $total,
    'alamat_pengiriman' => $request->alamat_pengiriman,
]);

foreach ($items as $item) {
    DetailPesanan::create([
        'id_pesanan' => $pesanan->id,
        'id_produk' => $item->id_produk,
        'jumlah' => $item->jumlah,
        'harga_satuan' => $item->produk->harga,
    ]);

    // Tambahan: kurangi stok produk
    $item->produk->decrement('stok', $item->jumlah);
}
    }
}