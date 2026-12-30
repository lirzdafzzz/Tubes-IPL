<?php

namespace Tests\Feature;

use App\Models\Pembeli;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_can_view_payment_options_for_their_unpaid_order(): void
    {
        [$user, $pesanan] = $this->createBuyerWithOrder();

        $response = $this->actingAs($user)->get(route('pembayaran.index', $pesanan));

        $response->assertOk()
            ->assertSee('transfer_bca')
            ->assertSee('transfer_mandiri')
            ->assertSee('ewallet_dana')
            ->assertSee('ewallet_ovo')
            ->assertSee('Transfer BCA')
            ->assertSee('Transfer Mandiri')
            ->assertSee('DANA')
            ->assertSee('OVO')
            ->assertSee('DEMO-BCA-CHOCO-0001')
            ->assertSee('DEMO-MANDIRI-CHOCO-0001')
            ->assertSee('DEMO-DANA-CHOCO')
            ->assertSee('DEMO-OVO-CHOCO')
            ->assertSee('Pembayaran simulasi/manual')
            ->assertSee('Jangan melakukan transfer atau mengirim uang sungguhan.')
            ->assertSee('SIMULASI')
            ->assertSee('Nomor pesanan')
            ->assertSee('#' . $pesanan->id)
            ->assertSee('Nominal pembayaran (simulasi)')
            ->assertDontSee('COD')
            ->assertSee('Rp 25.000');
    }

    public function test_buyer_cannot_view_another_buyers_order_payment_page(): void
    {
        [, $ownerOrder] = $this->createBuyerWithOrder('owner@example.test');
        [$otherUser] = $this->createBuyerWithOrder('other@example.test');

        $this->actingAs($otherUser)
            ->get(route('pembayaran.index', $ownerOrder))
            ->assertForbidden();

        Storage::fake('local');
        $this->actingAs($otherUser)
            ->post(route('pembayaran.bukti.store', $ownerOrder), [
                'metode_pembayaran' => 'transfer_bca',
                'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('pembayarans', 0);
    }

    public function test_all_four_displayed_methods_are_accepted_for_upload(): void
    {
        Storage::fake('local');
        $metodePembayaran = [
            'transfer_bca',
            'transfer_mandiri',
            'ewallet_dana',
            'ewallet_ovo',
        ];

        foreach ($metodePembayaran as $metode) {
            [$user, $pesanan] = $this->createBuyerWithOrder("buyer-{$metode}@example.test");

            $this->actingAs($user)
                ->post(route('pembayaran.bukti.store', $pesanan), [
                    'metode_pembayaran' => $metode,
                    'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
                ])
                ->assertRedirect(route('pembayaran.index', $pesanan));

            $this->assertDatabaseHas('pembayarans', [
                'id_pesanan' => $pesanan->id,
                'metode_pembayaran' => $metode,
                'status_pembayaran' => 'menunggu_verifikasi',
            ]);
        }
    }

    public function test_payment_proof_creates_one_payment_and_leaves_order_status_unchanged(): void
    {
        Storage::fake('local');
        [$user, $pesanan] = $this->createBuyerWithOrder();

        $response = $this->actingAs($user)->post(route('pembayaran.bukti.store', $pesanan), [
            'metode_pembayaran' => 'transfer_bca',
            'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect(route('pembayaran.index', $pesanan));
        $this->assertDatabaseCount('pembayarans', 1);
        $this->assertDatabaseHas('pembayarans', [
            'id_pesanan' => $pesanan->id,
            'metode_pembayaran' => 'transfer_bca',
            'status_pembayaran' => 'menunggu_verifikasi',
        ]);
        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'menunggu_pembayaran',
        ]);

        $path = DB::table('pembayarans')->where('id_pesanan', $pesanan->id)->value('bukti_bayar');
        Storage::disk('local')->assertExists($path);
        $this->assertNotNull(DB::table('pembayarans')->where('id_pesanan', $pesanan->id)->value('tanggal_bayar'));
    }

    public function test_reupload_updates_the_existing_payment_row(): void
    {
        Storage::fake('local');
        [$user, $pesanan] = $this->createBuyerWithOrder();
        $this->actingAs($user)->post(route('pembayaran.bukti.store', $pesanan), [
            'metode_pembayaran' => 'transfer_bca',
            'bukti_bayar' => UploadedFile::fake()->create('bukti-awal.pdf', 100, 'application/pdf'),
        ]);
        $paymentId = DB::table('pembayarans')->where('id_pesanan', $pesanan->id)->value('id');
        DB::table('pembayarans')
            ->where('id', $paymentId)
            ->update([
                'status_pembayaran' => 'ditolak',
                'alasan_tolak' => 'Bukti awal tidak sesuai.',
                'diverifikasi_at' => now(),
            ]);

        $this->actingAs($user)->post(route('pembayaran.bukti.store', $pesanan), [
            'metode_pembayaran' => 'ewallet_ovo',
            'bukti_bayar' => UploadedFile::fake()->create('bukti-baru.png', 100, 'image/png'),
        ])->assertRedirect(route('pembayaran.index', $pesanan));

        $this->assertDatabaseCount('pembayarans', 1);
        $this->assertDatabaseHas('pembayarans', [
            'id' => $paymentId,
            'id_pesanan' => $pesanan->id,
            'metode_pembayaran' => 'ewallet_ovo',
            'status_pembayaran' => 'menunggu_verifikasi',
            'alasan_tolak' => null,
            'diverifikasi_at' => null,
        ]);
    }

    public function test_invalid_method_and_oversized_proof_are_rejected(): void
    {
        [$user, $pesanan] = $this->createBuyerWithOrder();

        $this->actingAs($user)
            ->from(route('pembayaran.index', $pesanan))
            ->post(route('pembayaran.bukti.store', $pesanan), [
                'metode_pembayaran' => 'cod',
                'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('metode_pembayaran');

        $this->actingAs($user)
            ->from(route('pembayaran.index', $pesanan))
            ->post(route('pembayaran.bukti.store', $pesanan), [
                'metode_pembayaran' => 'transfer_bca',
                'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 2049, 'application/pdf'),
            ])
            ->assertSessionHasErrors('bukti_bayar');

        $this->actingAs($user)
            ->from(route('pembayaran.index', $pesanan))
            ->post(route('pembayaran.bukti.store', $pesanan), [
                'metode_pembayaran' => 'transfer_bca',
                'bukti_bayar' => UploadedFile::fake()->create('bukti.gif', 100, 'image/gif'),
            ])
            ->assertSessionHasErrors('bukti_bayar');

        $this->assertDatabaseCount('pembayarans', 0);
    }

    private function createBuyerWithOrder(string $email = 'buyer@example.test'): array
    {
        $userId = DB::table('users')->insertGetId([
            'name' => 'Pembeli Uji',
            'email' => $email,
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
}
