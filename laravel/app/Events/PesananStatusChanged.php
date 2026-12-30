<?php

namespace App\Events;

use App\Models\Pesanan;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PesananStatusChanged
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public readonly Pesanan $pesanan,
        public readonly ?string $statusAsal,
        public readonly string $statusTujuan,
        public readonly array $konteks = [],
    ) {
    }
}
