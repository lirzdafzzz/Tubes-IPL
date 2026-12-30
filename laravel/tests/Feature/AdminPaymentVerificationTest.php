<?php

namespace Tests\Feature;

use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pembeli;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class AdminPaymentVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_queue_only_contains_payments_waiting_for_verification(): void
    {
        $admin = $this->createUser('admin@example.test', 'admin');
        [, , $waiting] = $this->createPayment('waiting');
        [, , $legacy] = $this->createPayment('legacy', 'pending');

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertSee('#' . $waiting->id)
            ->assertDontSee('#' . $legacy->id);
    }

    public function test_non_admin_cannot_access_verification_routes(): void
    {
        [$buyer, , $pembayaran] = $this->createPayment('buyer');

        $this->actingAs($buyer)
            ->get(route('admin.pembayaran.index'))
            ->assertForbidden();

        $this->actingAs($buyer)
            ->patch(route('admin.pembayaran.approve', $pembayaran))
            ->assertForbidden();
    }

    public function test_admin_approval_updates_payment_and_order_and_notifies_buyer(): void
    {
        $admin = $this->createUser('admin@example.test', 'admin');
        [$buyer, $pesanan, $pembayaran] = $this->createPayment('approved');

        $this->actingAs($admin)
            ->patch(route('admin.pembayaran.approve', $pembayaran))
            ->assertRedirect(route('admin.pembayaran.show', $pembayaran));

        $this->assertDatabaseHas('pembayarans', [
            'id' => $pembayaran->id,
            'status_pembayaran' => 'valid',
            'alasan_tolak' => null,
        ]);
        $this->assertNotNull($pembayaran->fresh()->diverifikasi_at);
        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'dibayar',
        ]);
        $this->assertDatabaseHas('notifikasis', [
            'id_user' => $buyer->id,
            'jenis_notifikasi' => 'pembayaran',
            'status_baca' => false,
        ]);
    }

    public function test_admin_rejection_requires_a_non_empty_reason(): void
    {
        $admin = $this->createUser('admin@example.test', 'admin');
        [, $pesanan, $pembayaran] = $this->createPayment('empty-reason');

        $this->actingAs($admin)
            ->from(route('admin.pembayaran.show', $pembayaran))
            ->patch(route('admin.pembayaran.reject', $pembayaran), ['alasan_tolak' => '   '])
            ->assertSessionHasErrors('alasan_tolak');

        $this->assertDatabaseHas('pembayarans', [
            'id' => $pembayaran->id,
            'status_pembayaran' => 'menunggu_verifikasi',
            'alasan_tolak' => null,
        ]);
        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'menunggu_pembayaran',
        ]);
        $this->assertDatabaseCount('notifikasis', 0);
    }

    public function test_admin_rejection_saves_reason_keeps_order_payable_and_notifies_buyer(): void
    {
        $admin = $this->createUser('admin@example.test', 'admin');
        [$buyer, $pesanan, $pembayaran] = $this->createPayment('rejected');
        $reason = 'Bukti transfer tidak menunjukkan nominal yang sesuai.';

        $this->actingAs($admin)
            ->patch(route('admin.pembayaran.reject', $pembayaran), ['alasan_tolak' => $reason])
            ->assertRedirect(route('admin.pembayaran.show', $pembayaran));

        $this->assertDatabaseHas('pembayarans', [
            'id' => $pembayaran->id,
            'status_pembayaran' => 'ditolak',
            'alasan_tolak' => $reason,
        ]);
        $this->assertNotNull($pembayaran->fresh()->diverifikasi_at);
        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'menunggu_pembayaran',
        ]);
        $this->assertDatabaseHas('notifikasis', [
            'id_user' => $buyer->id,
            'jenis_notifikasi' => 'pembayaran',
            'isi_pesan' => "Pembayaran pesanan #{$pesanan->id} ditolak. Alasan: {$reason}",
        ]);
    }

    public function test_already_decided_payment_cannot_be_processed_again(): void
    {
        $admin = $this->createUser('admin@example.test', 'admin');
        [$buyer, , $pembayaran] = $this->createPayment('double-decision');

        $this->actingAs($admin)
            ->patch(route('admin.pembayaran.approve', $pembayaran))
            ->assertRedirect();

        $this->actingAs($admin)
            ->patch(route('admin.pembayaran.reject', $pembayaran), ['alasan_tolak' => 'Alasan kedua'])
            ->assertStatus(409);

        $this->assertDatabaseHas('pembayarans', [
            'id' => $pembayaran->id,
            'status_pembayaran' => 'valid',
            'alasan_tolak' => null,
        ]);
        $this->assertDatabaseCount('notifikasis', 1);
        $this->assertDatabaseHas('notifikasis', ['id_user' => $buyer->id]);
    }

    public function test_proof_is_downloadable_only_through_admin_route(): void
    {
        Storage::fake('local');
        $admin = $this->createUser('admin@example.test', 'admin');
        [$buyer, , $pembayaran] = $this->createPayment('proof');
        $path = 'pembayaran/bukti-privat.pdf';
        Storage::disk('local')->put($path, '%PDF test proof');
        $pembayaran->update(['bukti_bayar' => $path]);

        $this->actingAs($buyer)
            ->get(route('admin.pembayaran.bukti', $pembayaran))
            ->assertForbidden();

        $response = $this->actingAs($admin)
            ->get(route('admin.pembayaran.bukti', $pembayaran));

        $response->assertOk();
        $this->assertStringContainsString(
            'attachment',
            (string) $response->headers->get('content-disposition')
        );
    }

    public function test_notification_failure_rolls_back_approval_changes(): void
    {
        $admin = $this->createUser('admin@example.test', 'admin');
        [, $pesanan, $pembayaran] = $this->createPayment('rollback');
        $dispatcher = Notifikasi::getEventDispatcher();

        Notifikasi::creating(function (): void {
            throw new RuntimeException('Simulated notification failure.');
        });

        try {
            $this->withoutExceptionHandling()
                ->actingAs($admin)
                ->patch(route('admin.pembayaran.approve', $pembayaran));
            $this->fail('The simulated notification failure should escape the request.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulated notification failure.', $exception->getMessage());
        } finally {
            Notifikasi::setEventDispatcher($dispatcher);
        }

        $this->assertDatabaseHas('pembayarans', [
            'id' => $pembayaran->id,
            'status_pembayaran' => 'menunggu_verifikasi',
            'diverifikasi_at' => null,
        ]);
        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'menunggu_pembayaran',
        ]);
        $this->assertDatabaseCount('notifikasis', 0);
    }

    private function createPayment(string $suffix, string $status = 'menunggu_verifikasi'): array
    {
        $buyer = $this->createUser("buyer-{$suffix}@example.test", 'pembeli');
        $pembeli = Pembeli::create(['id_user' => $buyer->id]);
        $pesanan = Pesanan::create([
            'id_pembeli' => $pembeli->id,
            'tanggal_pesan' => now(),
            'status_pesanan' => 'menunggu_pembayaran',
            'total_harga' => '25000.00',
            'alamat_pengiriman' => 'Alamat uji',
        ]);
        $pembayaran = Pembayaran::create([
            'id_pesanan' => $pesanan->id,
            'metode_pembayaran' => 'transfer_bca',
            'status_pembayaran' => $status,
            'tanggal_bayar' => now(),
            'bukti_bayar' => null,
        ]);

        return [$buyer, $pesanan, $pembayaran];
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
