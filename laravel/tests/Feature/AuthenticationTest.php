<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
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
}
