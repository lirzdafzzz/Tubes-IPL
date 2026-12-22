<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Produk;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class F2FeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_demo_accounts_and_keeps_16_tables(): void
    {
        $this->seed(DatabaseSeeder::class);

        $tables = collect(DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'"))
            ->pluck('name')
            ->reject(fn ($name) => $name === 'migrations')
            ->values();

        $this->assertCount(16, $tables);

        $admin = User::where('email', 'admin@demo.test')->first();
        $this->assertNotNull($admin);
        $this->assertEquals('admin', $admin->role);
        $this->assertTrue(Hash::check('password', $admin->password));
        $this->assertNotNull($admin->admin);

        $this->assertDatabaseHas('users', ['email' => 'penjual@demo.test', 'role' => 'penjual']);
        $this->assertDatabaseHas('users', ['email' => 'pembeli@demo.test', 'role' => 'pembeli']);
        $this->assertDatabaseHas('tb_produk', [
            'nama_produk' => 'Kemeja Batik Modern Slim',
            'kategori' => 'Wanita',
            'status' => 'disetujui',
        ]);

        foreach ([
            'Wanita' => 'Kemeja Linen Relaxed Fit',
            'Pria' => 'Topi Baseball Twill Polos',
            'Sports' => 'Kaos Olahraga Dry Fit Pria',
            'Anak' => 'Kemeja Batik Anak',
            'Luxury' => 'Jaket Kulit Premium',
            'Beauty' => 'Serum Wajah Vitamin C',
        ] as $kategori => $namaProduk) {
            $this->assertDatabaseHas('tb_produk', [
                'nama_produk' => $namaProduk,
                'kategori' => $kategori,
                'status' => 'disetujui',
            ]);
        }
    }

    public function test_homepage_renders_shared_layout_approved_products_and_search(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('NEW<br>&amp; NOW', false);
        $response->assertSee('Kaos Oversize Cotton Combed');
        $response->assertDontSee('Kaos Graphic Minimalist'); // status menunggu tidak tampil
        foreach ([
            'WANITA',
            'PRIA',
            'SPORTS',
            'ANAK',
            'LUXURY',
            'BEAUTY',
            'Sepatu Heels Wanita',
            'Kemeja Batik Pria Lengan Panjang',
            'Sports Pria',
            'Kemeja Batik Anak',
            'Tas & Dompet',
            'Skincare',
        ] as $menuItem) {
            $response->assertSee($menuItem);
        }
        $response->assertDontSee('Belum ada produk');

        $searchResponse = $this->get('/katalog?q=Denim');
        $searchResponse->assertOk();
        $searchResponse->assertSee('Jaket Denim Trucker Wash');
        preg_match('/<section[^>]*id="search-results"[^>]*>(.*?)<\/section>/s', $searchResponse->getContent(), $searchResults);
        $this->assertNotEmpty($searchResults);
        $this->assertStringContainsString('Jaket Denim Trucker Wash', $searchResults[1]);
        $this->assertStringNotContainsString('Kaos Oversize Cotton Combed', $searchResults[1]);

        $kategoriResponse = $this->get('/katalog?kategori=aksesoris');
        $kategoriResponse->assertOk();
        $kategoriResponse->assertSee('Topi Baseball Twill Polos');
    }

    public function test_all_products_page_lists_approved_products_with_filters_and_sorting(): void
    {
        $this->seed(DatabaseSeeder::class);

        $preview = $this->get('/katalog');
        $preview->assertOk()
            ->assertSee('SHOP NOW &gt;', false)
            ->assertSee('Produk Terlaris')
            ->assertDontSee('Produk Terbaru')
            ->assertDontSee('Semua Produk')
            ->assertSee('href="' . route('katalog.semua') . '"', false);

        $approvedCount = Produk::whereIn('status', ['disetujui', 'active'])->count();
        $allProducts = $this->get('/katalog/semua');
        $allProducts->assertOk()
            ->assertSee('Semua Produk')
            ->assertSee('name="q"', false)
            ->assertSee('name="kategori"', false)
            ->assertSee('name="sort"', false);

        preg_match_all('/class="card h-100 border-0 shadow-sm product-card"/', $allProducts->getContent(), $cards);
        $this->assertCount($approvedCount, $cards[0]);

        $sportsProducts = $this->get('/katalog/semua?kategori=Sports&sort=harga_terendah');
        $sportsProducts->assertOk();
        preg_match('/<main\b[^>]*>(.*?)<\/main>/s', $sportsProducts->getContent(), $main);
        $this->assertNotEmpty($main);
        $this->assertStringContainsString('Kaos Olahraga Dry Fit Pria', $main[1]);
        $this->assertStringNotContainsString('Linen Breeze Midi Dress', $main[1]);
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/admin/dashboard')->assertRedirect('/login');

        $pembeli = User::where('email', 'pembeli@demo.test')->first();
        $this->actingAs($pembeli)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($pembeli)->get('/admin/users')->assertForbidden();

        $penjual = User::where('email', 'penjual@demo.test')->first();
        $this->actingAs($penjual)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_can_view_dashboard_and_manage_users_with_self_protection(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@demo.test')->first();
        $otherAdmin = User::where('email', 'moderator@demo.test')->first();
        $pembeli = User::where('email', 'pembeli@demo.test')->first();

        // 1. Dashboard Admin tampil
        $dash = $this->actingAs($admin)->get('/admin/dashboard');
        $dash->assertOk();
        $dash->assertSee('Dashboard Admin');
        $dash->assertSee('Grafik Penjualan');

        // 2. Kelola User - Filter & Search
        $list = $this->actingAs($admin)->get('/admin/users?role=pembeli&status=nonaktif');
        $list->assertOk();
        $list->assertSee('Fajar Nugroho');
        $list->assertDontSee('Rina Kartika');
        $list->assertDontSee('moderator@demo.test');

        // 3. Edit user & jabatan Admin di tabel admins
        $updateAdmin = $this->actingAs($admin)->put("/admin/users/{$otherAdmin->id}", [
            'name' => 'Nasya Alya Updated',
            'email' => $otherAdmin->email,
            'status' => 'aktif',
            'jabatan' => 'Kepala Moderasi',
        ]);
        $updateAdmin->assertRedirect('/admin/users');
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id, 'name' => 'Nasya Alya Updated']);
        $this->assertDatabaseHas('admins', ['user_id' => $otherAdmin->id, 'jabatan' => 'Kepala Moderasi']);

        // 4. Toggle status user lain berhasil
        $this->actingAs($admin)
            ->patch("/admin/users/{$pembeli->id}/toggle-status")
            ->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $pembeli->id, 'status' => 'nonaktif']);

        // 5. Tidak bisa menonaktifkan atau menghapus akun sendiri
        $this->actingAs($admin)
            ->patch("/admin/users/{$admin->id}/toggle-status")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'status' => 'aktif']);

        $this->actingAs($admin)
            ->delete("/admin/users/{$admin->id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // 6. Menghapus user lain tanpa transaksi terkait berhasil
        $deletableUser = User::where('email', 'tara@demo.test')->first();
        $this->actingAs($admin)
            ->delete("/admin/users/{$deletableUser->id}")
            ->assertRedirect('/admin/users');
        $this->assertDatabaseMissing('users', ['id' => $deletableUser->id]);
    }

    public function test_format_helpers_and_navbar_composer_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame('Rp 1.250.000', format_rupiah(1250000));
        $this->assertSame('04 Des 2026', format_tanggal('2026-12-04'));

        $loginPage = $this->get('/login');
        $loginPage->assertOk();
        $loginPage->assertSee('action="' . route('login') . '"', false);
        $loginPage->assertSee('method="POST"', false);
        $loginPage->assertSee('name="_token"', false);
        $loginPage->assertSee('type="submit"', false);

        $this->post('/login', ['email' => 'salah@demo.test', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->post('/login', ['email' => 'admin@demo.test', 'password' => 'password'])
            ->assertRedirect('/admin/dashboard');
        $this->post('/logout');

        $this->post('/login', ['email' => 'pembeli@demo.test', 'password' => 'password'])
            ->assertRedirect('/');
        $this->post('/logout');

        $this->post('/login', ['email' => 'penjual@demo.test', 'password' => 'password'])
            ->assertRedirect('/penjual/dashboard');

        $admin = User::where('email', 'admin@demo.test')->first();
        $dash = $this->actingAs($admin)->get('/admin/dashboard');
        $dash->assertOk();
        // Badge 2 notifikasi belum dibaca dari DemoDataSeeder tampil di navbar
        $dash->assertSee('>2<', false);
    }
}
