<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_pembeli',
        'tanggal_dibuat',
    ];

    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli');
    }

    public function itemKeranjangs()
    {
        return $this->hasMany(ItemKeranjang::class, 'id_keranjang');
    }
}