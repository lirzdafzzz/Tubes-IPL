<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    private const KATEGORI_PRESENTATION = [
        'Wanita' => ['color' => '#ffdb00'],
        'Pria' => ['color' => '#91cce0'],
        'Sports' => ['color' => '#c7dfa8'],
        'Anak' => ['color' => '#f5cba7'],
        'Luxury' => ['color' => '#d7bde2'],
        'Beauty' => ['color' => '#f3b6c8'],
    ];

    private const STATUS_TERHITUNG = ['dibayar', 'diproses', 'dikirim', 'selesai'];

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
            $baseQuery = Produk::approved()->with('penjual');

            if ($isFiltering) {
                $filterQuery = $this->applyCatalogFilters(clone $baseQuery, $search, $kategori);
                $hasilPencarian = $filterQuery->latest('id_produk')->paginate(8);
            }

            // Hitung jumlah produk disetujui per kategori
            $countsPerKategori = Produk::approved()
                ->select('kategori', DB::raw('COUNT(*) as total'))
                ->groupBy('kategori')
                ->pluck('total', 'kategori');

            // Tampilkan semua produk disetujui, urut dari yang terbaru
            $produkTerbaru = (clone $baseQuery)
                ->latest('id_produk')
                ->get();

            $produkTerlaris = $this->applyBestSellerSort(clone $baseQuery)
                ->take(4)
                ->get();
        } else {
            $countsPerKategori = collect();
            $produkTerbaru = collect();
            $produkTerlaris = collect();
        }

        $kategoris = collect(Produk::KATEGORI_LIST)->map(function ($kategori) use ($countsPerKategori) {
            return [
                'slug' => $kategori,
                'label' => $kategori,
                'color' => self::KATEGORI_PRESENTATION[$kategori]['color'],
                'total' => (int) ($countsPerKategori[$kategori] ?? 0),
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

        $kategoriOptions = array_combine(Produk::KATEGORI_LIST, Produk::KATEGORI_LIST);
        foreach (array_keys(self::LEGACY_KATEGORI_PRODUCTS) as $slug) {
            $kategoriOptions[$slug] = ucfirst($slug);
        }

        $produks = collect();
        if (Schema::hasTable('tb_produk')) {
            $query = Produk::approved()->with('penjual');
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

        if (in_array($kategori, Produk::KATEGORI_LIST, true)) {
            $query->where('kategori', $kategori);
        } elseif (array_key_exists($kategori, self::LEGACY_KATEGORI_PRODUCTS)) {
            $query->whereIn('nama_produk', self::LEGACY_KATEGORI_PRODUCTS[$kategori]);
        }

        return $query;
    }

    private function applyCatalogSort(Builder $query, string $sort): void
    {
        if ($sort === 'terlaris') {
            $this->applyBestSellerSort($query);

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

    private function applyBestSellerSort(Builder $query): Builder
    {
        $eligibleDetails = function (Builder $detailQuery): void {
            $detailQuery->whereHas('pesanan', function (Builder $orderQuery): void {
                $orderQuery->whereIn('status_pesanan', self::STATUS_TERHITUNG);
            });
        };

        return $query
            ->whereHas('detailPesanans', $eligibleDetails)
            ->withSum(['detailPesanans as total_terjual' => $eligibleDetails], 'jumlah')
            ->orderByDesc('total_terjual')
            ->latest('id_produk');
    }
}
