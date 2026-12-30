<?php

namespace App\Console\Commands;

use App\Services\ExpireUnpaidPesananService;
use Illuminate\Console\Command;

class ExpireUnpaidPesanan extends Command
{
    protected $signature = 'pesanan:expire-unpaid';

    protected $description = 'Batalkan pesanan yang belum dibayar setelah 24 jam dan kembalikan stok.';

    public function handle(ExpireUnpaidPesananService $service): int
    {
        $expiredCount = $service->expireOverdue();

        $this->info("Pesanan kedaluwarsa: {$expiredCount}.");

        return self::SUCCESS;
    }
}
