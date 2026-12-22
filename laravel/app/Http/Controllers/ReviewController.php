<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewFilterRequest;
use App\Http\Requests\ReviewRequest;
use App\Models\DetailPesanan;
use App\Models\Produk;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReviewController extends Controller
{
    public function index(ReviewFilterRequest $request, int $id)
    {
        $produk = Produk::with('penjual')->findOrFail($id);
        $ringkasan = Review::ringkasanUntukProduk($produk);
        $filter = $request->validated();
        $urutan = ($filter['urutan'] ?? 'terbaru') === 'terlama' ? 'asc' : 'desc';
        $ulasanQuery = Review::tampil()
            ->where('id_produk', $produk->id_produk)
            ->with('pembeli');

        if (!empty($filter['bintang'])) {
            $ulasanQuery->where('rating', $filter['bintang']);
        }

        $ulasan = $ulasanQuery
            ->orderBy('tanggal_review', $urutan)
            ->orderBy('id', $urutan)
            ->paginate(5)
            ->withQueryString();

        $ulasanSaya = $this->ulasanSaya($request, $produk);
        $bolehMengulas = $ulasanSaya
            ? Gate::allows('update', $ulasanSaya)
            : Gate::allows('create', [Review::class, $produk]);

        return view('reviews.index', [
            'produk' => $produk,
            'gambarUrl' => $this->gambarUrl($produk->gambar),
            'ringkasan' => $ringkasan,
            'ulasan' => $ulasan,
            'ulasanSaya' => $ulasanSaya,
            'bolehMengulas' => $bolehMengulas,
            'bintangAktif' => $filter['bintang'] ?? null,
            'urutan' => $filter['urutan'] ?? 'terbaru',
        ]);
    }

    public function mine(Request $request)
    {
        $pembeli = $request->user()->pembeli()->firstOrFail();
        $detailPesanans = DetailPesanan::with(['produk.penjual', 'pesanan'])
            ->whereHas('pesanan', function ($query) use ($pembeli) {
                $query->where('id_pembeli', $pembeli->id)
                    ->where('status_pesanan', 'selesai');
            })
            ->whereHas('produk')
            ->get()
            ->sortByDesc(fn ($detail) => $detail->pesanan->tanggal_pesan)
            ->unique('id_produk')
            ->values();
        $ulasanPerProduk = Review::where('id_pembeli', $pembeli->id)
            ->whereIn('id_produk', $detailPesanans->pluck('id_produk'))
            ->get()
            ->keyBy('id_produk');
        $produkPerPesanan = $detailPesanans
            ->map(fn ($detail) => [
                'detail' => $detail,
                'produk' => $detail->produk,
                'pesanan' => $detail->pesanan,
                'ulasan' => $ulasanPerProduk->get($detail->id_produk),
                'gambarUrl' => $this->gambarUrl($detail->produk->gambar),
            ])
            ->groupBy(fn ($item) => $item['pesanan']->id);

        return view('reviews.mine', compact('produkPerPesanan'));
    }

    public function store(ReviewRequest $request, int $id)
    {
        $produk = Produk::findOrFail($id);
        $this->authorize('create', [Review::class, $produk]);
        $pembeli = $request->user()->pembeli()->firstOrFail();

        Review::create([
            'id_pembeli' => $pembeli->id,
            'id_produk' => $produk->id_produk,
            'nama_pengulas' => $request->user()->name,
            'rating' => $request->validated('rating'),
            'komentar' => $request->validated('komentar'),
            'tanggal_review' => now(),
        ]);

        $tujuan = $request->validated('kembali_ke') === 'ulasan-saya'
            ? route('ulasan-saya')
            : route('produk.ulasan', $produk->id_produk);

        return redirect()->to($tujuan)
            ->with('success', 'Ulasan berhasil dikirim.');
    }

    public function update(ReviewRequest $request, int $id, Review $review)
    {
        $produk = Produk::findOrFail($id);
        abort_if((int) $review->id_produk !== (int) $produk->id_produk, 404);
        $this->authorize('update', $review);

        $review->update([
            'rating' => $request->validated('rating'),
            'komentar' => $request->validated('komentar'),
        ]);

        return redirect()->route('produk.ulasan', $produk->id_produk)
            ->with('success', 'Ulasan berhasil diperbarui.');
    }

    public function destroy(int $id, Review $review)
    {
        $produk = Produk::findOrFail($id);
        abort_if((int) $review->id_produk !== (int) $produk->id_produk, 404);
        $this->authorize('delete', $review);
        $review->delete();

        return redirect()->route('produk.ulasan', $produk->id_produk)
            ->with('success', 'Ulasan berhasil dihapus.');
    }

    public function destroyMine(Review $review)
    {
        $this->authorize('delete', $review);
        $review->delete();

        return redirect()->route('ulasan-saya')
            ->with('success', 'Ulasan berhasil dihapus.');
    }

    private function ulasanSaya(ReviewFilterRequest $request, Produk $produk): ?Review
    {
        if (!$request->user() || !$request->user()->isPembeli()) {
            return null;
        }

        $pembeli = $request->user()->pembeli;

        return $pembeli
            ? Review::where('id_pembeli', $pembeli->id)
                ->where('id_produk', $produk->id_produk)
                ->first()
            : null;
    }

    private function gambarUrl(?string $gambar): ?string
    {
        if (!$gambar) {
            return null;
        }

        if (Str::startsWith($gambar, ['http://', 'https://', '/'])) {
            return $gambar;
        }

        if (Str::startsWith($gambar, 'images/')) {
            return is_file(public_path($gambar)) ? asset($gambar) : null;
        }

        return Storage::disk('public')->exists($gambar)
            ? Storage::disk('public')->url($gambar)
            : null;
    }
}
