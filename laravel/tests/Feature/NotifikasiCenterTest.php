<?php

namespace Tests\Feature;

use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NotifikasiCenterTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_sees_only_their_own_notifications(): void
    {
        $buyer = $this->createUser('buyer@example.test', 'pembeli');
        $other = $this->createUser('other@example.test', 'penjual');
        $this->createNotification($buyer, 'Notifikasi milik pembeli.');
        $this->createNotification($other, 'Notifikasi milik pengguna lain.');

        $this->actingAs($buyer)
            ->get(route('notifikasis.index'))
            ->assertOk()
            ->assertSee('Notifikasi milik pembeli.')
            ->assertDontSee('Notifikasi milik pengguna lain.');
    }

    public function test_seller_sees_only_their_own_notifications(): void
    {
        $seller = $this->createUser('seller@example.test', 'penjual');
        $other = $this->createUser('other@example.test', 'pembeli');
        $this->createNotification($seller, 'Notifikasi moderasi milik penjual.');
        $this->createNotification($other, 'Notifikasi milik pembeli lain.');

        $this->actingAs($seller)
            ->get(route('notifikasis.index'))
            ->assertOk()
            ->assertSee('Notifikasi moderasi milik penjual.')
            ->assertDontSee('Notifikasi milik pembeli lain.');
    }

    public function test_notification_cannot_be_marked_read_by_another_user(): void
    {
        $owner = $this->createUser('owner@example.test', 'pembeli');
        $other = $this->createUser('other@example.test', 'penjual');
        $notification = $this->createNotification($owner, 'Pesan privat.');

        $this->actingAs($other)
            ->patch(route('notifikasis.read', $notification->id))
            ->assertNotFound();

        $this->assertDatabaseHas('notifikasis', [
            'id' => $notification->id,
            'id_user' => $owner->id,
            'status_baca' => false,
        ]);
    }

    public function test_user_can_mark_one_notification_read(): void
    {
        $user = $this->createUser('buyer@example.test', 'pembeli');
        $notification = $this->createNotification($user, 'Pembayaran disetujui.', 'pembayaran');

        $this->actingAs($user)
            ->patch(route('notifikasis.read', $notification->id))
            ->assertRedirect(route('notifikasis.index'));

        $this->assertDatabaseHas('notifikasis', [
            'id' => $notification->id,
            'status_baca' => true,
        ]);

        $this->actingAs($user)
            ->get(route('notifikasis.index'))
            ->assertOk()
            ->assertSee('Pembayaran')
            ->assertSee('Pembayaran disetujui.')
            ->assertSee('Sudah dibaca');
    }

    public function test_user_can_mark_all_and_only_their_notifications_read(): void
    {
        $user = $this->createUser('buyer@example.test', 'pembeli');
        $other = $this->createUser('other@example.test', 'penjual');
        $first = $this->createNotification($user, 'Pesan pertama.');
        $second = $this->createNotification($user, 'Pesan kedua.');
        $otherNotification = $this->createNotification($other, 'Pesan pengguna lain.');

        $this->actingAs($user)
            ->patch(route('notifikasis.read-all'))
            ->assertRedirect(route('notifikasis.index'));

        $this->assertDatabaseHas('notifikasis', ['id' => $first->id, 'status_baca' => true]);
        $this->assertDatabaseHas('notifikasis', ['id' => $second->id, 'status_baca' => true]);
        $this->assertDatabaseHas('notifikasis', ['id' => $otherNotification->id, 'status_baca' => false]);
    }

    public function test_unauthenticated_and_disallowed_roles_cannot_access_notification_center(): void
    {
        $this->get(route('notifikasis.index'))
            ->assertRedirect(route('login'));

        $admin = $this->createUser('admin@example.test', 'admin');
        $this->actingAs($admin)
            ->get(route('notifikasis.index'))
            ->assertForbidden();
    }

    private function createNotification(User $user, string $message, string $type = 'produk'): Notifikasi
    {
        return Notifikasi::create([
            'id_user' => $user->id,
            'jenis_notifikasi' => $type,
            'isi_pesan' => $message,
            'status_baca' => false,
            'tanggal_kirim' => now(),
        ]);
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
