<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penjual extends Model
{
    use HasFactory;

    protected $table = 'penjuals';

    protected $fillable = [
        'id_user',
        'nama_toko',
        'deskripsi_toko',
        'alamat_toko',
        'rating',
    ];

    protected $casts = [
        'id_user' => 'integer',
        'rating' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function produks(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_penjual', 'id');
    }
}
