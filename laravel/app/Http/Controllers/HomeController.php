<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    private const KATEGORI_LIST = [
        'kaos' => ['label' => 'Kaos', 'icon' => 'bi-person-standing', 'color' => '#ffdb00'],
        'kemeja' => ['label' => 'Kemeja', 'icon' => 'bi-briefcase', 'color' => '#91cce0'],
        'celana' => ['label' => 'Celana', 'icon' => 'bi-scissors', 'color' => '#c7dfa8'],
        'jaket' => ['label' => 'Jaket', 'icon' => 'bi-cloud-snow', 'color' => '#f5cba7'],
        'aksesoris' => ['label' => 'Aksesoris', 'icon' => 'bi-sunglasses', 'color' => '#d7bde2'],
    ];

    private const DEPARTEMEN_LIST = ['Wanita', 'Pria', 'Sports', 'Anak', 'Luxury', 'Beauty'];

    private const LEGACY_KATEGORI_PRODUCTS = [
        'kaos' => [
            'Kaos Oversize Cotton Combed',
            'Kaos Henley Lengan Panjang',
            'Kaos Stripe Vintage Retro',
            'Kaos Graphic Minimalist',
        ],
        'kemeja' => [
            'Kemeja Linen Relaxed Fit',
            'Kemeja Flanel Kotak Klasik',
            'Kemeja Oxford Smart Casual',
            'Kemeja Batik Modern Slim',
        ],
        'celana' => [
            'Celana Chino Slim Tapered',
            'Celana Cargo Streetwear',
            'Celana Denim Straight Cut',
            'Celana Kulot Pleated Linen',
        ],
        'jaket' => [
            'Jaket Denim Trucker Wash',
            'Jaket Bomber Parasut Windbreaker',
            'Hoodie Fleece Heavyweight',
            'Cardigan Rajut Cable Knit',
        ],
        'aksesoris' => [
            'Topi Baseball Twill Polos',
            'Tote Bag Kanvas Tebal',
            'Sabuk Kulit Minimalis',
            'Syal Rajut Hangat Musim Hujan',
        ],
    ];

    /**
     * Menampilkan halaman utama (banner statis, kategori, produk terbaru & terlaris)
     * serta hasil pencarian / filter kategori dari navbar.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $isFiltering = $search !== '' || $kategori !== '';
        $hasilPencarian = null;
        $hasProdukTable = Schema::hasTable('tb_produk');

        if ($hasProdukTable) {
            $baseQuery = Produk::with('penjual')
                ->whereIn('status', ['disetujui', 'active']);

            if ($isFiltering) {
                $filterQuery = $this->applyCatalogFilters(clone $baseQuery, $search, $kategori);
                $hasilPencarian = $filterQuery->latest('id_produk')->paginate(8);
            }

            // Hitung jumlah produk disetujui per kategori
            $countsPerKategori = Produk::whereIn('status', ['disetujui', 'active'])
                ->select('kategori', DB::raw('COUNT(*) as total'))
                ->groupBy('kategori')
                ->pluck('total', 'kategori');

            // Tampilkan semua produk disetujui, urut dari yang terbaru
            $produkTerbaru = (clone $baseQuery)
                ->latest('id_produk')
                ->get();

            // Produk terlaris berdasarkan total jumlah pada detail_pesanans (maks 4)
            $produkTerlaris = (clone $baseQuery)
                ->withSum('detailPesanans as total_terjual', 'jumlah')
                ->orderByDesc('total_terjual')
                ->latest('id_produk')
                ->take(4)
                ->get();
        } else {
            $countsPerKategori = collect();
            $produkTerbaru = collect();
            $produkTerlaris = collect();
        }

        $kategoris = collect(self::KATEGORI_LIST)->map(function ($meta, $slug) use ($countsPerKategori) {
            return [
                'slug' => $slug,
                'label' => $meta['label'],
                'icon' => $meta['icon'],
                'color' => $meta['color'],
                'total' => (int) ($countsPerKategori[$slug] ?? 0),
            ];
        })->values();

        return view('home', [
            'kategoris' => $kategoris,
            'produkTerbaru' => $produkTerbaru,
            'produkTerlaris' => $produkTerlaris,
            'hasilPencarian' => $hasilPencarian,
            'isFiltering' => $isFiltering,
            'search' => $search,
            'kategoriAktif' => $kategori,
        ]);
    }

    public function allProducts(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $sort = $request->query('sort', 'terbaru');
        $allowedSorts = ['terbaru', 'terlaris', 'harga_terendah', 'harga_tertinggi'];

        if (!is_string($sort) || !in_array($sort, $allowedSorts, true)) {
            $sort = 'terbaru';
        }

        $kategoriOptions = array_combine(self::DEPARTEMEN_LIST, self::DEPARTEMEN_LIST);
        foreach (self::KATEGORI_LIST as $slug => $kategoriData) {
            $kategoriOptions[$slug] = $kategoriData['label'];
        }

        $produks = collect();
        if (Schema::hasTable('tb_produk')) {
            $query = Produk::with('penjual')->whereIn('status', ['disetujui', 'active']);
            $query = $this->applyCatalogFilters($query, $search, $kategori);
            $this->applyCatalogSort($query, $sort);
            $produks = $query->get();
        }

        return view('katalog.semua', [
            'produks' => $produks,
            'search' => $search,
            'kategoriAktif' => $kategori,
            'kategoriOptions' => $kategoriOptions,
            'sort' => $sort,
        ]);
    }

    private function applyCatalogFilters($query, string $search, string $kategori)
    {
        if ($search !== '') {
            $query->where(function ($filter) use ($search) {
                $filter->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if (in_array($kategori, self::DEPARTEMEN_LIST, true)) {
            $query->where('kategori', $kategori);
        } elseif (array_key_exists($kategori, self::LEGACY_KATEGORI_PRODUCTS)) {
            $query->whereIn('nama_produk', self::LEGACY_KATEGORI_PRODUCTS[$kategori]);
        }

        return $query;
    }

    private function applyCatalogSort($query, string $sort): void
    {
        if ($sort === 'terlaris') {
            $query->withSum('detailPesanans as total_terjual', 'jumlah')
                ->orderByDesc('total_terjual')
                ->latest('id_produk');

            return;
        }

        if ($sort === 'harga_terendah') {
            $query->orderBy('harga')->latest('id_produk');

            return;
        }

        if ($sort === 'harga_tertinggi') {
            $query->orderByDesc('harga')->latest('id_produk');

            return;
        }

        $query->latest('id_produk');
    }
}
