<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user',
        'jenis_notifikasi',
        'isi_pesan',
        'status_baca',
        'tanggal_kirim',
    ];

    protected $casts = [
        'status_baca' => 'boolean',
        'tanggal_kirim' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
