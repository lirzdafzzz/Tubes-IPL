<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\Laporan;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class LaporanFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_laporan_menghitung_status_periode_produk_dan_rekap_penjual(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();
        $buyer = Pembeli::firstOrFail();
        $sellerOne = Penjual::firstOrFail();
        $sellerTwo = $this->createSeller('Toko Dua');
        $produkSatu = $this->createProduct($sellerOne, 'Produk Satu');
        $produkDua = $this->createProduct($sellerTwo, 'Produk Dua');

        $this->createOrder($buyer, '2026-12-10 09:00:00', 'dibayar', 100000, [
            [$produkSatu, 2, 50000],
        ]);
        $this->createOrder($buyer, '2026-12-10 13:00:00', 'selesai', 140000, [
            [$produkSatu, 1, 50000],
            [$produkDua, 1, 90000],
        ]);
        $this->createOrder($buyer, '2026-12-10 15:00:00', 'menunggu_verifikasi', 999999, [
            [$produkSatu, 10, 99999],
        ]);
        $this->createOrder($buyer, '2026-12-11 09:00:00', 'dibayar', 888888, [
            [$produkSatu, 10, 88888],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.laporan-f6.index', [
                'periode_awal' => '2026-12-10',
                'periode_akhir' => '2026-12-10',
            ]))
            ->assertOk()
            ->assertSee('Produk Satu')
            ->assertSee('Produk Dua')
            ->assertSee('Rp 240.000')
            ->assertSee('10 Des 2026')
            ->assertSee('Rekap per Penjual');

        $this->assertDatabaseCount('laporans', 4);
        $this->assertDatabaseHas('laporans', [
            'id_user' => $admin->id,
            'id_penjual' => null,
            'id_admin' => $admin->admin->id,
            'jenis' => 'transaksi',
            'total_transaksi' => 2,
            'total_pendapatan' => 240000,
        ]);
        $this->assertSame('2026-12-10', Laporan::firstOrFail()->periode_awal->toDateString());
        $this->assertSame('2026-12-10', Laporan::firstOrFail()->periode_akhir->toDateString());
        $this->assertDatabaseHas('laporans', ['jenis' => 'pendapatan']);
        $this->assertDatabaseHas('laporans', ['jenis' => 'produk_terlaris']);
        $this->assertDatabaseHas('laporans', ['jenis' => 'per_penjual']);
    }

    public function test_empty_period_displays_zero_and_unfiltered_page_does_not_save_history(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.laporan-f6.index'))
            ->assertOk()
            ->assertSee('Rp 0')
            ->assertSee('Pilih periode untuk membuat laporan.');
        $this->assertDatabaseCount('laporans', 0);

        $this->get(route('admin.laporan-f6.index', [
            'periode_awal' => '2020-01-01',
            'periode_akhir' => '2020-01-31',
        ]))
            ->assertOk()
            ->assertSee('Rp 0')
            ->assertSee('0</div>', false);
        $this->assertDatabaseCount('laporans', 4);
        $this->assertDatabaseHas('laporans', [
            'jenis' => 'transaksi',
            'total_transaksi' => 0,
            'total_pendapatan' => 0,
        ]);
    }

    public function test_seller_laporan_only_uses_its_own_product_lines(): void
    {
        $this->seed(DatabaseSeeder::class);
        $sellerUser = User::where('role', 'penjual')->firstOrFail();
        $buyer = Pembeli::firstOrFail();
        $sellerOwn = $sellerUser->penjual;
        $sellerOther = $this->createSeller('Toko Lain');
        $produkSendiri = $this->createProduct($sellerOwn, 'Produk Milik Saya');
        $produkLain = $this->createProduct($sellerOther, 'Produk Toko Lain');
        $this->createOrder($buyer, '2026-12-10 09:00:00', 'diproses', 180000, [
            [$produkSendiri, 2, 40000],
            [$produkLain, 1, 100000],
        ]);

        $this->actingAs($sellerUser)
            ->get(route('penjual.laporan', [
                'periode_awal' => '2026-12-10',
                'periode_akhir' => '2026-12-10',
            ]))
            ->assertOk()
            ->assertSee('Produk Milik Saya')
            ->assertDontSee('Produk Toko Lain')
            ->assertSee('Rp 80.000');

        $this->assertDatabaseCount('laporans', 4);
        $this->assertDatabaseHas('laporans', [
            'id_user' => $sellerUser->id,
            'id_penjual' => $sellerOwn->id,
            'id_admin' => null,
            'jenis' => 'per_penjual',
            'total_transaksi' => 1,
            'total_pendapatan' => 80000,
        ]);

        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->get(route('penjual.laporan'))->assertForbidden();
    }

    public function test_laporan_filter_requires_valid_ordered_date_range(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.laporan-f6.index', [
                'periode_awal' => '2026-12-11',
                'periode_akhir' => '2026-12-10',
            ]))
            ->assertSessionHasErrors('periode_akhir');

        $this->assertDatabaseCount('laporans', 0);
    }

    public function test_only_admin_can_open_platform_report(): void
    {
        $this->seed(DatabaseSeeder::class);
        $seller = User::where('role', 'penjual')->firstOrFail();
        $buyer = User::where('role', 'pembeli')->firstOrFail();

        $this->get(route('admin.laporan-f6.index'))->assertRedirect('/login');
        $this->actingAs($seller)->get(route('admin.laporan-f6.index'))->assertForbidden();
        $this->actingAs($buyer)->get(route('admin.laporan-f6.index'))->assertForbidden();
    }

    public function test_admin_can_download_filtered_pdf_and_csv_and_history_records_the_format(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();
        $seller = Penjual::firstOrFail();
        $buyer = Pembeli::firstOrFail();
        $produk = $this->createProduct($seller, 'Produk Ekspor Admin');
        $this->createOrder($buyer, '2026-12-10 09:00:00', 'dibayar', 75000, [
            [$produk, 1, 75000],
        ]);
        $filter = ['periode_awal' => '2026-12-10', 'periode_akhir' => '2026-12-10'];

        $this->actingAs($admin)
            ->get(route('admin.laporan-f6.index', $filter))
            ->assertOk()
            ->assertSee(route('admin.laporan-f6.pdf', $filter))
            ->assertSee(route('admin.laporan-f6.csv', $filter));

        $csvResponse = $this->get(route('admin.laporan-f6.csv', $filter));
        $csvResponse->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $csv = $csvResponse->streamedContent();
        $this->assertStringContainsString('Produk Ekspor Admin', $csv);
        $this->assertStringContainsString('Rp 75.000', $csv);

        $pdfResponse = $this->get(route('admin.laporan-f6.pdf', $filter));
        $pdfResponse->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertSame(0, strpos($pdfResponse->getContent(), '%PDF-'));

        $this->assertSame(4, Laporan::where('format', 'csv')->count());
        $this->assertSame(4, Laporan::where('format', 'pdf')->count());
    }

    public function test_seller_exports_only_its_own_products_and_history_scope(): void
    {
        $this->seed(DatabaseSeeder::class);
        $sellerUser = User::where('role', 'penjual')->firstOrFail();
        $buyer = Pembeli::firstOrFail();
        $sellerOwn = $sellerUser->penjual;
        $sellerOther = $this->createSeller('Toko Ekspor Lain');
        $produkSendiri = $this->createProduct($sellerOwn, 'Produk Ekspor Sendiri');
        $produkLain = $this->createProduct($sellerOther, 'Produk Ekspor Toko Lain');
        $this->createOrder($buyer, '2026-12-10 09:00:00', 'selesai', 90000, [
            [$produkSendiri, 1, 40000],
            [$produkLain, 1, 50000],
        ]);
        $filter = ['periode_awal' => '2026-12-10', 'periode_akhir' => '2026-12-10'];

        $csvResponse = $this->actingAs($sellerUser)
            ->get(route('penjual.laporan.csv', $filter + ['id_penjual' => $sellerOther->id]));
        $csvResponse->assertOk();
        $csv = $csvResponse->streamedContent();
        $this->assertStringContainsString('Produk Ekspor Sendiri', $csv);
        $this->assertStringNotContainsString('Produk Ekspor Toko Lain', $csv);
        $this->assertStringContainsString('Rp 40.000', $csv);
        $this->assertDatabaseHas('laporans', [
            'id_user' => $sellerUser->id,
            'id_penjual' => $sellerOwn->id,
            'format' => 'csv',
        ]);

        $pdfResponse = $this->get(route('penjual.laporan.pdf', $filter));
        $pdfResponse->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    private function createSeller(string $storeName): Penjual
    {
        $user = User::create([
            'name' => $storeName,
            'email' => Str::uuid() . '@seller.test',
            'password' => Hash::make('password'),
            'role' => 'penjual',
            'status' => 'aktif',
        ]);

        return Penjual::create([
            'id_user' => $user->id,
            'nama_toko' => $storeName,
        ]);
    }

    private function createProduct(Penjual $seller, string $name): Produk
    {
        return Produk::create([
            'id_penjual' => $seller->id,
            'nama_produk' => $name,
            'kategori' => 'Sports',
            'ukuran' => 'All Size',
            'warna' => 'Biru',
            'harga' => 100000,
            'stok' => 20,
            'deskripsi' => 'Produk laporan pengujian.',
            'status' => 'disetujui',
        ]);
    }

    private function createOrder(
        Pembeli $buyer,
        string $tanggal,
        string $status,
        int $total,
        array $items
    ): void {
        $pesanan = Pesanan::create([
            'id_pembeli' => $buyer->id,
            'tanggal_pesan' => $tanggal,
            'status_pesanan' => $status,
            'total_harga' => $total,
            'alamat_pengiriman' => 'Bandung',
        ]);

        foreach ($items as [$produk, $jumlah, $hargaSatuan]) {
            DetailPesanan::create([
                'id_pesanan' => $pesanan->id,
                'id_produk' => $produk->id_produk,
                'jumlah' => $jumlah,
                'harga_satuan' => $hargaSatuan,
            ]);
        }
    }
}
