<?php

namespace App\View\Composers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class NavbarComposer
{
    /**
     * Menyediakan data bersama untuk navbar di layouts/app.blade.php:
     * kata kunci pencarian, jumlah item keranjang, dan jumlah notifikasi belum dibaca.
     */
    public function compose(View $view): void
    {
        $user = Auth::user();
        $navbarSearch = trim((string) request()->query('q', ''));
        $cartItemCount = 0;
        $unreadNotificationCount = 0;

        if ($user) {
            if (Schema::hasTable('notifikasis')) {
                try {
                    $unreadNotificationCount = Notifikasi::where('id_user', $user->id)
                        ->where('status_baca', false)
                        ->count();
                } catch (\Throwable $e) {
                    $unreadNotificationCount = 0;
                }
            }

            if ($user->role === 'pembeli' && Schema::hasTable('keranjangs') && Schema::hasTable('item_keranjangs')) {
                try {
                    $pembeli = $user->pembeli;
                    if ($pembeli) {
                        $cartItemCount = (int) DB::table('item_keranjangs')
                            ->join('keranjangs', 'item_keranjangs.id_keranjang', '=', 'keranjangs.id')
                            ->where('keranjangs.id_pembeli', $pembeli->id)
                            ->sum('item_keranjangs.jumlah');
                    }
                } catch (\Throwable $e) {
                    $cartItemCount = 0;
                }
            }
        }

        $view->with([
            'navbarSearch' => $navbarSearch,
            'cartItemCount' => $cartItemCount,
            'unreadNotificationCount' => $unreadNotificationCount,
        ]);
    }
}
