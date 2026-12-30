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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class PesananFulfillmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_processes_paid_order_and_buyer_gets_one_notification(): void
    {
        [$buyer, $seller, , $pesanan] = $this->createOrder('dibayar');

        $this->actingAs($seller->user)
            ->patch(route('penjual.pesanan.process', $pesanan))
            ->assertRedirect(route('penjual.pesanan.show', $pesanan));

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'diproses',
        ]);
        $this->assertDatabaseHas('notifikasis', [
            'id_user' => $buyer->id,
            'jenis_notifikasi' => 'pesanan_diproses',
            'isi_pesan' => "Pesanan #{$pesanan->id} sedang diproses.",
        ]);
        $this->assertDatabaseCount('notifikasis', 1);

        $this->actingAs($seller->user)
            ->patch(route('penjual.pesanan.process', $pesanan))
            ->assertStatus(409);

        $this->assertDatabaseCount('notifikasis', 1);
    }

    public function test_seller_and_buyer_can_open_their_order_lists_and_details(): void
    {
        [$buyer, $seller, , $pesanan] = $this->createOrder('dibayar');

        $this->actingAs($seller->user)
            ->get(route('penjual.pesanan.index'))
            ->assertOk()
            ->assertSee('#' . $pesanan->id);

        $this->actingAs($seller->user)
            ->get(route('penjual.pesanan.show', $pesanan))
            ->assertOk()
            ->assertSee('Mulai proses');

        $this->actingAs($buyer)
            ->get(route('pembeli.pesanan.index'))
            ->assertOk()
            ->assertSee('#' . $pesanan->id);
    }

    public function test_seller_sends_order_with_resi_and_buyer_can_view_tracking_details(): void
    {
        [$buyer, $seller, , $pesanan] = $this->createOrder('diproses');

        $this->actingAs($seller->user)
            ->patch(route('penjual.pesanan.ship', $pesanan), ['no_resi' => 'JNE-CHO-123'])
            ->assertRedirect(route('penjual.pesanan.show', $pesanan));

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'dikirim',
            'no_resi' => 'JNE-CHO-123',
        ]);
        $this->assertDatabaseHas('notifikasis', [
            'id_user' => $buyer->id,
            'jenis_notifikasi' => 'pesanan_dikirim',
        ]);

        $this->actingAs($buyer)
            ->get(route('pembeli.pesanan.show', $pesanan))
            ->assertOk()
            ->assertSee('JNE-CHO-123')
            ->assertSee('Pesanan Diterima');
    }

    public function test_resi_is_required_before_order_can_be_shipped(): void
    {
        [, $seller, , $pesanan] = $this->createOrder('diproses');

        $this->actingAs($seller->user)
            ->from(route('penjual.pesanan.show', $pesanan))
            ->patch(route('penjual.pesanan.ship', $pesanan), ['no_resi' => ''])
            ->assertRedirect(route('penjual.pesanan.show', $pesanan))
            ->assertSessionHasErrors('no_resi');

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'diproses',
            'no_resi' => null,
        ]);
        $this->assertDatabaseCount('notifikasis', 0);
    }

    public function test_another_seller_cannot_view_or_change_order(): void
    {
        [, , $otherSeller, $pesanan] = $this->createOrder('dibayar');

        $this->actingAs($otherSeller->user)
            ->get(route('penjual.pesanan.show', $pesanan))
            ->assertForbidden();

        $this->actingAs($otherSeller->user)
            ->patch(route('penjual.pesanan.process', $pesanan))
            ->assertForbidden();

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'dibayar',
        ]);
        $this->assertDatabaseCount('notifikasis', 0);
    }

    public function test_buyer_confirms_receipt_and_gets_completion_notification(): void
    {
        [$buyer, , , $pesanan] = $this->createOrder('dikirim', 'JNE-CHO-456');

        $this->actingAs($buyer)
            ->patch(route('pembeli.pesanan.confirm-received', $pesanan))
            ->assertRedirect(route('pembeli.pesanan.show', $pesanan));

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'selesai',
            'no_resi' => 'JNE-CHO-456',
        ]);
        $this->assertDatabaseHas('notifikasis', [
            'id_user' => $buyer->id,
            'jenis_notifikasi' => 'pesanan_selesai',
            'isi_pesan' => "Pesanan #{$pesanan->id} telah selesai.",
        ]);
    }

    public function test_another_buyer_cannot_confirm_receipt(): void
    {
        [, , , $pesanan] = $this->createOrder('dikirim', 'JNE-CHO-789');
        $anotherBuyer = $this->createUser('pembeli');
        Pembeli::create(['id_user' => $anotherBuyer->id]);

        $this->actingAs($anotherBuyer)
            ->patch(route('pembeli.pesanan.confirm-received', $pesanan))
            ->assertForbidden();

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'dikirim',
        ]);
        $this->assertDatabaseCount('notifikasis', 0);
    }

    public function test_another_buyer_cannot_view_order_details(): void
    {
        [, , , $pesanan] = $this->createOrder('dikirim', 'JNE-CHO-789');
        $anotherBuyer = $this->createUser('pembeli');
        Pembeli::create(['id_user' => $anotherBuyer->id]);

        $this->actingAs($anotherBuyer)
            ->get(route('pembeli.pesanan.show', $pesanan))
            ->assertNotFound();
    }

    public function test_transitions_outside_the_allowed_order_are_rejected(): void
    {
        [, $unpaidSeller, , $unpaidOrder] = $this->createOrder('menunggu_pembayaran');
        [, $paidSeller, , $paidOrder] = $this->createOrder('dibayar', null, 'second');
        [$buyer, , , $processingOrder] = $this->createOrder('diproses', null, 'third');

        $this->actingAs($unpaidSeller->user)
            ->patch(route('penjual.pesanan.process', $unpaidOrder))
            ->assertStatus(409);

        $this->actingAs($paidSeller->user)
            ->patch(route('penjual.pesanan.ship', $paidOrder), ['no_resi' => 'JNE-INVALID'])
            ->assertStatus(409);

        $this->actingAs($buyer)
            ->patch(route('pembeli.pesanan.confirm-received', $processingOrder))
            ->assertStatus(409);

        $this->assertDatabaseHas('pesanans', [
            'id' => $unpaidOrder->id,
            'status_pesanan' => 'menunggu_pembayaran',
        ]);
        $this->assertDatabaseHas('pesanans', [
            'id' => $paidOrder->id,
            'status_pesanan' => 'dibayar',
        ]);
        $this->assertDatabaseHas('pesanans', [
            'id' => $processingOrder->id,
            'status_pesanan' => 'diproses',
        ]);
    }

    public function test_notification_failure_rolls_back_status_change(): void
    {
        [, $seller, , $pesanan] = $this->createOrder('dibayar');
        $dispatcher = Notifikasi::getEventDispatcher();

        Notifikasi::creating(function (): void {
            throw new RuntimeException('Simulated fulfillment notification failure.');
        });

        try {
            $this->withoutExceptionHandling()
                ->actingAs($seller->user)
                ->patch(route('penjual.pesanan.process', $pesanan));
            $this->fail('The simulated notification failure should escape the request.');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'Simulated fulfillment notification failure.',
                $exception->getMessage()
            );
        } finally {
            Notifikasi::setEventDispatcher($dispatcher);
        }

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status_pesanan' => 'dibayar',
        ]);
        $this->assertDatabaseCount('notifikasis', 0);
    }

    private function createOrder(
        string $status,
        ?string $noResi = null,
        string $suffix = 'first'
    ): array {
        $buyerUser = $this->createUser('pembeli', "buyer-{$suffix}@example.test");
        $buyer = Pembeli::create(['id_user' => $buyerUser->id]);
        $sellerUser = $this->createUser('penjual', "seller-{$suffix}@example.test");
        $seller = Penjual::create([
            'id_user' => $sellerUser->id,
            'nama_toko' => "Toko {$suffix}",
        ]);
        $otherSellerUser = $this->createUser('penjual', "other-seller-{$suffix}@example.test");
        $otherSeller = Penjual::create([
            'id_user' => $otherSellerUser->id,
            'nama_toko' => "Toko Lain {$suffix}",
        ]);
        $produk = Produk::create([
            'id_penjual' => $seller->id,
            'nama_produk' => "Produk {$suffix}",
            'kategori' => 'Pria',
            'ukuran' => 'M',
            'harga' => '25000.00',
            'stok' => 5,
            'deskripsi' => 'Produk untuk test fulfillment.',
            'status' => 'disetujui',
        ]);
        $pesanan = Pesanan::create([
            'id_pembeli' => $buyer->id,
            'tanggal_pesan' => now(),
            'status_pesanan' => $status,
            'no_resi' => $noResi,
            'total_harga' => '25000.00',
            'alamat_pengiriman' => 'Alamat uji fulfillment',
        ]);
        DetailPesanan::create([
            'id_pesanan' => $pesanan->id,
            'id_produk' => $produk->id_produk,
            'jumlah' => 1,
            'harga_satuan' => '25000.00',
        ]);

        if (in_array($status, ['dibayar', 'diproses', 'dikirim', 'selesai'], true)) {
            Pembayaran::create([
                'id_pesanan' => $pesanan->id,
                'metode_pembayaran' => 'transfer_bca',
                'status_pembayaran' => 'valid',
                'tanggal_bayar' => now(),
                'bukti_bayar' => null,
                'diverifikasi_at' => now(),
            ]);
        }

        return [$buyerUser, $seller, $otherSeller, $pesanan];
    }

    private function createUser(string $role, ?string $email = null): User
    {
        $userId = DB::table('users')->insertGetId([
            'name' => ucfirst($role) . ' Fulfillment',
            'email' => $email ?? $role . '-' . uniqid() . '@example.test',
            'password' => Hash::make('password'),
            'role' => $role,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return User::findOrFail($userId);
    }
}
