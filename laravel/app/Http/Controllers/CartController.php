<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pembeli;
use App\Models\Produk;
use App\Models\Keranjang;
use App\Models\ItemKeranjang;

class CartController extends Controller
{
    /**
     * Mengambil keranjang milik pembeli yang sedang login.
     */
    private function getKeranjang()
    {
        $pembeli = Pembeli::where('id_user', Auth::id())
            ->firstOrFail();

        return Keranjang::firstOrCreate(
            ['id_pembeli' => $pembeli->id],
            ['tanggal_dibuat' => now()]
        );
    }

    /**
     * Menampilkan isi keranjang.
     */
    public function index()
    {
        $keranjang = $this->getKeranjang();

        $keranjang->load('itemKeranjangs.produk');

        $total = $keranjang->itemKeranjangs->sum('subtotal');

        return view('cart.index', compact(
            'keranjang',
            'total'
        ));
    }

    /**
 * Menambahkan produk ke keranjang.
 */
public function tambah(Request $request, $id_produk)
{
    $request->validate([
        'jumlah' => 'required|integer|min:1',
    ]);

    $produk = Produk::where('id_produk', $id_produk)
        ->where('status', Produk::STATUS_DISETUJUI)
        ->firstOrFail();

    $keranjang = $this->getKeranjang();

    $jumlah = (int) $request->jumlah;

    $item = ItemKeranjang::where('id_keranjang', $keranjang->id)
        ->where('id_produk', $produk->id_produk)
        ->first();

    $jumlahBaru = $jumlah + ($item ? $item->jumlah : 0);

    if ($jumlahBaru > $produk->stok) {
        return back()->with('error', 'Stok produk tidak mencukupi.');
    }

    $subtotal = $produk->harga * $jumlahBaru;

    if ($item) {
        $item->update([
            'jumlah' => $jumlahBaru,
            'subtotal' => $subtotal,
        ]);
    } else {
        ItemKeranjang::create([
            'id_keranjang' => $keranjang->id,
            'id_produk' => $produk->id_produk,
            'jumlah' => $jumlah,
            'subtotal' => $produk->harga * $jumlah,
        ]);
    }

    return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
}

/**
 * Mengubah jumlah produk di keranjang.
 */
public function update(Request $request, $id)
{
    $request->validate([
        'jumlah' => 'required|integer|min:1',
    ]);

    $keranjang = $this->getKeranjang();

    $item = ItemKeranjang::where('id', $id)
        ->where('id_keranjang', $keranjang->id)
        ->firstOrFail();

    $produk = $item->produk;

    $jumlah = (int) $request->jumlah;

    if ($jumlah > $produk->stok) {
        return back()->with('error', 'Stok produk tidak mencukupi.');
    }

    $item->update([
        'jumlah' => $jumlah,
        'subtotal' => $produk->harga * $jumlah,
    ]);

    return back()->with('success', 'Jumlah produk berhasil diperbarui.');
}

/**
 * Menghapus produk dari keranjang.
 */
public function hapus($id)
{
    $keranjang = $this->getKeranjang();

    $item = ItemKeranjang::where('id', $id)
        ->where('id_keranjang', $keranjang->id)
        ->firstOrFail();

    $item->delete();

    return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
}
}