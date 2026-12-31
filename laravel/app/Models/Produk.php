<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Produk extends Model
{
    use HasFactory;

    public const KATEGORI_LIST = [
        'Wanita',
        'Pria',
        'Sports',
        'Anak',
        'Luxury',
        'Beauty',
    ];

    public const UKURAN_LIST = [
        'XS',
        'S',
        'M',
        'L',
        'XL',
        'XXL',
        'All Size',
        '38',
        '39',
        '40',
        '41',
        '42',
    ];

    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_NONAKTIF = 'nonaktif';

    // Backward-compatible aliases
    public const STATUS_ACTIVE = self::STATUS_DISETUJUI;
    public const STATUS_INACTIVE = self::STATUS_NONAKTIF;

    protected $table = 'tb_produk';

    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_penjual',
        'nama_produk',
        'kategori',
        'ukuran',
        'warna',
        'harga',
        'stok',
        'deskripsi',
        'gambar',
        'status',
        'alasan_penolakan',
        'moderated_at',
    ];

    protected $casts = [
        'id_penjual' => 'integer',
        'harga' => 'decimal:2',
        'stok' => 'integer',
        'moderated_at' => 'datetime',
    ];

    public function penjual(): BelongsTo
    {
        return $this->belongsTo(Penjual::class, 'id_penjual', 'id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'id_produk', 'id_produk')
            ->orderByDesc('tanggal_review')
            ->orderByDesc('id');
    }

    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_produk', 'id_produk');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DISETUJUI);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $this->scopeApproved($query);
    }

    public function scopeOwnedBy(Builder $query, int $penjualId): Builder
    {
        return $query->where('id_penjual', $penjualId);
    }

    /**
     * Filter products by search keyword, category, price range, size, and sorting.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? $filters['q'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('warna', 'like', "%{$search}%");
            });
        }

        $kategori = trim((string) ($filters['kategori'] ?? ''));
        if ($kategori !== '') {
            $query->whereRaw('LOWER(kategori) = ?', [Str::lower($kategori)]);
        }

        $ukuran = trim((string) ($filters['ukuran'] ?? ''));
        if ($ukuran !== '') {
            $query->where(function (Builder $q) use ($ukuran) {
                $q->whereRaw('LOWER(ukuran) = ?', [Str::lower($ukuran)])
                    ->orWhere('ukuran', 'like', "{$ukuran},%")
                    ->orWhere('ukuran', 'like', "%, {$ukuran},%")
                    ->orWhere('ukuran', 'like', "%,{$ukuran},%")
                    ->orWhere('ukuran', 'like', "%, {$ukuran}")
                    ->orWhere('ukuran', 'like', "%,{$ukuran}");
            });
        }

        if (isset($filters['harga_min']) && $filters['harga_min'] !== '' && is_numeric($filters['harga_min'])) {
            $query->where('harga', '>=', (float) $filters['harga_min']);
        }

        if (isset($filters['harga_max']) && $filters['harga_max'] !== '' && is_numeric($filters['harga_max'])) {
            $query->where('harga', '<=', (float) $filters['harga_max']);
        }

        return match ($filters['sort'] ?? 'terbaru') {
            'harga_asc' => $query->orderBy('harga', 'asc'),
            'harga_desc' => $query->orderBy('harga', 'desc'),
            'nama_asc' => $query->orderBy('nama_produk', 'asc'),
            default => $query->orderByDesc('id_produk'),
        };
    }

    public function getGambarUrlAttribute(): string
    {
        if (empty($this->gambar)) {
            $fallback = match (Str::lower((string) $this->kategori)) {
                'wanita' => 'images/produks/linen-midi-dress.jpg',
                'pria' => 'images/produks/oxford-slim-shirt.jpg',
                'sports' => 'images/produks/running-sneakers.jpg',
                'anak' => 'images/produks/kids-cotton-playset.jpg',
                'luxury' => 'images/produks/leather-tote-bag.jpg',
                'beauty' => 'images/produks/hydrating-serum.jpg',
                default => 'images/produks/linen-midi-dress.jpg',
            };

            return asset($fallback);
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://', '/'])) {
            return $this->gambar;
        }

        if (Str::startsWith($this->gambar, 'images/')) {
            return asset($this->gambar);
        }

        return asset('storage/' . ltrim($this->gambar, '/'));
    }

    public function getUkuranOptionsAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->ukuran))));
    }

    public function getWarnaOptionsAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->warna))));
    }

    public function getFormattedHargaAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->harga, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_MENUNGGU => 'Menunggu Moderasi',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_NONAKTIF => 'Nonaktif',
            default => ucfirst((string) $this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DISETUJUI => 'text-bg-success',
            self::STATUS_MENUNGGU => 'text-bg-warning text-dark',
            self::STATUS_DITOLAK => 'text-bg-danger',
            self::STATUS_NONAKTIF => 'text-bg-secondary',
            default => 'text-bg-light border',
        };
    }
}
