<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanans';

    protected $fillable = [
        'id_pembeli',
        'tanggal_pesan',
        'status_pesanan',
        'no_resi',
        'total_harga',
        'alamat_pengiriman',
    ];

    protected $casts = [
        'id_pembeli' => 'integer',
        'total_harga' => 'decimal:2',
        'tanggal_pesan' => 'datetime',
    ];

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli', 'id');
    }

    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id');
    }
}
