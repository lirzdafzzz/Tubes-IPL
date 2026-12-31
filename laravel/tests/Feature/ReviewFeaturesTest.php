<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\Pembeli;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReviewFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_review_page_uses_database_aggregates_and_rating_filter(): void
    {
        [$buyer, $produk] = $this->seedBuyerAndProduct();
        $otherBuyer = $this->createBuyer();

        Review::create([
            'id_pembeli' => $buyer->pembeli->id,
            'id_produk' => $produk->id_produk,
            'nama_pengulas' => 'Pembeli Lima',
            'rating' => 5,
            'komentar' => 'Ulasan bintang lima.',
            'tanggal_review' => now()->subDay(),
        ]);
        Review::create([
            'id_pembeli' => $otherBuyer->id,
            'id_produk' => $produk->id_produk,
            'nama_pengulas' => 'Pembeli Tiga',
            'rating' => 3,
            'komentar' => 'Ulasan bintang tiga.',
            'tanggal_review' => now(),
        ]);

        $response = $this->get(route('produk.ulasan', [
            'id' => $produk->id_produk,
            'bintang' => 3,
        ]));

        $response->assertOk()
            ->assertSee('4,0')
            ->assertSee('50%')
            ->assertSee('Ulasan bintang tiga.')
            ->assertDontSee('Ulasan bintang lima.')
            ->assertSee('5 Bintang (1)')
            ->assertSee('3 Bintang (1)');
    }

    public function test_eligible_buyer_can_create_update_and_delete_a_review(): void
    {
        [$buyer, $produk] = $this->seedBuyerAndProduct();
        $store = route('produk.ulasan.store', $produk->id_produk);

        $this->actingAs($buyer)->post($store, [
            'rating' => 4,
            'komentar' => 'Produk nyaman dipakai.',
        ])->assertRedirect(route('produk.ulasan', $produk->id_produk));

        $review = Review::where('id_pembeli', $buyer->pembeli->id)->firstOrFail();
        $this->assertSame($buyer->name, $review->nama_pengulas);
        $this->assertSame(4, $review->rating);

        $this->actingAs($buyer)->put(route('produk.ulasan.update', [
            $produk->id_produk,
            $review->id,
        ]), [
            'rating' => 5,
            'komentar' => 'Setelah dicoba, sangat nyaman.',
        ])->assertRedirect(route('produk.ulasan', $produk->id_produk));

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'rating' => 5,
            'komentar' => 'Setelah dicoba, sangat nyaman.',
        ]);

        $this->actingAs($buyer)->delete(route('produk.ulasan.destroy', [
            $produk->id_produk,
            $review->id,
        ]))->assertRedirect(route('produk.ulasan', $produk->id_produk));

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_buyer_without_a_completed_order_and_non_buyer_cannot_review(): void
    {
        [$buyer, $produk] = $this->seedBuyerAndProduct();
        $otherBuyer = $this->createBuyer();

        $this->actingAs(User::findOrFail($otherBuyer->id_user))
            ->post(route('produk.ulasan.store', $produk->id_produk), [
                'rating' => 5,
                'komentar' => 'Tidak berhak.',
            ])->assertForbidden();

        $seller = User::where('role', 'penjual')->firstOrFail();
        $this->actingAs($seller)
            ->post(route('produk.ulasan.store', $produk->id_produk), [
                'rating' => 5,
                'komentar' => 'Bukan pembeli.',
            ])->assertForbidden();

        $this->assertDatabaseMissing('reviews', ['id_produk' => $produk->id_produk]);
    }

    public function test_review_validation_rejects_out_of_range_rating_and_long_comment(): void
    {
        [$buyer, $produk] = $this->seedBuyerAndProduct();

        $this->actingAs($buyer)
            ->post(route('produk.ulasan.store', $produk->id_produk), [
                'rating' => 6,
                'komentar' => str_repeat('x', 1001),
            ])
            ->assertSessionHasErrors(['rating', 'komentar']);

        $this->assertDatabaseMissing('reviews', ['id_produk' => $produk->id_produk]);
    }

    public function test_my_reviews_page_is_for_buyers_and_shows_only_completed_purchase_products(): void
    {
        [$buyer, $produk] = $this->seedBuyerAndProduct();
        $otherBuyer = $this->createBuyer();
        $produkLain = $this->createProduct($produk, 'Produk Pembeli Lain');
        $this->createCompletedOrder($otherBuyer, $produkLain);

        $this->get('/ulasan-saya')->assertRedirect('/login');

        $page = $this->actingAs($buyer)->get('/ulasan-saya');
        $page->assertOk()
            ->assertSee($produk->nama_produk)
            ->assertSee('Beri Ulasan')
            ->assertSee('Tambah Foto/Video')
            ->assertSee('Segera hadir')
            ->assertDontSee('type="file"', false)
            ->assertDontSee($produkLain->nama_produk);

        $seller = User::where('role', 'penjual')->firstOrFail();
        $this->actingAs($seller)->get('/ulasan-saya')->assertForbidden();
    }

    public function test_modal_store_returns_to_my_reviews_and_shows_review_actions(): void
    {
        [$buyer, $produk] = $this->seedBuyerAndProduct();

        $this->actingAs($buyer)->post(route('produk.ulasan.store', $produk->id_produk), [
            'rating' => 5,
            'komentar' => 'Sepatu nyaman dipakai.',
            'produk_id' => $produk->id_produk,
            'kembali_ke' => 'ulasan-saya',
        ])->assertRedirect(route('ulasan-saya'));

        $this->get('/ulasan-saya')
            ->assertOk()
            ->assertSee('Ulasan Telah Diberikan')
            ->assertSee('Ubah')
            ->assertSee('Hapus');

        $review = Review::where('id_pembeli', $buyer->pembeli->id)
            ->where('id_produk', $produk->id_produk)
            ->firstOrFail();
        $this->actingAs($buyer)
            ->delete(route('ulasan-saya.destroy', $review->id))
            ->assertRedirect(route('ulasan-saya'));

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    private function seedBuyerAndProduct(): array
    {
        $this->seed(DatabaseSeeder::class);
        $buyer = User::where('role', 'pembeli')->firstOrFail();
        $produk = $this->createProduct(Produk::firstOrFail(), 'Produk untuk Uji Review');
        $this->createCompletedOrder($buyer->pembeli, $produk);

        return [$buyer, $produk];
    }

    private function createProduct(Produk $reference, string $name): Produk
    {
        return Produk::create([
            'id_penjual' => $reference->id_penjual,
            'nama_produk' => $name,
            'kategori' => 'Sports',
            'ukuran' => 'All Size',
            'warna' => 'Hijau',
            'harga' => 100000,
            'stok' => 10,
            'deskripsi' => 'Produk untuk pengujian fitur ulasan.',
            'status' => 'disetujui',
        ]);
    }

    private function createCompletedOrder(Pembeli $buyer, Produk $produk): void
    {
        $pesanan = Pesanan::create([
            'id_pembeli' => $buyer->id,
            'tanggal_pesan' => now(),
            'status_pesanan' => 'selesai',
            'total_harga' => $produk->harga,
            'alamat_pengiriman' => 'Bandung',
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan->id,
            'id_produk' => $produk->id_produk,
            'jumlah' => 1,
            'harga_satuan' => $produk->harga,
        ]);
    }

    private function createBuyer(): Pembeli
    {
        $user = User::create([
            'name' => 'Pembeli Lain',
            'email' => Str::uuid() . '@example.test',
            'password' => Hash::make('password'),
            'role' => 'pembeli',
            'status' => 'aktif',
        ]);

        return Pembeli::create(['id_user' => $user->id]);
    }
}
