<?php

namespace Tests\Feature;

use App\Events\PesananStatusChanged;
use App\Models\DetailPesanan;
use App\Models\Notifikasi;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class PesananStatusNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_order_notifies_the_seller_related_through_order_details(): void
    {
        [$pesanan, $buyer, $seller] = $this->createOrder('menunggu_pembayaran');

        Event::dispatch(new PesananStatusChanged(
            $pesanan,
            null,
            'menunggu_pembayaran',
            ['source' => 'checkout']
        ));

        $this->assertDatabaseHas('notifikasis', [
            'id_user' => $seller->id,
            'jenis_notifikasi' => 'pesanan_baru',
            'isi_pesan' => "Pesanan #{$pesanan->id} baru menunggu diproses.",
        ]);
        $this->assertDatabaseMissing('notifikasis', [
            'id_user' => $buyer->id,
            'jenis_notifikasi' => 'pesanan_baru',
        ]);
    }

    public function test_fulfillment_transitions_notify_the_buyer_only(): void
    {
        $transitions = [
            ['dibayar', 'diproses', 'pesanan_diproses', 'sedang diproses.'],
            ['diproses', 'dikirim', 'pesanan_dikirim', 'telah dikirim.'],
            ['dikirim', 'selesai', 'pesanan_selesai', 'telah selesai.'],
        ];

        foreach ($transitions as [$from, $to, $type, $message]) {
            [$pesanan, $buyer, $seller] = $this->createOrder($to);

            Event::dispatch(new PesananStatusChanged($pesanan, $from, $to));

            $this->assertDatabaseHas('notifikasis', [
                'id_user' => $buyer->id,
                'jenis_notifikasi' => $type,
                'isi_pesan' => "Pesanan #{$pesanan->id} {$message}",
            ]);
            $this->assertDatabaseMissing('notifikasis', [
                'id_user' => $seller->id,
                'jenis_notifikasi' => $type,
            ]);
        }
    }

    public function test_repeated_transition_event_creates_only_one_notification(): void
    {
        [$pesanan, $buyer] = $this->createOrder('diproses');
        $event = new PesananStatusChanged($pesanan, 'dibayar', 'diproses');

        Event::dispatch($event);
        Event::dispatch($event);

        $this->assertSame(1, Notifikasi::query()
            ->where('id_user', $buyer->id)
            ->where('jenis_notifikasi', 'pesanan_diproses')
            ->count());
    }

    public function test_no_op_unsupported_and_payment_transitions_do_not_notify(): void
    {
        [$pesanan, $buyer, $seller] = $this->createOrder('menunggu_pembayaran');

        Event::dispatch(new PesananStatusChanged(
            $pesanan,
            'menunggu_pembayaran',
            'menunggu_pembayaran'
        ));
        Event::dispatch(new PesananStatusChanged(
            $pesanan,
            'menunggu_pembayaran',
            'dibayar'
        ));
        Event::dispatch(new PesananStatusChanged(
            $pesanan,
            'menunggu_pembayaran',
            'ditolak'
        ));
        Event::dispatch(new PesananStatusChanged(
            $pesanan,
            'dibayar',
            'diproses'
        ));

        $this->assertDatabaseMissing('notifikasis', ['id_user' => $buyer->id]);
        $this->assertDatabaseMissing('notifikasis', ['id_user' => $seller->id]);
    }

    private function createOrder(string $status): array
    {
        $buyerUser = $this->createUser('pembeli');
        $sellerUser = $this->createUser('penjual');
        $buyer = Pembeli::create(['id_user' => $buyerUser->id]);
        $seller = Penjual::create([
            'id_user' => $sellerUser->id,
            'nama_toko' => 'Toko Uji',
            'rating' => 0,
        ]);
        $produk = Produk::create([
            'id_penjual' => $seller->id,
            'nama_produk' => 'Produk Uji',
            'kategori' => 'Wanita',
            'ukuran' => 'M',
            'harga' => 10000,
            'stok' => 5,
            'deskripsi' => 'Produk untuk pengujian notifikasi.',
            'status' => 'disetujui',
        ]);
        $pesanan = Pesanan::create([
            'id_pembeli' => $buyer->id,
            'tanggal_pesan' => now(),
            'status_pesanan' => $status,
            'total_harga' => 10000,
            'alamat_pengiriman' => 'Alamat uji',
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan->id,
            'id_produk' => $produk->id_produk,
            'jumlah' => 1,
            'harga_satuan' => 10000,
        ]);

        return [$pesanan, $buyerUser, $sellerUser];
    }

    private function createUser(string $role): User
    {
        $id = DB::table('users')->insertGetId([
            'name' => ucfirst($role) . ' Uji',
            'email' => uniqid($role . '-', true) . '@example.test',
            'password' => 'test-password',
            'role' => $role,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return User::findOrFail($id);
    }
}
