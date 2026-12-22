<?php

namespace App\Policies;

use App\Models\DetailPesanan;
use App\Models\Pembeli;
use App\Models\Produk;
use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function create(User $user, Produk $produk): bool
    {
        $pembeli = $this->pembeli($user);

        if (!$pembeli || !$this->pernahMenyelesaikanPesanan($pembeli, $produk)) {
            return false;
        }

        return !Review::where('id_pembeli', $pembeli->id)
            ->where('id_produk', $produk->id_produk)
            ->exists();
    }

    public function update(User $user, Review $review): bool
    {
        return $this->pemilik($user, $review);
    }

    public function delete(User $user, Review $review): bool
    {
        return $this->pemilik($user, $review);
    }

    private function pemilik(User $user, Review $review): bool
    {
        $pembeli = $this->pembeli($user);

        return $pembeli !== null && (int) $review->id_pembeli === (int) $pembeli->id;
    }

    private function pembeli(User $user): ?Pembeli
    {
        return $user->isPembeli() ? $user->pembeli : null;
    }

    private function pernahMenyelesaikanPesanan(Pembeli $pembeli, Produk $produk): bool
    {
        return DetailPesanan::where('id_produk', $produk->id_produk)
            ->whereHas('pesanan', function ($query) use ($pembeli) {
                $query->where('id_pembeli', $pembeli->id)
                    ->where('status_pesanan', 'selesai');
            })
            ->exists();
    }
}
