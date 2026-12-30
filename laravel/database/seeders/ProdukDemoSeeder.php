<?php

namespace Database\Seeders;

use App\Models\DetailPesanan;
use App\Models\Notifikasi;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProdukDemoSeeder extends Seeder
{
    /**
     * Seed demo sellers, fashion products, and initial reviews.
     *
     * @return void
     */
    public function run()
    {
        $studioUser = User::firstOrCreate(
            ['email' => 'studio@choco.test'],
            [
                'name' => 'CHO & CO Official Studio',
                'password' => Hash::make('password'),
                'role' => 'penjual',
                'status' => 'aktif',
            ]
        );

        $urbanUser = User::firstOrCreate(
            ['email' => 'urban@choco.test'],
            [
                'name' => 'Urban Muse Boutique',
                'password' => Hash::make('password'),
                'role' => 'penjual',
                'status' => 'aktif',
            ]
        );

        $studio = Penjual::firstOrCreate(
            ['id_user' => $studioUser->id],
            [
                'nama_toko' => 'CHO & CO Official Studio',
                'deskripsi_toko' => 'Koleksi fashion kurasi resmi CHO & CO untuk gaya kasual, formal, dan aktif.',
                'rating' => 4.90,
            ]
        );

        $urban = Penjual::firstOrCreate(
            ['id_user' => $urbanUser->id],
            [
                'nama_toko' => 'Urban Muse Boutique',
                'deskripsi_toko' => 'Butik streetwear, sports, dan aksesori modern untuk tampilan sehari-hari.',
                'rating' => 4.80,
            ]
        );

        if (Produk::where('nama_produk', 'Linen Breeze Midi Dress')->exists()) {
            return;
        }

        $items = [
            [
                'id_penjual' => $studio->id,
                'nama_produk' => 'Linen Breeze Midi Dress',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L',
                'warna' => 'Terracotta, Cream, Olive',
                'harga' => 349000,
                'stok' => 18,
                'deskripsi' => 'Midi dress berbahan linen premium yang adem dan jatuh elegan. Cocok untuk suasana santai maupun acara semi-formal.',
                'gambar' => 'images/produks/linen-midi-dress.jpg',
                'status' => Produk::STATUS_ACTIVE,
                'reviews' => [
                    ['nama_pengulas' => 'Nadia Putri', 'rating' => 5, 'komentar' => 'Bahannya adem banget dan potongannya pas di badan.'],
                    ['nama_pengulas' => 'Rani Kusuma', 'rating' => 4, 'komentar' => 'Warna terracotta-nya cakep, jahitan rapi.'],
                ],
            ],
            [
                'id_penjual' => $studio->id,
                'nama_produk' => 'Pleated Satin Wrap Skirt',
                'kategori' => 'Wanita',
                'ukuran' => 'XS, S, M',
                'warna' => 'Champagne, Hitam',
                'harga' => 279000,
                'stok' => 4,
                'deskripsi' => 'Rok lipit berbahan satin lembut dengan siluet A-line yang mudah dipadukan dengan blouse atau knitwear.',
                'gambar' => 'images/produks/pleated-satin-skirt.jpg',
                'status' => Produk::STATUS_ACTIVE,
                'reviews' => [
                    ['nama_pengulas' => 'Clarissa', 'rating' => 5, 'komentar' => 'Kilap satinnya mewah tapi tidak berlebihan.'],
                ],
            ],
            [
                'id_penjual' => $studio->id,
                'nama_produk' => 'Classic Oxford Slim Shirt',
                'kategori' => 'Pria',
                'ukuran' => 'M, L, XL',
                'warna' => 'Biru Langit, Putih, Navy',
                'harga' => 299000,
                'stok' => 24,
                'deskripsi' => 'Kemeja Oxford katun 100% dengan potongan slim fit modern. Nyaman dipakai kerja maupun hangout akhir pekan.',
                'gambar' => 'images/produks/oxford-slim-shirt.jpg',
                'status' => Produk::STATUS_ACTIVE,
                'reviews' => [
                    ['nama_pengulas' => 'Dimas Pratama', 'rating' => 5, 'komentar' => 'Cutting slim fit-nya pas, kain tebal tapi tetap sejuk.'],
                    ['nama_pengulas' => 'Bagas W.', 'rating' => 5, 'komentar' => 'Sudah beli warna biru dan putih, kualitas konsisten!'],
                ],
            ],
            [
                'id_penjual' => $studio->id,
                'nama_produk' => 'Chino Relaxed Trouser',
                'kategori' => 'Pria',
                'ukuran' => 'M, L, XL, XXL',
                'warna' => 'Khaki, Charcoal, Olive',
                'harga' => 329000,
                'stok' => 0,
                'deskripsi' => 'Celana chino katun stretch dengan potongan relaxed yang fleksibel dan rapi sepanjang hari.',
                'gambar' => 'images/produks/chino-relaxed-trouser.jpg',
                'status' => Produk::STATUS_DITOLAK,
                'alasan_penolakan' => 'Foto produk belum menampilkan detail bahan dan tabel ukuran lengkap. Mohon lengkapi deskripsi serta unggah foto lebih jelas.',
                'moderated_at' => now()->subDay(),
                'reviews' => [],
            ],
            [
                'id_penjual' => $studio->id,
                'nama_produk' => 'Oversized Knit Cardigan',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Oatmeal, Sage',
                'harga' => 389000,
                'stok' => 9,
                'deskripsi' => 'Cardigan rajut lembut dengan potongan oversized yang hangat dan ringan untuk layering sehari-hari.',
                'gambar' => 'images/produks/oversized-knit-cardigan.jpg',
                'status' => Produk::STATUS_MENUNGGU,
                'reviews' => [],
            ],
            [
                'id_penjual' => $studio->id,
                'nama_produk' => 'Kids Sunny Cotton Playset',
                'kategori' => 'Anak',
                'ukuran' => 'S, M, L',
                'warna' => 'Kuning Mustard, Biru',
                'harga' => 189000,
                'stok' => 15,
                'deskripsi' => 'Setelan kaus dan celana pendek anak berbahan katun combed lembut, ramah kulit dan menyerap keringat.',
                'gambar' => 'images/produks/kids-cotton-playset.jpg',
                'status' => Produk::STATUS_ACTIVE,
                'reviews' => [
                    ['nama_pengulas' => 'Bunda Arka', 'rating' => 5, 'komentar' => 'Anak saya suka banget, bahannya lembut dan warnanya cerah.'],
                ],
            ],
            [
                'id_penjual' => $studio->id,
                'nama_produk' => 'Monogram Leather Tote Bag',
                'kategori' => 'Luxury',
                'ukuran' => 'All Size',
                'warna' => 'Cognac, Espresso',
                'harga' => 1250000,
                'stok' => 3,
                'deskripsi' => 'Tas tote berbahan kulit sintetis premium bertekstur dengan kompartemen laptop 14 inci dan aksen hardware emas.',
                'gambar' => 'images/produks/leather-tote-bag.jpg',
                'status' => Produk::STATUS_ACTIVE,
                'reviews' => [
                    ['nama_pengulas' => 'Evelyn H.', 'rating' => 5, 'komentar' => 'Muat banyak barang kantor dan tampilannya sangat berkelas.'],
                ],
            ],
            [
                'id_penjual' => $urban->id,
                'nama_produk' => 'AeroStride Running Sneakers',
                'kategori' => 'Sports',
                'ukuran' => '39, 40, 41, 42',
                'warna' => 'Sage Green, Putih',
                'harga' => 599000,
                'stok' => 12,
                'deskripsi' => 'Sepatu lari ringan dengan bantalan midsole responsif dan upper mesh breathable untuk latihan harian.',
                'gambar' => 'images/produks/running-sneakers.jpg',
                'status' => Produk::STATUS_ACTIVE,
                'reviews' => [
                    ['nama_pengulas' => 'Fajar Nugroho', 'rating' => 5, 'komentar' => 'Empuk buat lari 5K, ukurannya juga akurat.'],
                ],
            ],
            [
                'id_penjual' => $urban->id,
                'nama_produk' => 'DryFit Training Tee',
                'kategori' => 'Sports',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Hitam, Navy, Abu',
                'harga' => 169000,
                'stok' => 30,
                'deskripsi' => 'Kaus olahraga quick-dry dengan sirkulasi udara optimal untuk gym, lari, dan aktivitas outdoor.',
                'gambar' => 'images/produks/dryfit-training-tee.jpg',
                'status' => Produk::STATUS_ACTIVE,
                'reviews' => [],
            ],
            [
                'id_penjual' => $urban->id,
                'nama_produk' => 'Velvet Glow Hydrating Serum',
                'kategori' => 'Beauty',
                'ukuran' => 'All Size',
                'warna' => 'Rose Gold',
                'harga' => 215000,
                'stok' => 20,
                'deskripsi' => 'Serum wajah ringan dengan niacinamide dan hyaluronic acid untuk menjaga kelembapan dan kecerahan kulit.',
                'gambar' => 'images/produks/hydrating-serum.jpg',
                'status' => Produk::STATUS_ACTIVE,
                'reviews' => [
                    ['nama_pengulas' => 'Salsa M.', 'rating' => 5, 'komentar' => 'Cepat meresap dan bikin kulit terasa lembap seharian.'],
                ],
            ],
        ];

        foreach ($items as $item) {
            $reviews = $item['reviews'] ?? [];
            unset($item['reviews']);

            $produk = Produk::create($item);

            foreach ($reviews as $review) {
                $emailSlug = Str::slug($review['nama_pengulas']) ?: 'pembeli';
                $buyerUser = User::firstOrCreate(
                    ['email' => "{$emailSlug}@buyer.choco.test"],
                    [
                        'name' => $review['nama_pengulas'],
                        'password' => Hash::make('password'),
                        'role' => 'pembeli',
                        'status' => 'aktif',
                    ]
                );
                $pembeli = Pembeli::firstOrCreate(['id_user' => $buyerUser->id]);

                Review::updateOrCreate(
                    [
                        'id_pembeli' => $pembeli->id,
                        'id_produk' => $produk->id_produk,
                    ],
                    [
                        'nama_pengulas' => $review['nama_pengulas'],
                        'rating' => $review['rating'],
                        'komentar' => $review['komentar'],
                        'tanggal_review' => now()->subDays(rand(1, 14)),
                    ]
                );
            }
        }

        // Seed contoh pesanan masuk & pendapatan untuk statistik Dashboard Penjual
        $demoBuyerUser = User::firstOrCreate(
            ['email' => 'nadia-putri@buyer.choco.test'],
            [
                'name' => 'Nadia Putri',
                'password' => Hash::make('password'),
                'role' => 'pembeli',
                'status' => 'aktif',
            ]
        );
        $demoBuyer = Pembeli::firstOrCreate(['id_user' => $demoBuyerUser->id]);

        $studioProduct1 = Produk::where('id_penjual', $studio->id)->where('status', Produk::STATUS_DISETUJUI)->first();
        $studioProduct2 = Produk::where('id_penjual', $studio->id)->where('status', Produk::STATUS_DISETUJUI)->skip(1)->first();
        $urbanProduct = Produk::where('id_penjual', $urban->id)->where('status', Produk::STATUS_DISETUJUI)->first();

        if (Pesanan::count() === 0 && $studioProduct1 && $studioProduct2) {
            $pesanan1 = Pesanan::create([
                'id_pembeli' => $demoBuyer->id,
                'tanggal_pesan' => now()->subDays(2),
                'status_pesanan' => 'diproses',
                'total_harga' => ($studioProduct1->harga * 2) + $studioProduct2->harga,
                'alamat_pengiriman' => 'Jl. Merdeka No. 12, Bandung',
            ]);

            DetailPesanan::create([
                'id_pesanan' => $pesanan1->id,
                'id_produk' => $studioProduct1->id_produk,
                'jumlah' => 2,
                'harga_satuan' => $studioProduct1->harga,
            ]);

            DetailPesanan::create([
                'id_pesanan' => $pesanan1->id,
                'id_produk' => $studioProduct2->id_produk,
                'jumlah' => 1,
                'harga_satuan' => $studioProduct2->harga,
            ]);

            if ($urbanProduct) {
                $pesanan2 = Pesanan::create([
                    'id_pembeli' => $demoBuyer->id,
                    'tanggal_pesan' => now()->subDay(),
                    'status_pesanan' => 'selesai',
                    'total_harga' => $urbanProduct->harga,
                    'alamat_pengiriman' => 'Jl. Sudirman No. 88, Jakarta',
                ]);

                DetailPesanan::create([
                    'id_pesanan' => $pesanan2->id,
                    'id_produk' => $urbanProduct->id_produk,
                    'jumlah' => 1,
                    'harga_satuan' => $urbanProduct->harga,
                ]);
            }
        }

        // Seed notifikasi penolakan untuk produk ditolak
        if (Notifikasi::where('id_user', $studioUser->id)->count() === 0) {
            Notifikasi::create([
                'id_user' => $studioUser->id,
                'jenis_notifikasi' => 'moderasi_produk',
                'isi_pesan' => 'Produk "Chino Relaxed Trouser" ditolak oleh Admin. Alasan: Foto produk belum menampilkan detail bahan dan tabel ukuran lengkap. Mohon lengkapi deskripsi serta unggah foto lebih jelas.',
                'status_baca' => false,
                'tanggal_kirim' => now()->subDay(),
            ]);
        }
    }
}
