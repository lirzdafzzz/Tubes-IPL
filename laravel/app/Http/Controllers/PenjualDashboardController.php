<?php

namespace App\Http\Controllers;

use App\Models\Penjual;
use App\Models\Produk;
use App\Support\SellerContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenjualDashboardController extends Controller
{
    /**
     * Display seller dashboard with product summary metrics.
     */
    public function index(): View
    {
        $penjual = SellerContext::current();
        $baseQuery = Produk::ownedBy($penjual->id);

        $ringkasan = [
            'total_produk' => (clone $baseQuery)->count(),
            'produk_aktif' => (clone $baseQuery)->where('status', Produk::STATUS_ACTIVE)->count(),
            'produk_nonaktif' => (clone $baseQuery)->where('status', '!=', Produk::STATUS_ACTIVE)->count(),
            'total_stok' => (int) (clone $baseQuery)->sum('stok'),
            'stok_menipis' => (clone $baseQuery)->whereBetween('stok', [1, 5])->count(),
            'stok_habis' => (clone $baseQuery)->where('stok', '<=', 0)->count(),
            'nilai_inventaris' => (float) (clone $baseQuery)
                ->selectRaw('COALESCE(SUM(harga * stok), 0) as total')
                ->value('total'),
        ];

        $kategoriRingkasan = Produk::ownedBy($penjual->id)
            ->select('kategori', DB::raw('COUNT(*) as jumlah_produk'), DB::raw('SUM(stok) as total_stok'))
            ->groupBy('kategori')
            ->orderByDesc('jumlah_produk')
            ->get();

        $produkPerluPerhatian = Produk::ownedBy($penjual->id)
            ->where(function ($q) {
                $q->where('stok', '<=', 5)
                    ->orWhere('status', '!=', Produk::STATUS_ACTIVE);
            })
            ->orderBy('stok', 'asc')
            ->limit(6)
            ->get();

        $produkTerbaru = Produk::ownedBy($penjual->id)
            ->withCount('reviews')
            ->orderByDesc('id_produk')
            ->limit(5)
            ->get();

        return view('penjual.dashboard', [
            'penjual' => $penjual,
            'isDemoMode' => SellerContext::isDemoMode(),
            'demoSellers' => SellerContext::isDemoMode() ? Penjual::orderBy('id')->get() : collect(),
            'ringkasan' => $ringkasan,
            'kategoriRingkasan' => $kategoriRingkasan,
            'produkPerluPerhatian' => $produkPerluPerhatian,
            'produkTerbaru' => $produkTerbaru,
        ]);
    }

    /**
     * Switch active demo seller in fallback mode when auth is not yet active.
     */
    public function switchDemoSeller(Request $request): RedirectResponse
    {
        abort_if(! SellerContext::isDemoMode(), 403);

        $validated = $request->validate([
            'penjual_id' => ['required', 'integer', 'exists:penjuals,id'],
        ]);

        session([SellerContext::SESSION_KEY => (int) $validated['penjual_id']]);

        $penjual = Penjual::findOrFail($validated['penjual_id']);

        return redirect()
            ->back()
            ->with('success', "Berhasil beralih ke toko demo: {$penjual->nama_toko}.");
    }
}
