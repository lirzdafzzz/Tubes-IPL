<?php

namespace App\Listeners;

use App\Events\PesananStatusChanged;
use App\Models\Notifikasi;
use App\Models\Pesanan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use LogicException;

class SendPesananStatusNotification
{
    public function handle(PesananStatusChanged $event): void
    {
        if ($event->statusAsal === $event->statusTujuan) {
            return;
        }

        $notification = $this->notificationFor($event);
        if ($notification === null) {
            return;
        }

        DB::transaction(function () use ($event, $notification) {
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($event->pesanan->getKey());

            if ($pesanan->status_pesanan !== $event->statusTujuan) {
                return;
            }

            $recipients = $notification['recipient'] === 'seller'
                ? $this->sellerRecipients($pesanan)
                : $this->buyerRecipients($pesanan);

            foreach ($recipients as $recipient) {
                $alreadyNotified = Notifikasi::query()
                    ->where('id_user', $recipient->id)
                    ->where('jenis_notifikasi', $notification['type'])
                    ->where('isi_pesan', $notification['message'])
                    ->exists();

                if ($alreadyNotified) {
                    continue;
                }

                Notifikasi::create([
                    'id_user' => $recipient->id,
                    'jenis_notifikasi' => $notification['type'],
                    'isi_pesan' => $notification['message'],
                    'status_baca' => false,
                    'tanggal_kirim' => now(),
                ]);
            }
        });
    }

    private function notificationFor(PesananStatusChanged $event): ?array
    {
        $orderId = $event->pesanan->getKey();

        return match ([$event->statusAsal, $event->statusTujuan]) {
            [null, 'menunggu_pembayaran'] => [
                'recipient' => 'seller',
                'type' => 'pesanan_baru',
                'message' => "Pesanan #{$orderId} baru menunggu diproses.",
            ],
            ['dibayar', 'diproses'] => [
                'recipient' => 'buyer',
                'type' => 'pesanan_diproses',
                'message' => "Pesanan #{$orderId} sedang diproses.",
            ],
            ['diproses', 'dikirim'] => [
                'recipient' => 'buyer',
                'type' => 'pesanan_dikirim',
                'message' => "Pesanan #{$orderId} telah dikirim.",
            ],
            ['dikirim', 'selesai'] => [
                'recipient' => 'buyer',
                'type' => 'pesanan_selesai',
                'message' => "Pesanan #{$orderId} telah selesai.",
            ],
            ['menunggu_pembayaran', 'kadaluarsa'] => [
                'recipient' => 'buyer',
                'type' => 'pesanan_kadaluarsa',
                'message' => "Pesanan #{$orderId} dibatalkan otomatis karena melewati batas 24 jam pembayaran.",
            ],
            default => null,
        };
    }

    private function buyerRecipients(Pesanan $pesanan): Collection
    {
        $buyer = $pesanan->pembeli?->user;

        if ($buyer === null) {
            throw new LogicException("Pesanan #{$pesanan->id} tidak memiliki user pembeli.");
        }

        return collect([$buyer]);
    }

    private function sellerRecipients(Pesanan $pesanan): Collection
    {
        $recipients = $pesanan->detailPesanans()
            ->with('produk.penjual.user')
            ->get()
            ->map(fn ($detail) => $detail->produk?->penjual?->user)
            ->filter()
            ->unique('id')
            ->values();

        if ($recipients->isEmpty()) {
            throw new LogicException("Pesanan #{$pesanan->id} tidak memiliki penjual yang dapat diberi notifikasi.");
        }

        return $recipients;
    }
}
