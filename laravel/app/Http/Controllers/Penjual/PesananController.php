<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Http\Requests\KirimPesananRequest;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Services\PesananFulfillmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(PesananFulfillmentService $fulfillment): View
    {
        $penjual = $this->currentSeller();
        $pesanans = $fulfillment->ordersForSeller($penjual);

        return view('penjual.pesanan.index', compact('penjual', 'pesanans'));
    }

    public function show(
        Pesanan $pesanan,
        PesananFulfillmentService $fulfillment
    ): View {
        $penjual = $this->currentSeller();
        $fulfillment->assertSellerOwnsOrder($pesanan, $penjual->id);
        $pesanan->load(['pembeli.user', 'detailPesanans.produk']);

        return view('penjual.pesanan.show', compact('penjual', 'pesanan'));
    }

    public function process(
        Pesanan $pesanan,
        PesananFulfillmentService $fulfillment
    ): RedirectResponse {
        $pesanan = $fulfillment->process($pesanan, $this->currentSeller());

        return redirect()->route('penjual.pesanan.show', $pesanan)
            ->with('success', 'Pesanan berhasil ditandai sedang diproses.');
    }

    public function ship(
        KirimPesananRequest $request,
        Pesanan $pesanan,
        PesananFulfillmentService $fulfillment
    ): RedirectResponse {
        $pesanan = $fulfillment->ship(
            $pesanan,
            $this->currentSeller(),
            $request->validated('no_resi')
        );

        return redirect()->route('penjual.pesanan.show', $pesanan)
            ->with('success', 'Nomor resi tersimpan dan pesanan ditandai telah dikirim.');
    }

    private function currentSeller(): Penjual
    {
        return Penjual::where('id_user', Auth::id())->firstOrFail();
    }
}
