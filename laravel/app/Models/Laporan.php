<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user',
        'id_penjual',
        'jenis',
        'periode_awal',
        'periode_akhir',
        'total_transaksi',
        'total_pendapatan',
        'format',
        'id_admin',
        'periode',
        'tanggal_generate',
    ];

    protected $casts = [
        'periode_awal' => 'date',
        'periode_akhir' => 'date',
        'total_transaksi' => 'integer',
        'total_pendapatan' => 'decimal:2',
        'tanggal_generate' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function penjual()
    {
        return $this->belongsTo(Penjual::class, 'id_penjual');
    }
}
