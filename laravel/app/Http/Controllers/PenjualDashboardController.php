<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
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
     * Display seller dashboard with statistics: product count, low stock (<= 5), incoming orders, and revenue.
     */
    public function index(): View
    {
        $penjual = SellerContext::current();
        $baseQuery = Produk::ownedBy($penjual->id);

        $orderBase = DB::table('detail_pesanans')
            ->join('tb_produk', 'detail_pesanans.id_produk', '=', 'tb_produk.id_produk')
            ->join('pesanans', 'detail_pesanans.id_pesanan', '=', 'pesanans.id')
            ->where('tb_produk.id_penjual', $penjual->id)
            ->whereNotIn('pesanans.status_pesanan', ['dibatalkan', 'cancelled', 'batal']);

        $pesananMasuk = (clone $orderBase)
            ->distinct('detail_pesanans.id_pesanan')
            ->count('detail_pesanans.id_pesanan');

        $pendapatan = (float) (clone $orderBase)
            ->selectRaw('COALESCE(SUM(detail_pesanans.jumlah * detail_pesanans.harga_satuan), 0) as total')
            ->value('total');

        $ringkasan = [
            'total_produk' => (clone $baseQuery)->count(),
            'produk_disetujui' => (clone $baseQuery)->where('status', Produk::STATUS_DISETUJUI)->count(),
            'produk_menunggu' => (clone $baseQuery)->where('status', Produk::STATUS_MENUNGGU)->count(),
            'produk_ditolak' => (clone $baseQuery)->where('status', Produk::STATUS_DITOLAK)->count(),
            'total_stok' => (int) (clone $baseQuery)->sum('stok'),
            'stok_menipis_total' => (clone $baseQuery)->where('stok', '<=', 5)->count(),
            'stok_menipis' => (clone $baseQuery)->whereBetween('stok', [1, 5])->count(),
            'stok_habis' => (clone $baseQuery)->where('stok', '<=', 0)->count(),
            'pesanan_masuk' => $pesananMasuk,
            'pendapatan' => $pendapatan,
        ];

        $kategoriRingkasan = Produk::ownedBy($penjual->id)
            ->select('kategori', DB::raw('COUNT(*) as jumlah_produk'), DB::raw('SUM(stok) as total_stok'))
            ->groupBy('kategori')
            ->orderByDesc('jumlah_produk')
            ->get();

        $produkPerluPerhatian = Produk::ownedBy($penjual->id)
            ->where(function ($q) {
                $q->where('stok', '<=', 5)
                    ->orWhere('status', Produk::STATUS_DITOLAK);
            })
            ->orderBy('stok', 'asc')
            ->limit(6)
            ->get();

        $notifikasis = Notifikasi::where('id_user', $penjual->id_user)
            ->orderByDesc('tanggal_kirim')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('penjual.dashboard', [
            'penjual' => $penjual,
            'isDemoMode' => SellerContext::isDemoMode(),
            'demoSellers' => SellerContext::isDemoMode() ? Penjual::orderBy('id')->get() : collect(),
            'ringkasan' => $ringkasan,
            'kategoriRingkasan' => $kategoriRingkasan,
            'produkPerluPerhatian' => $produkPerluPerhatian,
            'notifikasis' => $notifikasis,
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
