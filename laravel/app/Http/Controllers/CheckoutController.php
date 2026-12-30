<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Keranjang;
use App\Models\Pembeli;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout.
     */
    public function index(): View|RedirectResponse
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
    public function proses(
        CheckoutRequest $request,
        CheckoutService $checkoutService
    ): RedirectResponse {
        $pembeli = Pembeli::where('id_user', Auth::id())
            ->firstOrFail();

        $pesanan = $checkoutService->checkout(
            $pembeli,
            $request->validated('alamat_pengiriman')
        );

        return redirect()
            ->route('pembayaran.index', $pesanan)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan ke simulasi pembayaran.');
    }
}
