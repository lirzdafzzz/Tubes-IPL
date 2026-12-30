<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Services\ExpireUnpaidPesananService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class ExpireUnpaidPesananTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_order_before_24_hour_deadline_is_not_cancelled(): void
    {
        Carbon::setTestNow('2026-12-30 22:00:00');
        [, , $pesanan, $products] = $this->createOrder(now()->subHours(24)->addSecond());

        $this->runExpiryCommand(0);

        $this->assertOrderStillReserved($pesanan, $products);
        $this->assertDatabaseCount('notifikasis', 0);
    }

    public function test_order_at_exact_24_hour_deadline_is_cancelled_and_stock_is_restored(): void
    {
        Carbon::setTestNow('2026-12-30 22:00:00');
        [$buyer, $seller, $pesanan, $products] = $this->createOrder(
            now()->subHours(24),
            [
                ['name' => 'Kaos', 'quantity' => 2, 'stock' => 3],
                ['name' => 'Celana', 'quantity' => 1, 'stock' => 4],
            ]
        );

        $this->runExpiryCommand(1);

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'kadaluarsa',
        ]);
        $this->assertDatabaseHas('tb_produk', [
            'id_produk' => $products['Kaos']->id_produk,
            'stok' => 5,
        ]);
        $this->assertDatabaseHas('tb_produk', [
            'id_produk' => $products['Celana']->id_produk,
            'stok' => 5,
        ]);
        $this->assertDatabaseHas('notifikasis', [
            'id_user' => $buyer->id,
            'jenis_notifikasi' => 'pesanan_kadaluarsa',
            'isi_pesan' => "Pesanan #{$pesanan->id} dibatalkan otomatis karena melewati batas 24 jam pembayaran.",
        ]);
        $this->assertDatabaseMissing('notifikasis', [
            'id_user' => $seller->id,
            'jenis_notifikasi' => 'pesanan_kadaluarsa',
        ]);
    }

    public function test_order_older_than_24_hours_is_cancelled(): void
    {
        Carbon::setTestNow('2026-12-30 22:00:00');
        [, , $pesanan, $products] = $this->createOrder(now()->subHours(24)->subSecond());

        $this->runExpiryCommand(1);

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'kadaluarsa',
        ]);
        $this->assertDatabaseHas('tb_produk', [
            'id_produk' => $products['Produk']->id_produk,
            'stok' => 6,
        ]);
    }

    public function test_order_with_any_stored_proof_is_protected_even_if_payment_was_rejected(): void
    {
        Carbon::setTestNow('2026-12-30 22:00:00');
        [, , $pesanan, $products] = $this->createOrder(now()->subHours(25));
        $this->createPayment($pesanan, 'ditolak', 'pembayaran/bukti-ditolak.pdf');

        $this->runExpiryCommand(0);

        $this->assertOrderStillReserved($pesanan, $products);
        $this->assertDatabaseCount('notifikasis', 0);
    }

    public function test_orders_waiting_for_verification_or_valid_payment_are_protected(): void
    {
        Carbon::setTestNow('2026-12-30 22:00:00');
        [, , $waitingOrder, $waitingProducts] = $this->createOrder(now()->subHours(25));
        [, , $validOrder, $validProducts] = $this->createOrder(now()->subHours(26));
        $this->createPayment($waitingOrder, 'menunggu_verifikasi');
        $this->createPayment($validOrder, 'valid');

        $this->runExpiryCommand(0);

        $this->assertOrderStillReserved($waitingOrder, $waitingProducts);
        $this->assertOrderStillReserved($validOrder, $validProducts);
        $this->assertDatabaseCount('notifikasis', 0);
    }

    public function test_running_command_repeatedly_restores_stock_and_notifies_only_once(): void
    {
        Carbon::setTestNow('2026-12-30 22:00:00');
        [$buyer, , $pesanan, $products] = $this->createOrder(
            now()->subHours(25),
            [['name' => 'Produk', 'quantity' => 3, 'stock' => 7]]
        );

        $this->runExpiryCommand(1);
        $this->runExpiryCommand(0);

        $this->assertDatabaseHas('tb_produk', [
            'id_produk' => $products['Produk']->id_produk,
            'stok' => 10,
        ]);
        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'kadaluarsa',
        ]);
        $this->assertSame(
            1,
            Notifikasi::where('id_user', $buyer->id)
                ->where('jenis_notifikasi', 'pesanan_kadaluarsa')
                ->count()
        );
    }

    public function test_notification_failure_rolls_back_expiry_and_stock_restoration(): void
    {
        Carbon::setTestNow('2026-12-30 22:00:00');
        [, , $pesanan, $products] = $this->createOrder(now()->subHours(25));
        $dispatcher = Notifikasi::getEventDispatcher();

        Notifikasi::creating(function (): void {
            throw new RuntimeException('Simulated expiry notification failure.');
        });

        try {
            app(ExpireUnpaidPesananService::class)->expireOverdue();
            $this->fail('The simulated notification failure should escape the expiry transaction.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulated expiry notification failure.', $exception->getMessage());
        } finally {
            Notifikasi::setEventDispatcher($dispatcher);
        }

        $this->assertOrderStillReserved($pesanan, $products);
        $this->assertDatabaseCount('notifikasis', 0);
    }

    private function runExpiryCommand(int $expectedCount): void
    {
        $this->artisan('pesanan:expire-unpaid')
            ->expectsOutput("Pesanan kedaluwarsa: {$expectedCount}.")
            ->assertExitCode(0);
    }

    private function assertOrderStillReserved(Pesanan $pesanan, array $products): void
    {
        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'menunggu_pembayaran',
        ]);

        foreach ($products as $product) {
            $this->assertDatabaseHas('tb_produk', [
                'id_produk' => $product->id_produk,
                'stok' => $product->stok,
            ]);
        }
    }

    private function createOrder(Carbon $tanggalPesan, array $items = []): array
    {
        $buyer = $this->createUser('pembeli');
        $pembeli = Pembeli::create(['id_user' => $buyer->id]);
        $seller = $this->createUser('penjual');
        $penjual = Penjual::create([
            'id_user' => $seller->id,
            'nama_toko' => 'Toko Uji Kedaluwarsa',
        ]);
        $pesanan = Pesanan::create([
            'id_pembeli' => $pembeli->id,
            'tanggal_pesan' => $tanggalPesan,
            'status_pesanan' => 'menunggu_pembayaran',
            'total_harga' => '50000.00',
            'alamat_pengiriman' => 'Alamat uji scheduler',
        ]);

        if ($items === []) {
            $items = [['name' => 'Produk', 'quantity' => 2, 'stock' => 4]];
        }

        $products = [];
        foreach ($items as $item) {
            $product = Produk::create([
                'id_penjual' => $penjual->id,
                'nama_produk' => $item['name'],
                'kategori' => 'Pria',
                'ukuran' => 'M',
                'harga' => '25000.00',
                'stok' => $item['stock'],
                'deskripsi' => 'Produk uji expiry.',
                'status' => 'disetujui',
            ]);
            $products[$item['name']] = $product;

            DetailPesanan::create([
                'id_pesanan' => $pesanan->id,
                'id_produk' => $product->id_produk,
                'jumlah' => $item['quantity'],
                'harga_satuan' => '25000.00',
            ]);
        }

        return [$buyer, $seller, $pesanan, $products];
    }

    private function createPayment(
        Pesanan $pesanan,
        string $status,
        ?string $buktiBayar = null
    ): Pembayaran {
        return Pembayaran::create([
            'id_pesanan' => $pesanan->id,
            'metode_pembayaran' => 'transfer_bca',
            'status_pembayaran' => $status,
            'tanggal_bayar' => now(),
            'bukti_bayar' => $buktiBayar,
        ]);
    }

    private function createUser(string $role): User
    {
        $userId = DB::table('users')->insertGetId([
            'name' => ucfirst($role) . ' Uji Expiry',
            'email' => uniqid($role . '-', true) . '@example.test',
            'password' => Hash::make('password'),
            'role' => $role,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return User::findOrFail($userId);
    }
}
