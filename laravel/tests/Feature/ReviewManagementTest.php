<?php

namespace Tests\Feature;

use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Produk;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReviewManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_only_sees_and_replies_to_reviews_for_their_own_products(): void
    {
        [$seller, $reviewOwn, $reviewForeign] = $this->seedSellerReviews();

        $this->actingAs($seller)
            ->get(route('penjual.reviews.index'))
            ->assertOk()
            ->assertSee($reviewOwn->produk->nama_produk)
            ->assertSee('Balas Ulasan')
            ->assertSee('maxlength="500"', false)
            ->assertDontSee($reviewForeign->produk->nama_produk);

        $buyer = User::where('role', 'pembeli')->firstOrFail();
        $this->actingAs($buyer)->get(route('penjual.reviews.index'))->assertForbidden();

        $this->actingAs($seller)
            ->put(route('penjual.reviews.balas', $reviewOwn->id), [
                'review_id' => $reviewOwn->id,
                'balasan' => 'Terima kasih sudah memberikan ulasan.',
            ])
            ->assertRedirect(route('penjual.reviews.index'));

        $this->assertDatabaseHas('reviews', [
            'id' => $reviewOwn->id,
            'balasan' => 'Terima kasih sudah memberikan ulasan.',
        ]);
        $this->assertNotNull($reviewOwn->fresh()->balasan_at);

        $this->actingAs($seller)
            ->put(route('penjual.reviews.balas', $reviewForeign->id), [
                'review_id' => $reviewForeign->id,
                'balasan' => 'Tidak berhak membalas.',
            ])
            ->assertForbidden();
    }

    public function test_seller_reply_requires_text_of_at_most_500_characters(): void
    {
        [$seller, $review] = $this->seedSellerReviews();

        $this->actingAs($seller)
            ->put(route('penjual.reviews.balas', $review->id), [
                'review_id' => $review->id,
                'balasan' => str_repeat('x', 501),
            ])
            ->assertSessionHasErrors('balasan');

        $this->assertDatabaseMissing('reviews', [
            'id' => $review->id,
            'balasan' => str_repeat('x', 501),
        ]);
    }

    public function test_admin_can_filter_hide_show_and_delete_reviews_with_required_reasons(): void
    {
        [$admin, $review] = $this->seedAdminReview();
        $hideUrl = route('admin.reviews.sembunyikan', $review->id);

        $this->actingAs($admin)
            ->get(route('admin.reviews.index', ['status' => 'tampil']))
            ->assertOk()
            ->assertSee('Kelola Review')
            ->assertSee($review->produk->nama_produk)
            ->assertSee($review->pembeli->user->name)
            ->assertSee('Filter Status')
            ->assertSee('name="alasan"', false)
            ->assertSee('data-review-aksi="hapus"', false);

        $this->actingAs($admin)
            ->patch($hideUrl, [
                'review_id' => $review->id,
                'aksi' => 'sembunyikan',
            ])
            ->assertSessionHasErrors('alasan');
        $this->assertSame('tampil', $review->fresh()->status);

        $this->actingAs($admin)
            ->patch($hideUrl, [
                'review_id' => $review->id,
                'aksi' => 'sembunyikan',
                'alasan' => 'Komentar berisi informasi pribadi.',
            ])
            ->assertRedirect(route('admin.reviews.index'));

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'status' => 'disembunyikan',
            'alasan_moderasi' => 'Komentar berisi informasi pribadi.',
        ]);
        $this->actingAs($admin)
            ->get(route('admin.reviews.index', ['status' => 'tampil']))
            ->assertDontSee($review->produk->nama_produk);
        $this->get(route('produk.ulasan', $review->id_produk))
            ->assertOk()
            ->assertSee('0 Ulasan')
            ->assertDontSee('Ulasan untuk pengujian.');

        $this->actingAs($admin)
            ->patch(route('admin.reviews.tampilkan', $review->id))
            ->assertRedirect(route('admin.reviews.index'));
        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'status' => 'tampil',
            'alasan_moderasi' => null,
        ]);
        $this->get(route('produk.ulasan', $review->id_produk))
            ->assertOk()
            ->assertSee('1 Ulasan')
            ->assertSee('Ulasan untuk pengujian.');

        $deleteUrl = route('admin.reviews.destroy', $review->id);
        $this->actingAs($admin)
            ->delete($deleteUrl, [
                'review_id' => $review->id,
                'aksi' => 'hapus',
            ])
            ->assertSessionHasErrors('alasan');
        $this->assertDatabaseHas('reviews', ['id' => $review->id]);

        $this->actingAs($admin)
            ->delete($deleteUrl, [
                'review_id' => $review->id,
                'aksi' => 'hapus',
                'alasan' => 'Ulasan melanggar kebijakan.',
            ])
            ->assertRedirect(route('admin.reviews.index'));
        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_only_admin_can_open_moderation_page(): void
    {
        $this->seed(DatabaseSeeder::class);
        $seller = User::where('role', 'penjual')->firstOrFail();
        $buyer = User::where('role', 'pembeli')->firstOrFail();

        $this->get(route('admin.reviews.index'))->assertRedirect('/login');
        $this->actingAs($seller)->get(route('admin.reviews.index'))->assertForbidden();
        $this->actingAs($buyer)->get(route('admin.reviews.index'))->assertForbidden();
    }

    private function seedSellerReviews(): array
    {
        $this->seed(DatabaseSeeder::class);
        $seller = User::where('role', 'penjual')->firstOrFail();
        $buyer = Pembeli::firstOrFail();
        $ownProduct = $this->createProduct($seller, 'Produk Toko Sendiri');
        $otherSeller = $this->createSeller();
        $foreignProduct = $this->createProduct($otherSeller, 'Produk Toko Lain');

        $reviewOwn = $this->createReview($buyer, $ownProduct);
        $reviewForeign = $this->createReview($buyer, $foreignProduct);

        return [$seller, $reviewOwn, $reviewForeign];
    }

    private function seedAdminReview(): array
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();
        $buyer = Pembeli::firstOrFail();
        $seller = User::where('role', 'penjual')->firstOrFail();
        $product = $this->createProduct($seller, 'Produk Moderasi Admin');

        return [$admin, $this->createReview($buyer, $product)];
    }

    private function createReview(Pembeli $buyer, Produk $product): Review
    {
        return Review::create([
            'id_pembeli' => $buyer->id,
            'id_produk' => $product->id_produk,
            'nama_pengulas' => $buyer->user->name,
            'rating' => 4,
            'komentar' => 'Ulasan untuk pengujian.',
            'tanggal_review' => now(),
        ]);
    }

    private function createSeller(): User
    {
        $user = User::create([
            'name' => 'Penjual Lain',
            'email' => Str::uuid() . '@seller.test',
            'password' => Hash::make('password'),
            'role' => 'penjual',
            'status' => 'aktif',
        ]);

        Penjual::create([
            'id_user' => $user->id,
            'nama_toko' => 'Toko Pengujian',
        ]);

        return $user;
    }

    private function createProduct(User $seller, string $name): Produk
    {
        $penjual = $seller->penjual;

        return Produk::create([
            'id_penjual' => $penjual->id,
            'nama_produk' => $name,
            'kategori' => 'Sports',
            'ukuran' => 'All Size',
            'warna' => 'Biru',
            'harga' => 150000,
            'stok' => 5,
            'deskripsi' => 'Produk untuk uji kepemilikan review.',
            'status' => 'disetujui',
        ]);
    }
}
