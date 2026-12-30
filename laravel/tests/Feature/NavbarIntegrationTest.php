<?php

namespace Tests\Feature;

use App\Models\ItemKeranjang;
use App\Models\Keranjang;
use App\Models\Notifikasi;
use App\Models\Pembeli;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NavbarIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_catalog_login_and_registration_links(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('href="' . route('katalog.index') . '"', false)
            ->assertSee('href="' . route('login') . '"', false)
            ->assertSee('href="' . route('register') . '"', false)
            ->assertDontSee('href="' . route('cart.index') . '"', false)
            ->assertDontSee('href="' . route('notifikasis.index') . '"', false)
            ->assertSee('SEMUA PRODUK')
            ->assertSee('CHO');
    }

    public function test_buyer_sees_owned_cart_and_unread_notification_counts(): void
    {
        $buyer = $this->createUser('buyer@example.test', 'pembeli');
        $buyerProfile = Pembeli::create(['id_user' => $buyer->id]);
        $otherBuyer = $this->createUser('other-buyer@example.test', 'pembeli');
        $otherBuyerProfile = Pembeli::create(['id_user' => $otherBuyer->id]);
        $seller = $this->createUser('seller@example.test', 'penjual');
        $sellerId = DB::table('penjuals')->insertGetId([
            'id_user' => $seller->id,
            'nama_toko' => 'Toko Navbar',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $product = $this->createProduct($sellerId, 'Produk Navbar');
        $buyerCart = Keranjang::create([
            'id_pembeli' => $buyerProfile->id,
            'tanggal_dibuat' => now(),
        ]);
        $otherCart = Keranjang::create([
            'id_pembeli' => $otherBuyerProfile->id,
            'tanggal_dibuat' => now(),
        ]);
        ItemKeranjang::create([
            'id_keranjang' => $buyerCart->id,
            'id_produk' => $product->id_produk,
            'jumlah' => 3,
            'subtotal' => '37500.00',
        ]);
        ItemKeranjang::create([
            'id_keranjang' => $otherCart->id,
            'id_produk' => $product->id_produk,
            'jumlah' => 8,
            'subtotal' => '100000.00',
        ]);
        $this->createNotification($buyer, false);
        $this->createNotification($buyer, false);
        $this->createNotification($buyer, true);
        $this->createNotification($otherBuyer, false);

        $this->actingAs($buyer)
            ->get('/')
            ->assertOk()
            ->assertSee('href="' . route('katalog.index') . '"', false)
            ->assertSee('href="' . route('cart.index') . '"', false)
            ->assertSee('href="' . route('pembeli.pesanan.index') . '"', false)
            ->assertSee('href="' . route('notifikasis.index') . '"', false)
            ->assertSee('aria-label="Jumlah item keranjang: 3"', false)
            ->assertSee('aria-label="Notifikasi belum dibaca: 2"', false)
            ->assertDontSee('Dashboard Penjual')
            ->assertDontSee('>8</span>', false);
    }

    public function test_seller_sees_dashboard_and_their_unread_notification_count_without_cart(): void
    {
        $seller = $this->createUser('seller@example.test', 'penjual');
        $other = $this->createUser('buyer@example.test', 'pembeli');
        $this->createNotification($seller, false);
        $this->createNotification($seller, true);
        $this->createNotification($other, false);

        $this->actingAs($seller)
            ->get('/')
            ->assertOk()
            ->assertSee('href="' . route('penjual.dashboard') . '"', false)
            ->assertSee('href="' . route('penjual.pesanan.index') . '"', false)
            ->assertSee('href="' . route('notifikasis.index') . '"', false)
            ->assertSee('aria-label="Notifikasi belum dibaca: 1"', false)
            ->assertDontSee('aria-label="Jumlah item keranjang:', false)
            ->assertDontSee('href="' . route('cart.index') . '"', false)
            ->assertDontSee('href="' . route('admin.dashboard') . '"', false);
    }

    public function test_admin_sees_admin_access_and_account_but_no_notification_menu(): void
    {
        $admin = $this->createUser('admin@example.test', 'admin');
        $this->createNotification($admin, false);

        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee('href="' . route('admin.dashboard') . '"', false)
            ->assertSee('Menu akun Admin Uji')
            ->assertSee('Akun')
            ->assertDontSee('Notifikasi')
            ->assertDontSee('aria-label="Notifikasi belum dibaca:', false)
            ->assertDontSee('href="' . route('cart.index') . '"', false);
    }

    public function test_catalog_search_and_legacy_q_parameter_remain_available_in_navbar(): void
    {
        $seller = $this->createUser('seller@example.test', 'penjual');
        $sellerId = DB::table('penjuals')->insertGetId([
            'id_user' => $seller->id,
            'nama_toko' => 'Toko Pencarian',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->createProduct($sellerId, 'KaosTarget');
        $this->createProduct($sellerId, 'JaketLegacy');

        $this->get(route('katalog.index', ['search' => 'KaosTarget']))
            ->assertOk()
            ->assertSee('name="search"', false)
            ->assertSee('value="KaosTarget"', false)
            ->assertSee('KaosTarget')
            ->assertDontSee('JaketLegacy');

        $this->get(route('katalog.index', ['q' => 'JaketLegacy']))
            ->assertOk()
            ->assertSee('name="search"', false)
            ->assertSee('value="JaketLegacy"', false)
            ->assertSee('JaketLegacy')
            ->assertDontSee('KaosTarget');
    }

    private function createNotification(User $user, bool $read): Notifikasi
    {
        return Notifikasi::create([
            'id_user' => $user->id,
            'jenis_notifikasi' => 'pembayaran',
            'isi_pesan' => 'Notifikasi uji navbar.',
            'status_baca' => $read,
            'tanggal_kirim' => now(),
        ]);
    }

    private function createProduct(int $sellerId, string $name): Produk
    {
        return Produk::create([
            'id_penjual' => $sellerId,
            'nama_produk' => $name,
            'kategori' => 'Pria',
            'ukuran' => 'S,M,L',
            'warna' => null,
            'harga' => '12500.00',
            'stok' => 10,
            'deskripsi' => 'Produk untuk pengujian navbar.',
            'status' => 'disetujui',
        ]);
    }

    private function createUser(string $email, string $role): User
    {
        $userId = DB::table('users')->insertGetId([
            'name' => ucfirst($role) . ' Uji',
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => $role,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return User::findOrFail($userId);
    }
}
