<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';

    protected $fillable = [
        'id_pembeli',
        'id_produk',
        'nama_pengulas',
        'rating',
        'komentar',
        'tanggal_review',
        'balasan',
        'balasan_at',
        'status',
        'alasan_moderasi',
    ];

    protected $casts = [
        'id_pembeli' => 'integer',
        'id_produk' => 'integer',
        'rating' => 'integer',
        'tanggal_review' => 'datetime',
        'balasan_at' => 'datetime',
    ];

    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function scopeTampil(Builder $query): Builder
    {
        return Schema::hasColumn('reviews', 'status')
            ? $query->where('status', 'tampil')
            : $query;
    }

    public static function ringkasanUntukProduk(Produk $produk): array
    {
        $query = static::tampil()->where('id_produk', $produk->id_produk);
        $perRating = (clone $query)
            ->selectRaw('rating, COUNT(*) as jumlah')
            ->groupBy('rating')
            ->pluck('jumlah', 'rating');
        $jumlah = (int) $perRating->sum();
        $rataRata = (float) ((clone $query)->avg('rating') ?? 0);
        $jumlahRekomendasi = (int) $perRating
            ->filter(fn ($count, $rating) => $rating >= 4)
            ->sum();

        return [
            'rata_rata' => round($rataRata, 1),
            'jumlah' => $jumlah,
            'per_rating' => collect(range(1, 5))
                ->mapWithKeys(fn ($rating) => [$rating => (int) ($perRating[$rating] ?? 0)]),
            'rekomendasi' => $jumlah > 0
                ? (int) round($jumlahRekomendasi * 100 / $jumlah)
                : 0,
        ];
    }
}
