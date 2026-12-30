<?php

namespace Tests\Feature;

use App\Models\Pembayaran;
use App\Models\Pembeli;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class PaymentProofStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_file_is_removed_and_old_proof_is_preserved_when_database_update_fails(): void
    {
        Storage::fake('local');
        [$user, $pesanan] = $this->createBuyerWithOrder();
        $oldPath = 'pembayaran/bukti-lama.pdf';
        Storage::disk('local')->put($oldPath, 'old proof');
        $pembayaran = $this->createPayment($pesanan, 'ditolak', $oldPath);

        DB::statement(
            "CREATE TRIGGER fail_payment_update BEFORE UPDATE ON pembayarans
             BEGIN SELECT RAISE(ABORT, 'simulated payment update failure'); END"
        );

        try {
            $this->withoutExceptionHandling();
            $this->uploadProof($user, $pesanan);
            $this->fail('The simulated database update failure should escape the request.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString(
                'simulated payment update failure',
                $exception->getMessage()
            );
        }

        $this->assertDatabaseHas('pembayarans', [
            'id' => $pembayaran->id,
            'status_pembayaran' => 'ditolak',
            'bukti_bayar' => $oldPath,
        ]);
        $this->assertTrue(Storage::disk('local')->exists($oldPath));
        $this->assertSame([$oldPath], Storage::disk('local')->allFiles('pembayaran'));
    }

    public function test_successful_reupload_deletes_old_file_after_database_update(): void
    {
        Storage::fake('local');
        [$user, $pesanan] = $this->createBuyerWithOrder();
        $oldPath = 'pembayaran/bukti-lama.pdf';
        Storage::disk('local')->put($oldPath, 'old proof');
        $pembayaran = $this->createPayment($pesanan, 'ditolak', $oldPath);

        $this->uploadProof($user, $pesanan)->assertRedirect(route('pembayaran.index', $pesanan));

        $pathBaru = $pembayaran->fresh()->bukti_bayar;

        $this->assertNotSame($oldPath, $pathBaru);
        $this->assertFalse(Storage::disk('local')->exists($oldPath));
        $this->assertTrue(Storage::disk('local')->exists($pathBaru));
        $this->assertDatabaseHas('pembayarans', [
            'id' => $pembayaran->id,
            'status_pembayaran' => 'menunggu_verifikasi',
            'bukti_bayar' => $pathBaru,
        ]);
    }

    public function test_old_file_is_kept_when_another_payment_still_references_it(): void
    {
        Storage::fake('local');
        [$buyerOne, $orderOne] = $this->createBuyerWithOrder();
        [, $orderTwo] = $this->createBuyerWithOrder();
        $sharedPath = 'pembayaran/bukti-dipakai-bersama.pdf';
        Storage::disk('local')->put($sharedPath, 'shared proof');
        $paymentOne = $this->createPayment($orderOne, 'ditolak', $sharedPath);
        $paymentTwo = $this->createPayment($orderTwo, 'valid', $sharedPath);

        $this->uploadProof($buyerOne, $orderOne)
            ->assertRedirect(route('pembayaran.index', $orderOne));

        $this->assertTrue(Storage::disk('local')->exists($sharedPath));
        $this->assertDatabaseHas('pembayarans', [
            'id' => $paymentTwo->id,
            'bukti_bayar' => $sharedPath,
        ]);
        $this->assertNotSame($sharedPath, $paymentOne->fresh()->bukti_bayar);
    }

    private function uploadProof(User $user, Pesanan $pesanan): TestResponse
    {
        return $this->actingAs($user)
            ->from(route('pembayaran.index', $pesanan))
            ->post(route('pembayaran.bukti.store', $pesanan), [
                'metode_pembayaran' => 'transfer_bca',
                'bukti_bayar' => UploadedFile::fake()->create('bukti-baru.pdf', 100, 'application/pdf'),
            ]);
    }

    private function createBuyerWithOrder(): array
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
            'status_pesanan' => 'menunggu_pembayaran',
            'total_harga' => '25000.00',
            'alamat_pengiriman' => 'Alamat uji',
        ]);

        return [$user, $pesanan];
    }

    private function createPayment(Pesanan $pesanan, string $status, string $proofPath): Pembayaran
    {
        return Pembayaran::create([
            'id_pesanan' => $pesanan->id,
            'metode_pembayaran' => 'transfer_bca',
            'status_pembayaran' => $status,
            'bukti_bayar' => $proofPath,
        ]);
    }
}
