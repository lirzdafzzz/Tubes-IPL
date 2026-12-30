<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pembeli extends Model
{
    use HasFactory;

    protected $table = 'pembelis';

    protected $fillable = [
        'id_user',
        'tanggal_lahir',
        'alamat_pengiriman',
    ];

    protected $casts = [
        'id_user' => 'integer',
        'tanggal_lahir' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'id_pembeli', 'id');
    }
}
