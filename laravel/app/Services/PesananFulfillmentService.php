<?php

namespace App\Services;

use App\Events\PesananStatusChanged;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Pesanan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PesananFulfillmentService
{
    public function ordersForSeller(Penjual $penjual): LengthAwarePaginator
    {
        return Pesanan::query()
            ->whereHas('detailPesanans.produk', function ($query) use ($penjual) {
                $query->where('id_penjual', $penjual->id);
            })
            ->with(['pembeli.user', 'detailPesanans.produk'])
            ->orderByDesc('created_at')
            ->paginate(15);
    }

    public function assertSellerOwnsOrder(Pesanan $pesanan, int $penjualId): void
    {
        $totalDetails = $pesanan->detailPesanans()->count();
        $ownedDetails = $pesanan->detailPesanans()
            ->whereHas('produk', fn ($query) => $query->where('id_penjual', $penjualId))
            ->count();

        abort_unless($totalDetails > 0 && $totalDetails === $ownedDetails, 403);
    }

    public function process(Pesanan $pesanan, Penjual $penjual): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $penjual) {
            $lockedOrder = $this->lockOrder($pesanan->id);
            $this->assertSellerOwnsOrder($lockedOrder, $penjual->id);
            $this->ensureStatus($lockedOrder, 'dibayar');

            $lockedOrder->update(['status_pesanan' => 'diproses']);
            PesananStatusChanged::dispatch(
                $lockedOrder,
                'dibayar',
                'diproses',
                ['actor_role' => 'penjual', 'actor_id' => $penjual->id]
            );

            return $lockedOrder->refresh();
        });
    }

    public function ship(Pesanan $pesanan, Penjual $penjual, string $noResi): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $penjual, $noResi) {
            $lockedOrder = $this->lockOrder($pesanan->id);
            $this->assertSellerOwnsOrder($lockedOrder, $penjual->id);
            $this->ensureStatus($lockedOrder, 'diproses');

            $lockedOrder->update([
                'status_pesanan' => 'dikirim',
                'no_resi' => $noResi,
            ]);
            PesananStatusChanged::dispatch(
                $lockedOrder,
                'diproses',
                'dikirim',
                ['actor_role' => 'penjual', 'actor_id' => $penjual->id]
            );

            return $lockedOrder->refresh();
        });
    }

    public function confirmReceived(Pesanan $pesanan, Pembeli $pembeli): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $pembeli) {
            $lockedOrder = $this->lockOrder($pesanan->id);
            abort_unless($lockedOrder->id_pembeli === $pembeli->id, 403);
            $this->ensureStatus($lockedOrder, 'dikirim');
            abort_unless(
                (string) $lockedOrder->no_resi !== '',
                409,
                'Pesanan belum memiliki nomor resi dan tidak dapat dikonfirmasi.'
            );

            $lockedOrder->update(['status_pesanan' => 'selesai']);
            PesananStatusChanged::dispatch(
                $lockedOrder,
                'dikirim',
                'selesai',
                ['actor_role' => 'pembeli', 'actor_id' => $pembeli->id]
            );

            return $lockedOrder->refresh();
        });
    }

    private function lockOrder(int $pesananId): Pesanan
    {
        return Pesanan::query()->lockForUpdate()->findOrFail($pesananId);
    }

    private function ensureStatus(Pesanan $pesanan, string $expectedStatus): void
    {
        abort_unless(
            $pesanan->status_pesanan === $expectedStatus,
            409,
            'Status pesanan tidak sesuai untuk tindakan ini.'
        );
    }
}
