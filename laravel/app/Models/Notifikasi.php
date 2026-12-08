<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasis';

    protected $fillable = [
        'id_user',
        'jenis_notifikasi',
        'isi_pesan',
        'status_baca',
        'tanggal_kirim',
    ];

    protected $casts = [
        'id_user' => 'integer',
        'status_baca' => 'boolean',
        'tanggal_kirim' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
