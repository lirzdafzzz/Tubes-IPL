<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminModerasiProdukController extends Controller
{
    /**
     * Display the Admin product moderation queue.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', Produk::STATUS_MENUNGGU);
        $search = trim((string) $request->query('search', ''));

        $counts = [
            'menunggu' => Produk::where('status', Produk::STATUS_MENUNGGU)->count(),
            'disetujui' => Produk::where('status', Produk::STATUS_DISETUJUI)->count(),
            'ditolak' => Produk::where('status', Produk::STATUS_DITOLAK)->count(),
            'semua' => Produk::count(),
        ];

        $query = Produk::with('penjual')->orderByDesc('updated_at');

        if (in_array($statusFilter, [Produk::STATUS_MENUNGGU, Produk::STATUS_DISETUJUI, Produk::STATUS_DITOLAK], true)) {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhereHas('penjual', fn ($sq) => $sq->where('nama_toko', 'like', "%{$search}%"));
            });
        }

        $produks = $query->paginate(10)->withQueryString();

        return view('admin.moderasi.index', [
            'produks' => $produks,
            'counts' => $counts,
            'statusFilter' => $statusFilter,
            'search' => $search,
        ]);
    }

    /**
     * Approve a product and notify the seller.
     */
    public function approve(Produk $produk): RedirectResponse
    {
        $produk->load('penjual');

        $produk->update([
            'status' => Produk::STATUS_DISETUJUI,
            'alasan_penolakan' => null,
            'moderated_at' => now(),
        ]);

        $this->notifySeller(
            $produk,
            "Produk \"{$produk->nama_produk}\" telah disetujui oleh Admin dan kini tampil di katalog pembeli."
        );

        return redirect()
            ->back()
            ->with('success', "Produk \"{$produk->nama_produk}\" disetujui dan notifikasi telah dikirim ke penjual.");
    }

    /**
     * Reject a product with a mandatory reason and notify the seller.
     */
    public function reject(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi saat menolak produk.',
            'alasan_penolakan.min' => 'Alasan penolakan minimal 5 karakter agar jelas bagi penjual.',
        ]);

        $produk->load('penjual');

        $produk->update([
            'status' => Produk::STATUS_DITOLAK,
            'alasan_penolakan' => $validated['alasan_penolakan'],
            'moderated_at' => now(),
        ]);

        $this->notifySeller(
            $produk,
            "Produk \"{$produk->nama_produk}\" ditolak oleh Admin. Alasan: {$validated['alasan_penolakan']}"
        );

        return redirect()
            ->back()
            ->with('success', "Produk \"{$produk->nama_produk}\" ditolak dan alasan penolakan telah dikirim ke penjual.");
    }

    private function notifySeller(Produk $produk, string $pesan): void
    {
        $sellerUserId = $produk->penjual?->id_user;
        if (! $sellerUserId) {
            return;
        }

        Notifikasi::create([
            'id_user' => $sellerUserId,
            'jenis_notifikasi' => 'moderasi_produk',
            'isi_pesan' => $pesan,
            'status_baca' => false,
            'tanggal_kirim' => now(),
        ]);
    }
}
