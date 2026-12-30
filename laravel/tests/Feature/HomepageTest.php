<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_banner_current_categories_and_working_navigation(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('<section class="banner-section">', false)
            ->assertSee('src="' . asset('images/cho-co-banner.webp') . '"', false)
            ->assertSee('href="' . route('katalog.semua') . '"', false)
            ->assertSeeText('Produk Terbaru')
            ->assertSeeText('Produk Terlaris');

        foreach (Produk::KATEGORI_LIST as $kategori) {
            $response->assertSeeText($kategori)
                ->assertSee('href="' . route('katalog.semua', ['kategori' => $kategori]) . '"', false);
        }

        $this->assertStringNotContainsString('overflow-y: auto', $response->getContent());
    }

    public function test_homepage_only_shows_approved_products_and_best_sellers_from_valid_orders(): void
    {
        [$seller, $buyer] = $this->createSellerAndBuyer();

        $approved = $this->createProduct($seller, 'Produk Disetujui Terbaru', Produk::STATUS_DISETUJUI);
        $pending = $this->createProduct($seller, 'Produk Menunggu', Produk::STATUS_MENUNGGU);
        $legacyActive = $this->createProduct($seller, 'Produk Status Lama', 'active');
        $bestSeller = $this->createProduct($seller, 'Produk Penjualan Valid', Produk::STATUS_DISETUJUI);
        $invalidSeller = $this->createProduct($seller, 'Produk Penjualan Tidak Valid', Produk::STATUS_DISETUJUI);

        foreach (['dibayar', 'diproses', 'dikirim', 'selesai'] as $status) {
            $this->createOrderWithProduct($buyer, $bestSeller, $status, 2);
        }

        foreach (['menunggu_pembayaran', 'dibatalkan', 'kadaluarsa'] as $status) {
            $this->createOrderWithProduct($buyer, $invalidSeller, $status, 50);
        }

        $response = $this->get('/');
        $response->assertOk();

        $latestSection = $this->sectionHtml($response->getContent(), 'produk-terbaru');
        $this->assertStringContainsString($approved->nama_produk, $latestSection);
        $this->assertStringNotContainsString($pending->nama_produk, $latestSection);
        $this->assertStringNotContainsString($legacyActive->nama_produk, $latestSection);

        $bestSellerSection = $this->sectionHtml($response->getContent(), 'produk-terlaris');
        $this->assertStringContainsString($bestSeller->nama_produk, $bestSellerSection);
        $this->assertStringNotContainsString($invalidSeller->nama_produk, $bestSellerSection);
        $this->assertStringNotContainsString($approved->nama_produk, $bestSellerSection);

        $this->get(route('katalog.semua', ['kategori' => 'Wanita']))
            ->assertOk()
            ->assertSeeText($approved->nama_produk);
        $this->get(route('katalog.semua', ['kategori' => 'Pria']))
            ->assertOk()
            ->assertDontSeeText($approved->nama_produk);
    }

    public function test_homepage_shows_empty_states_when_approval_and_sales_data_are_unavailable(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSeeText('Produk yang sudah disetujui Admin akan ditampilkan di sini.')
            ->assertSeeText('Daftar ini menunggu data transaksi berhasil.')
            ->assertDontSee('class="product-card"', false);
    }

    private function createSellerAndBuyer(): array
    {
        $sellerUser = User::create([
            'name' => 'Penjual Homepage',
            'email' => 'seller-homepage@example.test',
            'password' => Hash::make('password'),
            'role' => 'penjual',
            'status' => 'aktif',
        ]);
        $seller = Penjual::create([
            'id_user' => $sellerUser->id,
            'nama_toko' => 'Toko Homepage',
        ]);

        $buyerUser = User::create([
            'name' => 'Pembeli Homepage',
            'email' => 'buyer-homepage@example.test',
            'password' => Hash::make('password'),
            'role' => 'pembeli',
            'status' => 'aktif',
        ]);
        $buyer = Pembeli::create(['id_user' => $buyerUser->id]);

        return [$seller, $buyer];
    }

    private function createProduct(Penjual $seller, string $name, string $status): Produk
    {
        return Produk::create([
            'id_penjual' => $seller->id,
            'nama_produk' => $name,
            'kategori' => 'Wanita',
            'ukuran' => 'All Size',
            'warna' => 'Hitam',
            'harga' => 100000,
            'stok' => 10,
            'deskripsi' => 'Produk pengujian homepage.',
            'status' => $status,
        ]);
    }

    private function createOrderWithProduct(Pembeli $buyer, Produk $product, string $status, int $quantity): void
    {
        $order = Pesanan::create([
            'id_pembeli' => $buyer->id,
            'tanggal_pesan' => now(),
            'status_pesanan' => $status,
            'total_harga' => 100000 * $quantity,
            'alamat_pengiriman' => 'Alamat pengujian',
        ]);

        DetailPesanan::create([
            'id_pesanan' => $order->id,
            'id_produk' => $product->id_produk,
            'jumlah' => $quantity,
            'harga_satuan' => 100000,
        ]);
    }

    private function sectionHtml(string $html, string $sectionId): string
    {
        $matched = preg_match(
            '/<section\b(?=[^>]*\bid="' . preg_quote($sectionId, '/') . '")[^>]*>(.*?)<\/section>/s',
            $html,
            $matches
        );

        $this->assertSame(1, $matched, "Homepage section [{$sectionId}] should be present.");

        return $matches[1];
    }
}
