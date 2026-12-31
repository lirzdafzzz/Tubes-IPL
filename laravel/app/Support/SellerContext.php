<?php

namespace App\Support;

use App\Models\Penjual;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Resolves the active seller (Penjual) from the authenticated user,
 * or falls back to a demo seller in session when the auth module is not yet active.
 */
class SellerContext
{
    public const SESSION_KEY = 'demo_penjual_id';

    public static function current(): Penjual
    {
        if (Auth::check()) {
            $user = Auth::user();

            $penjual = Penjual::where('id_user', $user->id)->first();
            if ($penjual) {
                return $penjual;
            }

            return Penjual::firstOrCreate(
                ['id_user' => $user->id],
                [
                    'nama_toko' => $user->name . ' Store',
                    'deskripsi_toko' => 'Toko resmi ' . $user->name,
                    'rating' => 5.00,
                ]
            );
        }

        $demoId = session(self::SESSION_KEY);
        if ($demoId) {
            $penjual = Penjual::find($demoId);
            if ($penjual) {
                return $penjual;
            }
        }

        $firstPenjual = Penjual::orderBy('id')->first();
        if ($firstPenjual) {
            session([self::SESSION_KEY => $firstPenjual->id]);

            return $firstPenjual;
        }

        $demoUser = User::firstOrCreate(
            ['email' => 'demo.penjual@choco.test'],
            [
                'name' => 'CHO & CO Official Studio',
                'password' => Hash::make('password'),
                'role' => 'penjual',
                'status' => 'aktif',
            ]
        );

        $fallback = Penjual::firstOrCreate(
            ['id_user' => $demoUser->id],
            [
                'nama_toko' => 'CHO & CO Official Studio',
                'deskripsi_toko' => 'Toko fashion pilihan untuk gaya kasual, formal, dan lifestyle.',
                'rating' => 4.90,
            ]
        );

        session([self::SESSION_KEY => $fallback->id]);

        return $fallback;
    }

    public static function isDemoMode(): bool
    {
        return ! Auth::check();
    }
}
