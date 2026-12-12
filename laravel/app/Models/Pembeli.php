<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembeli extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user',
        'tanggal_lahir',
        'alamat_pengiriman',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function keranjang()
    {
        return $this->hasOne(Keranjang::class, 'id_pembeli');
    }

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class, 'id_pembeli');
    }
}
