<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Pembeli;
use App\Models\Pesanan;
use App\Services\PesananFulfillmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(): View
    {
        $pembeli = $this->currentBuyer();
        $pesanans = Pesanan::query()
            ->where('id_pembeli', $pembeli->id)
            ->with('detailPesanans.produk')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('pembeli.pesanan.index', compact('pesanans'));
    }

    public function show(Pesanan $pesanan): View
    {
        $this->authorizeBuyerOwnsOrder($pesanan);
        $pesanan->load('detailPesanans.produk');

        return view('pembeli.pesanan.show', compact('pesanan'));
    }

    public function confirmReceived(
        Pesanan $pesanan,
        PesananFulfillmentService $fulfillment
    ): RedirectResponse {
        $pesanan = $fulfillment->confirmReceived($pesanan, $this->currentBuyer());

        return redirect()->route('pembeli.pesanan.show', $pesanan)
            ->with('success', 'Penerimaan pesanan berhasil dikonfirmasi.');
    }

    private function currentBuyer(): Pembeli
    {
        return Pembeli::where('id_user', Auth::id())->firstOrFail();
    }

    private function authorizeBuyerOwnsOrder(Pesanan $pesanan): void
    {
        abort_unless($pesanan->id_pembeli === $this->currentBuyer()->id, 404);
    }
}
