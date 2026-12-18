<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjual extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user',
        'nama_toko',
        'deskripsi_toko',
        'rating',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function produks()
    {
        return $this->hasMany(Produk::class, 'id_penjual');
    }
}