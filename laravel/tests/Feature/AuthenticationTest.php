<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use App\Models\Pembeli;
use App\Models\Penjual;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_visiting_the_cart_is_redirected_to_login()
    {
        $this->get('/cart')
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_sees_a_fallback_page_with_a_logout_action_when_no_dashboard_exists()
    {
        $user = User::create([
            'name' => 'Pembeli Tes',
            'email' => 'home@example.test',
            'password' => Hash::make('password123'),
            'role' => 'pembeli',
            'status' => 'aktif',
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Dashboard untuk role ini belum tersedia')
            ->assertSee('Keluar dari akun')
            ->assertSee(route('logout'));
    }

    public function test_login_and_registration_forms_render()
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Senang bertemu kembali')
            ->assertDontSee('Cari gaya favoritmu')
            ->assertDontSee('Kategori produk')
            ->assertSee('Find your')
            ->assertSee('style');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('nama_toko')
            ->assertSee('Daftar sebagai')
            ->assertDontSee('Cari gaya favoritmu')
            ->assertDontSee('Kategori produk')
            ->assertSee('Find your')
            ->assertSee('style');

        $header = view('components.storefront-header')->render();
        $this->assertStringContainsString('Kategori produk', $header);
        $this->assertStringContainsString('category-dots', $header);
    }

    public function test_buyer_registration_creates_user_and_profile_and_logs_them_in()
    {
        $response = $this->post(route('register'), [
            'name' => 'Pembeli Tes',
            'email' => 'pembeli@example.test',
            'role' => 'pembeli',
            'tanggal_lahir' => '2000-01-01',
            'alamat_pengiriman' => 'Jalan Contoh 1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'pembeli@example.test')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'pembeli',
            'status' => 'aktif',
        ]);
        $this->assertDatabaseHas('pembelis', [
            'id_user' => $user->id,
            'alamat_pengiriman' => 'Jalan Contoh 1',
        ]);
        $response->assertRedirect(route('home'));
    }

    public function test_seller_registration_creates_a_seller_profile()
    {
        $response = $this->post(route('register'), [
            'name' => 'Penjual Tes',
            'email' => 'penjual@example.test',
            'role' => 'penjual',
            'nama_toko' => 'Toko Contoh',
            'deskripsi_toko' => 'Deskripsi toko',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'penjual@example.test')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('penjuals', [
            'id_user' => $user->id,
            'nama_toko' => 'Toko Contoh',
        ]);
        $response->assertRedirect(route('penjual.dashboard'));
    }

    public function test_login_redirects_to_the_role_dashboard_when_it_exists_and_logout_clears_session()
    {
        Route::get('/dashboard-pembeli-test', function () {
            return 'dashboard';
        })->name('dashboard.pembeli');
        Route::getRoutes()->refreshNameLookups();
        app('url')->setRoutes(Route::getRoutes());

        $user = User::create([
            'name' => 'Pembeli Tes',
            'email' => 'pembeli@example.test',
            'password' => Hash::make('password123'),
            'role' => 'pembeli',
            'status' => 'aktif',
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect(route('dashboard.pembeli'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_invalid_credentials_and_disabled_accounts_are_rejected_and_five_failures_are_throttled()
    {
        $activeUser = User::create([
            'name' => 'Pembeli Aktif',
            'email' => 'aktif@example.test',
            'password' => Hash::make('password123'),
            'role' => 'pembeli',
            'status' => 'aktif',
        ]);

        User::create([
            'name' => 'Pembeli Nonaktif',
            'email' => 'nonaktif@example.test',
            'password' => Hash::make('password123'),
            'role' => 'pembeli',
            'status' => 'nonaktif',
        ]);

        $this->post(route('login'), [
            'email' => 'nonaktif@example.test',
            'password' => 'password123',
        ])->assertSessionHasErrors(['email' => 'Kredensial salah.']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $response = $this->post(route('login'), [
                'email' => $activeUser->email,
                'password' => 'wrong-password',
            ]);
        }

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            session('errors')->first('email')
        );
    }

    public function test_buyer_profile_can_be_updated_with_photo()
    {
        Storage::fake('public');

        $user = User::create([
            'name' => 'Pembeli Profil',
            'email' => 'profil@example.test',
            'password' => Hash::make('password123'),
            'role' => 'pembeli',
            'status' => 'aktif',
        ]);
        Pembeli::create([
            'id_user' => $user->id,
            'alamat_pengiriman' => 'Alamat lama',
        ]);

        $response = $this->actingAs($user)->put(route('profil.update'), [
            'name' => 'Pembeli Baru',
            'email' => 'profil-baru@example.test',
            'tanggal_lahir' => '2001-05-10',
            'alamat_pengiriman' => 'Alamat baru',
            'foto' => UploadedFile::fake()->image('profil.jpg'),
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Pembeli Baru',
            'email' => 'profil-baru@example.test',
        ]);
        $this->assertDatabaseHas('pembelis', [
            'id_user' => $user->id,
            'alamat_pengiriman' => 'Alamat baru',
            'tanggal_lahir' => '2001-05-10 00:00:00',
        ]);
        $this->assertNotNull($user->fresh()->foto);
        Storage::disk('public')->assertExists($user->fresh()->foto);
    }

    public function test_role_middleware_blocks_wrong_role_and_profile_page_is_available()
    {
        $pembeli = User::create([
            'name' => 'Pembeli',
            'email' => 'role-pembeli@example.test',
            'password' => Hash::make('password123'),
            'role' => 'pembeli',
            'status' => 'aktif',
        ]);
        Pembeli::create(['id_user' => $pembeli->id]);

        $response = $this->actingAs($pembeli)
            ->get(route('profil.edit'))
            ->assertOk()
            ->assertSee('Profil Pembeli');

        $this->assertMatchesRegularExpression(
            '/<\/style>\s*<\/head>\s*<body/s',
            $response->getContent()
        );
        $this->assertStringContainsString('Simpan perubahan', $response->getContent());

        $this->actingAs($pembeli)
            ->get('/penjual/dashboard')
            ->assertForbidden();
    }

    public function test_profile_page_creates_missing_buyer_profile()
    {
        $user = User::create([
            'name' => 'Pembeli Lama',
            'email' => 'pembeli-lama@example.test',
            'password' => Hash::make('password123'),
            'role' => 'pembeli',
            'status' => 'aktif',
        ]);

        $this->actingAs($user)
            ->get(route('profil.edit'))
            ->assertOk()
            ->assertSee('value="Pembeli Lama"', false)
            ->assertSee('pembeli-lama@example.test')
            ->assertSee('Alamat pengiriman');

        $this->assertDatabaseHas('pembelis', ['id_user' => $user->id]);
    }

    public function test_seller_dashboard_renders_with_the_authenticated_sellers_data()
    {
        $user = User::create([
            'name' => 'Penjual Dashboard',
            'email' => 'penjual-dashboard@example.test',
            'password' => Hash::make('password123'),
            'role' => 'penjual',
            'status' => 'aktif',
        ]);
        Penjual::create([
            'id_user' => $user->id,
            'nama_toko' => 'Toko Dashboard',
        ]);

        $this->actingAs($user)
            ->get(route('penjual.dashboard'))
            ->assertOk()
            ->assertSee('Toko Dashboard')
            ->assertSee('Jumlah Produk')
            ->assertSee('Keluar dari akun')
            ->assertSee(route('logout'));
    }

    public function test_seller_profile_can_update_store_information()
    {
        $user = User::create([
            'name' => 'Penjual',
            'email' => 'penjual-profil@example.test',
            'password' => Hash::make('password123'),
            'role' => 'penjual',
            'status' => 'aktif',
        ]);
        Penjual::create([
            'id_user' => $user->id,
            'nama_toko' => 'Toko Lama',
        ]);

        $this->actingAs($user)->put(route('profil.update'), [
            'name' => 'Penjual Baru',
            'email' => 'penjual-profil-baru@example.test',
            'nama_toko' => 'Toko Baru',
            'deskripsi_toko' => 'Deskripsi baru',
            'alamat_toko' => 'Jl. Toko Baru',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('penjuals', [
            'id_user' => $user->id,
            'nama_toko' => 'Toko Baru',
            'alamat_toko' => 'Jl. Toko Baru',
        ]);
    }
}
