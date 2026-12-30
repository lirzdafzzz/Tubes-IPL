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
        $search = request()->query('search', request()->query('q', ''));
        $navbarSearch = is_string($search) ? trim($search) : '';
        $cartItemCount = 0;
        $unreadNotificationCount = 0;

        if ($user) {
            if (
                in_array($user->role, ['pembeli', 'penjual'], true)
                && Schema::hasTable('notifikasis')
            ) {
                $unreadNotificationCount = Notifikasi::where('id_user', $user->id)
                    ->where('status_baca', false)
                    ->count();
            }

            if ($user->role === 'pembeli' && Schema::hasTable('keranjangs') && Schema::hasTable('item_keranjangs')) {
                $pembeli = $user->pembeli;
                if ($pembeli) {
                    $cartItemCount = (int) DB::table('item_keranjangs')
                        ->join('keranjangs', 'item_keranjangs.id_keranjang', '=', 'keranjangs.id')
                        ->where('keranjangs.id_pembeli', $pembeli->id)
                        ->sum('item_keranjangs.jumlah');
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
