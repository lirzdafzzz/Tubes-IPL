<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pembeli;
use App\Models\Produk;
use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout.
     */
    public function index()
    {
        $pembeli = Pembeli::where('id_user', Auth::id())
            ->firstOrFail();

        $keranjang = Keranjang::where('id_pembeli', $pembeli->id)
            ->with('itemKeranjangs.produk')
            ->firstOrFail();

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
public function proses(Request $request)
{
    $request->validate([
        'alamat_pengiriman' => 'required|string|max:1000',
    ]);

    $pembeli = Pembeli::where('id_user', Auth::id())
        ->firstOrFail();

    $pesanan = DB::transaction(function () use ($request, $pembeli) {

        $keranjang = Keranjang::where('id_pembeli', $pembeli->id)
            ->lockForUpdate()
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

        foreach ($items as $item) {
            DetailPesanan::create([
                'id_pesanan' => $pesanan->id,
                'id_produk' => $item->id_produk,
                'jumlah' => $item->jumlah,
                'harga_satuan' => $item->produk->harga,
            ]);
        }

        $keranjang->itemKeranjangs()->delete();

        return $pesanan;
    });

    return redirect()->route('cart.index')
        ->with('success', 'Checkout berhasil! Pesanan #' . $pesanan->id . ' berhasil dibuat.');
}
}