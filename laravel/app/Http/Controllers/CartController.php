<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\Pembeli;
use App\Models\ItemKeranjang;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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
        $jumlah = $request->integer('jumlah');

        DB::transaction(function () use ($keranjang, $produk, $jumlah) {
            $keranjang = Keranjang::whereKey($keranjang->id)
                ->lockForUpdate()
                ->firstOrFail();

            $produk = Produk::whereKey($produk->id_produk)
                ->lockForUpdate()
                ->firstOrFail();

            if ($produk->status !== 'disetujui') {
                abort(404);
            }

            $item = ItemKeranjang::where('id_keranjang', $keranjang->id)
                ->where('id_produk', $produk->id_produk)
                ->lockForUpdate()
                ->first();

            $hasOtherSeller = $keranjang->itemKeranjangs()
                ->whereHas('produk', function ($query) use ($produk) {
                    $query->where('id_penjual', '!=', $produk->id_penjual);
                })
                ->exists();

            if ($hasOtherSeller) {
                throw ValidationException::withMessages([
                    'id_produk' => 'Keranjang hanya dapat berisi produk dari satu penjual.',
                ]);
            }

            $jumlahBaru = $jumlah + ($item ? $item->jumlah : 0);

            if ($jumlahBaru > $produk->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok produk tidak mencukupi.',
                ]);
            }

            if ($item) {
                $item->update([
                    'jumlah' => $jumlahBaru,
                    'subtotal' => number_format((float) $produk->harga * $jumlahBaru, 2, '.', ''),
                ]);
            } else {
                ItemKeranjang::create([
                    'id_keranjang' => $keranjang->id,
                    'id_produk' => $produk->id_produk,
                    'jumlah' => $jumlah,
                    'subtotal' => number_format((float) $produk->harga * $jumlah, 2, '.', ''),
                ]);
            }
        });

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');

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

    }

    /**
     * Mengubah jumlah produk di keranjang.
     */
    public function update(UpdateCartItemRequest $request, $id)
    {
        $keranjang = $this->getKeranjang();

        $item = ItemKeranjang::where('id', $id)
            ->where('id_keranjang', $keranjang->id)
            ->firstOrFail();

        $produk = $item->produk;
        $jumlah = $request->integer('jumlah');

        if ($jumlah > $produk->stok) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $item->update([
            'jumlah' => $jumlah,
            'subtotal' => number_format((float) $produk->harga * $jumlah, 2, '.', ''),
        ]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');

        $item->update([
    'jumlah' => $jumlah,
    'subtotal' => $produk->harga * $jumlah,
]);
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