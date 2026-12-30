<?php

namespace Tests\Feature;

use App\Models\ItemKeranjang;
use App\Models\Keranjang;
use App\Models\Pembeli;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_creates_order_snapshots_and_reserves_stock(): void
    {
        [$user, $pembeli, $produk, $keranjang] = $this->createBuyerWithProduct(5);
        ItemKeranjang::create([
            'id_keranjang' => $keranjang->id,
            'id_produk' => $produk->id_produk,
            'jumlah' => 2,
            'subtotal' => '25000.00',
        ]);

        $response = $this->actingAs($user)->post(route('checkout.proses'), [
            'alamat_pengiriman' => 'Jl. Contoh No. 1',
        ]);

        $pesanan = Pesanan::where('id_pembeli', $pembeli->id)->firstOrFail();

        $response->assertRedirect(route('pembayaran.index', $pesanan));
        $this->actingAs($user)
            ->get(route('pembayaran.index', $pesanan))
            ->assertOk()
            ->assertSee('Nomor pesanan')
            ->assertSee('#' . $pesanan->id);
        $this->assertDatabaseHas('notifikasis', [
            'id_user' => DB::table('penjuals')->value('id_user'),
            'jenis_notifikasi' => 'pesanan_baru',
            'isi_pesan' => "Pesanan #{$pesanan->id} baru menunggu diproses.",
        ]);
        $this->assertDatabaseHas('pesanans', [
            'id_pembeli' => $pembeli->id,
            'status_pesanan' => 'menunggu_pembayaran',
            'total_harga' => '25000.00',
            'alamat_pengiriman' => 'Jl. Contoh No. 1',
        ]);
        $this->assertDatabaseHas('detail_pesanans', [
            'id_produk' => $produk->id_produk,
            'jumlah' => 2,
            'harga_satuan' => '12500.00',
        ]);
        $this->assertDatabaseHas('tb_produk', [
            'id_produk' => $produk->id_produk,
            'stok' => 3,
        ]);
        $this->assertDatabaseCount('item_keranjangs', 0);
    }

    public function test_checkout_with_insufficient_stock_keeps_cart_and_inventory_unchanged(): void
    {
        [$user, , $produk, $keranjang] = $this->createBuyerWithProduct(1);
        ItemKeranjang::create([
            'id_keranjang' => $keranjang->id,
            'id_produk' => $produk->id_produk,
            'jumlah' => 2,
            'subtotal' => '25000.00',
        ]);

        $response = $this->actingAs($user)->from(route('checkout.index'))->post(route('checkout.proses'), [
            'alamat_pengiriman' => 'Jl. Contoh No. 1',
        ]);

        $response->assertRedirect(route('checkout.index'));
        $response->assertSessionHasErrors('stok');
        $this->assertDatabaseCount('pesanans', 0);
        $this->assertDatabaseCount('item_keranjangs', 1);
        $this->assertDatabaseHas('tb_produk', [
            'id_produk' => $produk->id_produk,
            'stok' => 1,
        ]);
    }

    public function test_cart_rejects_products_from_another_seller(): void
    {
        [$user, , $existingProduct, $keranjang] = $this->createBuyerWithProduct(5);
        $sellerUserId = $this->createUser('seller-two@example.test', 'penjual');
        $sellerId = DB::table('penjuals')->insertGetId([
            'id_user' => $sellerUserId,
            'nama_toko' => 'Toko Dua',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $product = $this->createProduct($sellerId, 5);
        ItemKeranjang::create([
            'id_keranjang' => $keranjang->id,
            'id_produk' => $existingProduct->id_produk,
            'jumlah' => 1,
            'subtotal' => '12500.00',
        ]);

        $response = $this->actingAs($user)
            ->from(route('cart.index'))
            ->post(route('cart.tambah', $product->id_produk), ['jumlah' => 1]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHasErrors('id_produk');
        $this->assertDatabaseCount('item_keranjangs', 1);
    }

    private function createBuyerWithProduct(int $stok): array
    {
        $user = User::findOrFail($this->createUser('buyer@example.test'));
        $pembeli = Pembeli::create(['id_user' => $user->id]);
        $sellerId = DB::table('penjuals')->insertGetId([
            'id_user' => $this->createUser('seller@example.test', 'penjual'),
            'nama_toko' => 'Toko Satu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $produk = $this->createProduct($sellerId, $stok);
        $keranjang = Keranjang::create([
            'id_pembeli' => $pembeli->id,
            'tanggal_dibuat' => now(),
        ]);

        return [$user, $pembeli, $produk, $keranjang];
    }

    private function createUser(string $email, string $role = 'pembeli'): int
    {
        return DB::table('users')->insertGetId([
            'name' => 'Test User',
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => $role,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createProduct(int $sellerId, int $stok): Produk
    {
        return Produk::create([
            'id_penjual' => $sellerId,
            'nama_produk' => 'Kaos Dasar',
            'kategori' => 'Pria',
            'ukuran' => 'S,M,L',
            'warna' => null,
            'harga' => '12500.00',
            'stok' => $stok,
            'deskripsi' => 'Kaos untuk pengujian.',
            'status' => 'disetujui',
        ]);
    }
}
