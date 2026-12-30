<?php

namespace Tests\Feature;

use App\Models\Pembayaran;
use App\Models\Pembeli;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentDeadlineTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_upload_is_rejected_at_the_24_hour_deadline(): void
    {
        Storage::fake('local');
        Carbon::setTestNow('2026-12-28 10:00:00');
        [$user, $pesanan] = $this->createBuyerWithOrder();
        Carbon::setTestNow('2026-12-29 10:00:00');

        $this->uploadProof($user, $pesanan)
            ->assertRedirect(route('pembayaran.index', $pesanan))
            ->assertSessionHasErrors([
                'bukti_bayar' => 'Batas pembayaran 24 jam sejak pesanan dibuat telah berakhir.',
            ]);

        $this->assertDatabaseCount('pembayarans', 0);
        $this->assertSame([], Storage::disk('local')->allFiles('pembayaran'));
    }

    public function test_upload_is_allowed_before_the_24_hour_deadline(): void
    {
        Storage::fake('local');
        Carbon::setTestNow('2026-12-28 10:00:00');
        [$user, $pesanan] = $this->createBuyerWithOrder();
        Carbon::setTestNow('2026-12-29 09:59:59');

        $this->uploadProof($user, $pesanan)
            ->assertRedirect(route('pembayaran.index', $pesanan));

        $this->assertDatabaseHas('pembayarans', [
            'id_pesanan' => $pesanan->id,
            'status_pembayaran' => 'menunggu_verifikasi',
        ]);
    }

    public function test_upload_is_rejected_when_payment_status_is_not_eligible(): void
    {
        Storage::fake('local');

        foreach (['menunggu_verifikasi', 'valid', 'status_tidak_dikenal'] as $status) {
            [$user, $pesanan] = $this->createBuyerWithOrder();
            $pembayaran = Pembayaran::create([
                'id_pesanan' => $pesanan->id,
                'metode_pembayaran' => 'transfer_bca',
                'status_pembayaran' => $status,
            ]);

            $this->uploadProof($user, $pesanan)
                ->assertRedirect(route('pembayaran.index', $pesanan))
                ->assertSessionHasErrors('bukti_bayar');

            $this->assertDatabaseHas('pembayarans', [
                'id' => $pembayaran->id,
                'status_pembayaran' => $status,
            ]);
        }

        $this->assertSame([], Storage::disk('local')->allFiles('pembayaran'));
    }

    public function test_unpaid_and_rejected_payment_statuses_allow_upload(): void
    {
        Storage::fake('local');

        foreach (['pending', 'belum_bayar', 'ditolak'] as $status) {
            [$user, $pesanan] = $this->createBuyerWithOrder();
            $pembayaran = Pembayaran::create([
                'id_pesanan' => $pesanan->id,
                'metode_pembayaran' => 'transfer_bca',
                'status_pembayaran' => $status,
            ]);

            $this->uploadProof($user, $pesanan)
                ->assertRedirect(route('pembayaran.index', $pesanan));

            $this->assertDatabaseHas('pembayarans', [
                'id' => $pembayaran->id,
                'status_pembayaran' => 'menunggu_verifikasi',
            ]);
        }
    }

    public function test_paid_and_cancelled_orders_cannot_accept_payment_uploads(): void
    {
        Storage::fake('local');

        foreach (['dibayar', 'dibatalkan', 'kadaluarsa'] as $status) {
            [$user, $pesanan] = $this->createBuyerWithOrder($status);

            $this->uploadProof($user, $pesanan)->assertForbidden();
        }

        $this->assertDatabaseCount('pembayarans', 0);
        $this->assertSame([], Storage::disk('local')->allFiles('pembayaran'));
    }

    private function uploadProof(User $user, Pesanan $pesanan)
    {
        return $this->actingAs($user)
            ->from(route('pembayaran.index', $pesanan))
            ->post(route('pembayaran.bukti.store', $pesanan), [
                'metode_pembayaran' => 'transfer_bca',
                'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
            ]);
    }

    private function createBuyerWithOrder(string $status = 'menunggu_pembayaran'): array
    {
        $userId = DB::table('users')->insertGetId([
            'name' => 'Pembeli Uji',
            'email' => uniqid('buyer-', true) . '@example.test',
            'password' => Hash::make('password'),
            'role' => 'pembeli',
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $user = User::findOrFail($userId);
        $pembeli = Pembeli::create(['id_user' => $user->id]);
        $pesanan = Pesanan::create([
            'id_pembeli' => $pembeli->id,
            'tanggal_pesan' => now(),
            'status_pesanan' => $status,
            'total_harga' => '25000.00',
            'alamat_pengiriman' => 'Alamat uji',
        ]);

        return [$user, $pesanan];
    }
}
