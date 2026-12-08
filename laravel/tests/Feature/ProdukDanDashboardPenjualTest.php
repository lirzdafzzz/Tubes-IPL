<?php

namespace Tests\Feature;

use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Produk;
use App\Models\Review;
use App\Models\User;
use App\Support\SellerContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProdukDanDashboardPenjualTest extends TestCase
{
    use RefreshDatabase;

    private function createSeller(string $namaToko = 'Toko Test'): Penjual
    {
        $user = User::factory()->create(['name' => $namaToko]);

        return Penjual::create([
            'id_user' => $user->id,
            'nama_toko' => $namaToko,
            'deskripsi_toko' => 'Deskripsi ' . $namaToko,
            'rating' => 4.90,
        ]);
    }

    private function createBuyer(string $nama = 'Pembeli Test'): Pembeli
    {
        $user = User::factory()->create(['name' => $nama]);

        return Pembeli::create([
            'id_user' => $user->id,
        ]);
    }

    private function createProduk(Penjual $penjual, array $overrides = []): Produk
    {
        return Produk::create(array_merge([
            'id_penjual' => $penjual->id,
            'nama_produk' => 'Kemeja Linen',
            'kategori' => 'Pria',
            'ukuran' => 'M, L',
            'warna' => 'Putih, Navy',
            'harga' => 250000,
            'stok' => 10,
            'deskripsi' => 'Kemeja linen nyaman untuk dipakai harian.',
            'gambar' => 'images/demo/kemeja-pria.svg',
            'status' => Produk::STATUS_ACTIVE,
        ], $overrides));
    }

    public function test_katalog_hanya_menampilkan_produk_aktif_dan_mendukung_cari_serta_filter(): void
    {
        $penjual = $this->createSeller();

        $this->createProduk($penjual, [
            'nama_produk' => 'Dress Musim Panas',
            'kategori' => 'Wanita',
            'ukuran' => 'S, M',
            'harga' => 300000,
            'status' => Produk::STATUS_ACTIVE,
        ]);

        $this->createProduk($penjual, [
            'nama_produk' => 'Jaket Kulit Premium',
            'kategori' => 'Luxury',
            'ukuran' => 'XL',
            'harga' => 1500000,
            'status' => Produk::STATUS_ACTIVE,
        ]);

        $this->createProduk($penjual, [
            'nama_produk' => 'Produk Nonaktif Rahasia',
            'kategori' => 'Wanita',
            'ukuran' => 'S',
            'harga' => 100000,
            'status' => Produk::STATUS_INACTIVE,
        ]);

        $response = $this->get(route('katalog.index'));
        $response->assertOk();
        $response->assertSee('Dress Musim Panas');
        $response->assertSee('Jaket Kulit Premium');
        $response->assertDontSee('Produk Nonaktif Rahasia');

        $filtered = $this->get(route('katalog.index', [
            'kategori' => 'Wanita',
            'ukuran' => 'S',
            'harga_max' => 350000,
            'search' => 'Musim',
        ]));
        $filtered->assertOk();
        $filtered->assertSee('Dress Musim Panas');
        $filtered->assertDontSee('Jaket Kulit Premium');
    }

    public function test_detail_produk_menampilkan_informasi_lengkap_dan_dapat_menambahkan_review(): void
    {
        $penjual = $this->createSeller('Butik Melati');
        $pembeli = $this->createBuyer('Budi');
        $produk = $this->createProduk($penjual, [
            'nama_produk' => 'Sneakers Lari Ringan',
            'kategori' => 'Sports',
            'ukuran' => '40, 41',
            'warna' => 'Sage Green',
            'harga' => 550000,
        ]);

        Review::create([
            'id_pembeli' => $pembeli->id,
            'id_produk' => $produk->id_produk,
            'nama_pengulas' => 'Budi',
            'rating' => 5,
            'komentar' => 'Sangat nyaman dipakai lari!',
            'tanggal_review' => now(),
        ]);

        $detail = $this->get(route('katalog.show', $produk));
        $detail->assertOk();
        $detail->assertSee('Sneakers Lari Ringan');
        $detail->assertSee('Butik Melati');
        $detail->assertSee('Sage Green');
        $detail->assertSee('Rp 550.000');
        $detail->assertSee('Sangat nyaman dipakai lari!');

        $postReview = $this->post(route('katalog.reviews.store', $produk), [
            'nama_pengulas' => 'Ani',
            'rating' => 4,
            'komentar' => 'Jahitan bagus dan pengiriman cepat.',
        ]);
        $postReview->assertRedirect(route('katalog.show', $produk));

        $this->assertDatabaseHas('reviews', [
            'id_produk' => $produk->id_produk,
            'nama_pengulas' => 'Ani',
            'rating' => 4,
        ]);
    }

    public function test_penjual_dapat_melihat_dashboard_dan_crud_serta_kelola_stok_produk_sendiri(): void
    {
        Storage::fake('public');

        $seller1 = $this->createSeller('Toko Satu');
        $seller2 = $this->createSeller('Toko Dua');

        $ownProduk = $this->createProduk($seller1, ['nama_produk' => 'Kaos Polos Satu', 'stok' => 3]);
        $otherProduk = $this->createProduk($seller2, ['nama_produk' => 'Tas Toko Dua', 'stok' => 9]);

        // Dashboard Penjual menampilkan ringkasan produk milik seller1
        $dashboard = $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->get(route('penjual.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('Toko Satu');
        $dashboard->assertSee('Kaos Polos Satu');
        $dashboard->assertDontSee('Tas Toko Dua');

        // Create produk baru menggunakan 1x1 PNG valid (tanpa bergantung pada ekstensi GD)
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fakePng = UploadedFile::fake()->createWithContent('blazer.png', $pngBytes);

        $createRes = $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->post(route('penjual.produks.store'), [
                'nama_produk' => 'Blazer Kasual',
                'kategori' => 'Wanita',
                'ukuran' => 'M, L',
                'warna' => 'Hitam',
                'harga' => 450000,
                'stok' => 12,
                'status' => 'active',
                'deskripsi' => 'Blazer kasual bahan premium untuk kerja dan hangout.',
                'gambar' => $fakePng,
            ]);
        $createRes->assertRedirect(route('penjual.produks.index'));

        $this->assertDatabaseHas('tb_produk', [
            'id_penjual' => $seller1->id,
            'nama_produk' => 'Blazer Kasual',
            'stok' => 12,
        ]);

        // Edit & Update produk sendiri
        $createdProduk = Produk::where('nama_produk', 'Blazer Kasual')->firstOrFail();
        $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->get(route('penjual.produks.edit', $createdProduk))
            ->assertOk()
            ->assertSee('Blazer Kasual');

        $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->put(route('penjual.produks.update', $createdProduk), [
                'nama_produk' => 'Blazer Kasual Premium',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L',
                'warna' => 'Hitam, Cream',
                'harga' => 499000,
                'stok' => 8,
                'status' => 'active',
                'deskripsi' => 'Blazer kasual bahan linen premium edisi terbaru.',
            ])
            ->assertRedirect(route('penjual.produks.index'));

        $this->assertDatabaseHas('tb_produk', [
            'id_produk' => $createdProduk->id_produk,
            'nama_produk' => 'Blazer Kasual Premium',
            'harga' => 499000,
            'stok' => 8,
        ]);

        // Update stok & status
        $stokRes = $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->patch(route('penjual.produks.update-stok', $ownProduk), [
                'stok' => 0,
                'status' => 'inactive',
            ]);
        $stokRes->assertRedirect();
        $this->assertDatabaseHas('tb_produk', [
            'id_produk' => $ownProduk->id_produk,
            'stok' => 0,
            'status' => 'inactive',
        ]);

        // Penjual 1 DILARANG mengedit, mengubah stok, atau menghapus produk milik Penjual 2
        $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->get(route('penjual.produks.edit', $otherProduk))
            ->assertForbidden();

        $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->patch(route('penjual.produks.update-stok', $otherProduk), ['stok' => 99, 'status' => 'active'])
            ->assertForbidden();

        $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->delete(route('penjual.produks.destroy', $otherProduk))
            ->assertForbidden();

        // Penjual 1 boleh menghapus produk miliknya sendiri
        $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->delete(route('penjual.produks.destroy', $ownProduk))
            ->assertRedirect(route('penjual.produks.index'));

        $this->assertDatabaseMissing('tb_produk', [
            'id_produk' => $ownProduk->id_produk,
        ]);
    }
}
