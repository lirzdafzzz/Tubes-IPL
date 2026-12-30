<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Pesanan;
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
        $user = User::factory()->create([
            'name' => $namaToko,
            'role' => 'penjual',
            'status' => 'aktif',
        ]);

        return Penjual::create([
            'id_user' => $user->id,
            'nama_toko' => $namaToko,
            'deskripsi_toko' => 'Deskripsi ' . $namaToko,
            'rating' => 4.90,
        ]);
    }

    private function createBuyer(string $nama = 'Pembeli Test'): Pembeli
    {
        $user = User::factory()->create([
            'name' => $nama,
            'role' => 'pembeli',
            'status' => 'aktif',
        ]);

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
            'status' => Produk::STATUS_DISETUJUI,
        ], $overrides));
    }

    public function test_jobdesk_1_crud_produk_penjual_status_awal_menunggu_dan_isolasi_kepemilikan(): void
    {
        Storage::fake('public');

        $seller1 = $this->createSeller('Toko Satu');
        $seller2 = $this->createSeller('Toko Dua');

        $ownProduk = $this->createProduk($seller1, ['nama_produk' => 'Kaos Polos Satu', 'stok' => 3]);
        $otherProduk = $this->createProduk($seller2, ['nama_produk' => 'Tas Toko Dua', 'stok' => 9]);

        // Create produk baru: status awal WAJIB 'menunggu'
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
                'deskripsi' => 'Blazer kasual bahan premium untuk kerja dan hangout.',
                'gambar' => $fakePng,
            ]);
        $createRes->assertRedirect(route('penjual.produks.index'));

        $this->assertDatabaseHas('tb_produk', [
            'id_penjual' => $seller1->id,
            'nama_produk' => 'Blazer Kasual',
            'status' => Produk::STATUS_MENUNGGU,
            'stok' => 12,
        ]);

        // Edit & Update produk sendiri
        $createdProduk = Produk::where('nama_produk', 'Blazer Kasual')->firstOrFail();
        $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->put(route('penjual.produks.update', $createdProduk), [
                'nama_produk' => 'Blazer Kasual Premium',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L',
                'warna' => 'Hitam, Cream',
                'harga' => 499000,
                'stok' => 8,
                'deskripsi' => 'Blazer kasual bahan linen premium edisi terbaru.',
            ])
            ->assertRedirect(route('penjual.produks.index'));

        $this->assertDatabaseHas('tb_produk', [
            'id_produk' => $createdProduk->id_produk,
            'nama_produk' => 'Blazer Kasual Premium',
            'status' => Produk::STATUS_MENUNGGU,
        ]);

        // Penjual 1 dilarang mengakses/mengubah/menghapus produk milik Penjual 2
        $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->get(route('penjual.produks.edit', $otherProduk))
            ->assertForbidden();

        $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->patch(route('penjual.produks.update-stok', $otherProduk), ['stok' => 99])
            ->assertForbidden();

        $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->delete(route('penjual.produks.destroy', $otherProduk))
            ->assertForbidden();

        // Hapus produk sendiri
        $this->withSession([SellerContext::SESSION_KEY => $seller1->id])
            ->delete(route('penjual.produks.destroy', $ownProduk))
            ->assertRedirect(route('penjual.produks.index'));

        $this->assertDatabaseMissing('tb_produk', [
            'id_produk' => $ownProduk->id_produk,
        ]);
    }

    public function test_jobdesk_2_katalog_hanya_menampilkan_produk_disetujui_dengan_cari_filter_sorting(): void
    {
        $penjual = $this->createSeller();

        $this->createProduk($penjual, [
            'nama_produk' => 'Dress Musim Panas',
            'kategori' => 'Wanita',
            'ukuran' => 'S, M',
            'harga' => 300000,
            'status' => Produk::STATUS_DISETUJUI,
        ]);

        $this->createProduk($penjual, [
            'nama_produk' => 'Jaket Kulit Premium',
            'kategori' => 'Luxury',
            'ukuran' => 'XL',
            'harga' => 1500000,
            'status' => Produk::STATUS_DISETUJUI,
        ]);

        $this->createProduk($penjual, [
            'nama_produk' => 'Produk Menunggu Moderasi',
            'kategori' => 'Wanita',
            'ukuran' => 'S',
            'harga' => 100000,
            'status' => Produk::STATUS_MENUNGGU,
        ]);

        $this->createProduk($penjual, [
            'nama_produk' => 'Produk Ditolak Admin',
            'kategori' => 'Wanita',
            'ukuran' => 'S',
            'harga' => 120000,
            'status' => Produk::STATUS_DITOLAK,
        ]);

        $response = $this->get(route('katalog.index'));
        $response->assertOk();
        $response->assertSee('Dress Musim Panas');
        $response->assertSee('Jaket Kulit Premium');
        $response->assertDontSee('Produk Menunggu Moderasi');
        $response->assertDontSee('Produk Ditolak Admin');

        $filtered = $this->get(route('katalog.index', [
            'kategori' => 'Wanita',
            'ukuran' => 'S',
            'harga_max' => 350000,
            'search' => 'Musim',
            'sort' => 'harga_asc',
        ]));
        $filtered->assertOk();
        $filtered->assertSee('Dress Musim Panas');
        $filtered->assertDontSee('Jaket Kulit Premium');
    }

    public function test_jobdesk_3_detail_produk_galeri_ukuran_cek_stok_dan_review(): void
    {
        $penjual = $this->createSeller('Butik Melati');
        $pembeli = $this->createBuyer('Budi');
        $produk = $this->createProduk($penjual, [
            'nama_produk' => 'Sneakers Lari Ringan',
            'kategori' => 'Sports',
            'ukuran' => '40, 41',
            'warna' => 'Sage Green',
            'harga' => 550000,
            'stok' => 7,
            'status' => Produk::STATUS_DISETUJUI,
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
        $detail->assertSee('Stok Tersedia (7 pcs)');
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

    public function test_jobdesk_4_moderasi_admin_setujui_tolak_notifikasi_dan_revisi_penjual(): void
    {
        $seller = $this->createSeller('Toko Moderasi');
        $produk = $this->createProduk($seller, [
            'nama_produk' => 'Jaket Denim Vintage',
            'status' => Produk::STATUS_MENUNGGU,
        ]);

        // Halaman antrean moderasi Admin
        $this->get(route('admin.moderasi.index'))
            ->assertOk()
            ->assertSee('Jaket Denim Vintage');

        // Tolak TANPA alasan wajib harus gagal validasi
        $this->patch(route('admin.moderasi.reject', $produk), [
            'alasan_penolakan' => '',
        ])->assertSessionHasErrors('alasan_penolakan');

        // Tolak DENGAN alasan wajib -> status 'ditolak' + kirim notifikasi ke Penjual
        $this->patch(route('admin.moderasi.reject', $produk), [
            'alasan_penolakan' => 'Foto buram, harap unggah gambar resolusi lebih tinggi.',
        ])->assertRedirect();

        $this->assertDatabaseHas('tb_produk', [
            'id_produk' => $produk->id_produk,
            'status' => Produk::STATUS_DITOLAK,
            'alasan_penolakan' => 'Foto buram, harap unggah gambar resolusi lebih tinggi.',
        ]);

        $this->assertDatabaseHas('notifikasis', [
            'id_user' => $seller->id_user,
            'jenis_notifikasi' => 'moderasi_produk',
        ]);

        // Penjual melihat alasan penolakan di halaman edit, lalu revisi & ajukan ulang -> kembali 'menunggu'
        $this->withSession([SellerContext::SESSION_KEY => $seller->id])
            ->get(route('penjual.produks.edit', $produk))
            ->assertOk()
            ->assertSee('Foto buram, harap unggah gambar resolusi lebih tinggi.');

        $this->withSession([SellerContext::SESSION_KEY => $seller->id])
            ->put(route('penjual.produks.update', $produk), [
                'nama_produk' => 'Jaket Denim Vintage HD',
                'kategori' => 'Pria',
                'ukuran' => 'M, L',
                'warna' => 'Biru Denim',
                'harga' => 420000,
                'stok' => 10,
                'deskripsi' => 'Jaket denim tebal kualitas ekspor dengan foto terbaru.',
            ])
            ->assertRedirect(route('penjual.produks.index'));

        $this->assertDatabaseHas('tb_produk', [
            'id_produk' => $produk->id_produk,
            'status' => Produk::STATUS_MENUNGGU,
            'alasan_penolakan' => null,
        ]);

        // Admin menyetujui produk -> status 'disetujui' + tampil di katalog
        $this->patch(route('admin.moderasi.approve', $produk))
            ->assertRedirect();

        $this->assertDatabaseHas('tb_produk', [
            'id_produk' => $produk->id_produk,
            'status' => Produk::STATUS_DISETUJUI,
        ]);

        $this->get(route('katalog.index'))
            ->assertOk()
            ->assertSee('Jaket Denim Vintage HD');
    }

    public function test_jobdesk_5_dashboard_penjual_menampilkan_jumlah_produk_stok_menipis_pesanan_masuk_dan_pendapatan(): void
    {
        $seller = $this->createSeller('Toko Statistik');
        $buyer = $this->createBuyer('Pelanggan Satu');

        $produkA = $this->createProduk($seller, [
            'nama_produk' => 'Kemeja Flanel',
            'harga' => 200000,
            'stok' => 4, // <= 5 (stok menipis)
            'status' => Produk::STATUS_DISETUJUI,
        ]);

        $produkB = $this->createProduk($seller, [
            'nama_produk' => 'Celana Cargo',
            'harga' => 300000,
            'stok' => 15,
            'status' => Produk::STATUS_DISETUJUI,
        ]);

        $pesanan = Pesanan::create([
            'id_pembeli' => $buyer->id,
            'tanggal_pesan' => now(),
            'status_pesanan' => 'diproses',
            'total_harga' => 700000,
            'alamat_pengiriman' => 'Jl. Asia Afrika No. 10, Bandung',
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan->id,
            'id_produk' => $produkA->id_produk,
            'jumlah' => 2,
            'harga_satuan' => 200000,
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan->id,
            'id_produk' => $produkB->id_produk,
            'jumlah' => 1,
            'harga_satuan' => 300000,
        ]);

        $dashboard = $this->withSession([SellerContext::SESSION_KEY => $seller->id])
            ->get(route('penjual.dashboard'));

        $dashboard->assertOk();
        $dashboard->assertSee('Toko Statistik');
        $dashboard->assertSee('Jumlah Produk');
        $dashboard->assertSee('Stok Menipis');
        $dashboard->assertSee('Pesanan Masuk');
        $dashboard->assertSee('Rp 700.000');
        $dashboard->assertSee('Kemeja Flanel');
    }
}
