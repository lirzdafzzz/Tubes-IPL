<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // Nama tabel pada database
    protected $table = 'tb_produk';

    // Primary key tabel
    protected $primaryKey = 'id_produk';

    // Kolom yang dapat diisi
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
    ];
}
