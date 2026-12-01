<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProdukKatalogController extends Controller
{
    /**
     * Display the buyer product catalog with search and filters.
     */
    public function index(Request $request): View
    {
        $filters = $request->only([
            'search',
            'q',
            'kategori',
            'ukuran',
            'harga_min',
            'harga_max',
            'sort',
        ]);

        $produks = Produk::query()
            ->active()
            ->with('penjual')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->filter($filters)
            ->paginate(9)
            ->withQueryString();

        return view('katalog.index', [
            'produks' => $produks,
            'filters' => $filters,
            'kategoriList' => Produk::KATEGORI_LIST,
            'ukuranList' => Produk::UKURAN_LIST,
        ]);
    }

    /**
     * Display detailed information and reviews for a product.
     */
    public function show(Produk $produk): View
    {
        abort_if($produk->status !== Produk::STATUS_ACTIVE, 404);

        $produk->load(['penjual', 'reviews'])
            ->loadCount('reviews')
            ->loadAvg('reviews', 'rating');

        $produkTerkait = Produk::query()
            ->active()
            ->where('kategori', $produk->kategori)
            ->where('id_produk', '!=', $produk->id_produk)
            ->with('penjual')
            ->withAvg('reviews', 'rating')
            ->limit(4)
            ->get();

        return view('katalog.show', [
            'produk' => $produk,
            'produkTerkait' => $produkTerkait,
        ]);
    }

    /**
     * Store a buyer review on a product detail page.
     */
    public function storeReview(Request $request, Produk $produk): RedirectResponse
    {
        abort_if($produk->status !== Produk::STATUS_ACTIVE, 404);

        $validated = $request->validate([
            'nama_pengulas' => ['nullable', 'string', 'max:80'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'rating.required' => 'Silakan pilih rating bintang 1 sampai 5.',
            'komentar.required' => 'Komentar ulasan tidak boleh kosong.',
            'komentar.min' => 'Komentar minimal 3 karakter.',
        ]);

        $namaPengulas = Auth::check()
            ? Auth::user()->name
            : (trim((string) ($validated['nama_pengulas'] ?? '')) ?: 'Pembeli Tamu');

        Review::create([
            'id_produk' => $produk->id_produk,
            'id_pembeli' => Auth::id(),
            'nama_pengulas' => $namaPengulas,
            'rating' => (int) $validated['rating'],
            'komentar' => $validated['komentar'],
            'tanggal_review' => now(),
        ]);

        return redirect()
            ->route('katalog.show', $produk)
            ->with('success', 'Terima kasih! Review Anda berhasil ditambahkan.');
    }
}
