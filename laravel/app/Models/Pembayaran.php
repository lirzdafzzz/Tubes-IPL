<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_pesanan',
        'metode_pembayaran',
        'status_pembayaran',
        'tanggal_bayar',
        'bukti_bayar',
        'alasan_tolak',
        'diverifikasi_at',
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'diverifikasi_at' => 'datetime',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }
}
