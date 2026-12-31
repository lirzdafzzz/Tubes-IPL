<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';

    protected $fillable = [
        'id_produk',
        'id_pembeli',
        'nama_pengulas',
        'rating',
        'komentar',
        'tanggal_review',
    ];

    protected $casts = [
        'id_produk' => 'integer',
        'id_pembeli' => 'integer',
        'rating' => 'integer',
        'tanggal_review' => 'datetime',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
