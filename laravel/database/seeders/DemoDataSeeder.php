<?php

namespace Database\Seeders;

use App\Models\DetailPesanan;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Mengisi data demo produk, pesanan, pembayaran, dan notifikasi
     * agar Halaman Utama dan Dashboard Admin langsung menampilkan data nyata.
     */
    public function run(): void
    {
        $penjualUtama = Penjual::first();
        $penjualKedua = Penjual::skip(1)->first() ?? $penjualUtama;
        $pembeli = Pembeli::first();

        if (!$penjualUtama || !$pembeli) {
            return;
        }

        $katalog = [
            // Wanita
            ['nama' => 'Kemeja Linen Relaxed Fit', 'kategori' => 'Wanita', 'ukuran' => 'M,L,XL', 'warna' => 'Beige', 'harga' => 225000, 'stok' => 22, 'status' => 'disetujui'],
            ['nama' => 'Celana Kulot Pleated Linen', 'kategori' => 'Wanita', 'ukuran' => 'S,M,L', 'warna' => 'Milo', 'harga' => 230000, 'stok' => 14, 'status' => 'ditolak'],
            ['nama' => 'Kemeja Batik Modern Slim', 'kategori' => 'Wanita', 'ukuran' => 'L,XL', 'warna' => 'Cokelat', 'harga' => 275000, 'stok' => 12, 'status' => 'disetujui'],
            ['nama' => 'Cardigan Rajut Cable Knit', 'kategori' => 'Wanita', 'ukuran' => 'S,M,L', 'warna' => 'Oatmeal', 'harga' => 255000, 'stok' => 10, 'status' => 'menunggu'],
            ['nama' => 'Tote Bag Kanvas Tebal', 'kategori' => 'Wanita', 'ukuran' => 'ALL', 'warna' => 'Broken White', 'harga' => 95000, 'stok' => 40, 'status' => 'disetujui'],
            ['nama' => 'Syal Rajut Hangat Musim Hujan', 'kategori' => 'Wanita', 'ukuran' => 'ALL', 'warna' => 'Abu-abu', 'harga' => 110000, 'stok' => 18, 'status' => 'ditolak'],
            ['nama' => 'Sepatu Heels Wanita', 'kategori' => 'Wanita', 'ukuran' => 'ALL', 'warna' => 'Hitam', 'harga' => 320000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Dress Batik Wanita', 'kategori' => 'Wanita', 'ukuran' => 'S,M,L,XL', 'warna' => 'Batik', 'harga' => 350000, 'stok' => 20, 'status' => 'disetujui'],

            // Pria
            ['nama' => 'Kaos Oversize Cotton Combed', 'kategori' => 'Pria', 'ukuran' => 'S,M,L,XL', 'warna' => 'Putih', 'harga' => 115000, 'stok' => 45, 'status' => 'disetujui'],
            ['nama' => 'Kaos Henley Lengan Panjang', 'kategori' => 'Pria', 'ukuran' => 'M,L,XL', 'warna' => 'Hitam', 'harga' => 135000, 'stok' => 30, 'status' => 'disetujui'],
            ['nama' => 'Kaos Stripe Vintage Retro', 'kategori' => 'Pria', 'ukuran' => 'S,M,L', 'warna' => 'Navy', 'harga' => 129000, 'stok' => 25, 'status' => 'disetujui'],
            ['nama' => 'Kaos Graphic Minimalist', 'kategori' => 'Pria', 'ukuran' => 'M,L,XL,XXL', 'warna' => 'Cream', 'harga' => 120000, 'stok' => 18, 'status' => 'menunggu'],
            ['nama' => 'Kemeja Flanel Kotak Klasik', 'kategori' => 'Pria', 'ukuran' => 'S,M,L,XL', 'warna' => 'Maroon', 'harga' => 210000, 'stok' => 19, 'status' => 'disetujui'],
            ['nama' => 'Kemeja Oxford Smart Casual', 'kategori' => 'Pria', 'ukuran' => 'M,L,XL', 'warna' => 'Biru Muda', 'harga' => 245000, 'stok' => 32, 'status' => 'disetujui'],
            ['nama' => 'Celana Chino Slim Tapered', 'kategori' => 'Pria', 'ukuran' => 'S,M,L,XL', 'warna' => 'Khaki', 'harga' => 265000, 'stok' => 28, 'status' => 'disetujui'],
            ['nama' => 'Celana Cargo Streetwear', 'kategori' => 'Pria', 'ukuran' => 'M,L,XL', 'warna' => 'Olive', 'harga' => 289000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Celana Denim Straight Cut', 'kategori' => 'Pria', 'ukuran' => 'M,L,XL,XXL', 'warna' => 'Indigo', 'harga' => 320000, 'stok' => 16, 'status' => 'disetujui'],
            ['nama' => 'Topi Baseball Twill Polos', 'kategori' => 'Pria', 'ukuran' => 'ALL', 'warna' => 'Hitam', 'harga' => 85000, 'stok' => 50, 'status' => 'disetujui'],
            ['nama' => 'Sepatu Sneakers Pria', 'kategori' => 'Pria', 'ukuran' => 'ALL', 'warna' => 'Putih', 'harga' => 450000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Kemeja Batik Pria Lengan Panjang', 'kategori' => 'Pria', 'ukuran' => 'M,L,XL', 'warna' => 'Batik', 'harga' => 300000, 'stok' => 20, 'status' => 'disetujui'],

            // Sports
            ['nama' => 'Jaket Bomber Parasut Windbreaker', 'kategori' => 'Sports', 'ukuran' => 'S,M,L,XL', 'warna' => 'Army', 'harga' => 340000, 'stok' => 24, 'status' => 'disetujui'],
            ['nama' => 'Hoodie Fleece Heavyweight', 'kategori' => 'Sports', 'ukuran' => 'M,L,XL,XXL', 'warna' => 'Charcoal', 'harga' => 295000, 'stok' => 35, 'status' => 'disetujui'],
            ['nama' => 'Kaos Olahraga Dry Fit Pria', 'kategori' => 'Sports', 'ukuran' => 'S,M,L,XL', 'warna' => 'Hitam', 'harga' => 145000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Celana Training Jogger', 'kategori' => 'Sports', 'ukuran' => 'S,M,L,XL', 'warna' => 'Hitam', 'harga' => 210000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Jaket Windbreaker Olahraga', 'kategori' => 'Sports', 'ukuran' => 'M,L,XL', 'warna' => 'Biru', 'harga' => 295000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Kaos Olahraga Dry Fit Wanita', 'kategori' => 'Sports', 'ukuran' => 'S,M,L,XL', 'warna' => 'Pink', 'harga' => 145000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Sepatu Lari Running', 'kategori' => 'Sports', 'ukuran' => 'ALL', 'warna' => 'Putih', 'harga' => 550000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Topi Sport Baseball', 'kategori' => 'Sports', 'ukuran' => 'ALL', 'warna' => 'Hitam', 'harga' => 85000, 'stok' => 20, 'status' => 'disetujui'],

            // Anak
            ['nama' => 'Kaos Anak Cotton Combed', 'kategori' => 'Anak', 'ukuran' => 'S,M,L', 'warna' => 'Kuning', 'harga' => 75000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Kemeja Anak Flanel', 'kategori' => 'Anak', 'ukuran' => 'S,M,L', 'warna' => 'Merah', 'harga' => 110000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Celana Anak Chino', 'kategori' => 'Anak', 'ukuran' => 'S,M,L', 'warna' => 'Khaki', 'harga' => 125000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Sepatu Anak Sneakers', 'kategori' => 'Anak', 'ukuran' => 'ALL', 'warna' => 'Putih', 'harga' => 220000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Tas Anak Sekolah', 'kategori' => 'Anak', 'ukuran' => 'ALL', 'warna' => 'Biru', 'harga' => 135000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Kemeja Batik Anak', 'kategori' => 'Anak', 'ukuran' => 'S,M,L', 'warna' => 'Batik', 'harga' => 150000, 'stok' => 20, 'status' => 'disetujui'],

            // Luxury
            ['nama' => 'Jaket Denim Trucker Wash', 'kategori' => 'Luxury', 'ukuran' => 'M,L,XL', 'warna' => 'Denim', 'harga' => 385000, 'stok' => 15, 'status' => 'disetujui'],
            ['nama' => 'Sabuk Kulit Minimalis', 'kategori' => 'Luxury', 'ukuran' => 'ALL', 'warna' => 'Cokelat Tua', 'harga' => 145000, 'stok' => 27, 'status' => 'disetujui'],
            ['nama' => 'Jaket Kulit Premium', 'kategori' => 'Luxury', 'ukuran' => 'M,L,XL', 'warna' => 'Hitam', 'harga' => 1500000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Sepatu Loafer Kulit', 'kategori' => 'Luxury', 'ukuran' => 'ALL', 'warna' => 'Cokelat', 'harga' => 520000, 'stok' => 20, 'status' => 'disetujui'],

            // Beauty
            ['nama' => 'Serum Wajah Vitamin C', 'kategori' => 'Beauty', 'ukuran' => 'ALL', 'warna' => 'Transparan', 'harga' => 145000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Bedak Compact Natural', 'kategori' => 'Beauty', 'ukuran' => 'ALL', 'warna' => 'Natural', 'harga' => 120000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Shampo Haircare Anti Rontok', 'kategori' => 'Beauty', 'ukuran' => 'ALL', 'warna' => 'Putih', 'harga' => 85000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Lipstik Matte Tahan Lama', 'kategori' => 'Beauty', 'ukuran' => 'ALL', 'warna' => 'Merah', 'harga' => 95000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Kuas Makeup Set 8pcs', 'kategori' => 'Beauty', 'ukuran' => 'ALL', 'warna' => 'Hitam', 'harga' => 110000, 'stok' => 20, 'status' => 'disetujui'],
            ['nama' => 'Parfum Floral 50ml', 'kategori' => 'Beauty', 'ukuran' => 'ALL', 'warna' => 'Transparan', 'harga' => 320000, 'stok' => 20, 'status' => 'disetujui'],
        ];

        foreach ($katalog as $index => $item) {
            $idPenjual = $index % 2 === 0 ? $penjualUtama->id : $penjualKedua->id;
            $gambar = $this->resolveProductPhoto($item['nama'], $item['kategori']);

            $produk = Produk::firstOrCreate(
                ['id_penjual' => $idPenjual, 'nama_produk' => $item['nama']],
                [
                    'kategori' => $item['kategori'],
                    'ukuran' => $item['ukuran'],
                    'warna' => $item['warna'],
                    'harga' => $item['harga'],
                    'stok' => $item['stok'],
                    'deskripsi' => 'Produk fashion pilihan berbahan nyaman untuk gaya kasual maupun semi-formal sehari-hari.',
                    'gambar' => $gambar,
                    'status' => $item['status'],
                ]
            );

            if (empty($produk->gambar)) {
                $produk->update(['gambar' => $gambar]);
            }
        }

        if (Pesanan::count() === 0) {
            $produkDisetujui = Produk::where('status', 'disetujui')->take(6)->get();
            $now = Carbon::now();

            $samples = [
                ['daysAgo' => 150, 'status_pesanan' => 'selesai', 'status_pembayaran' => 'valid', 'qty' => 2],
                ['daysAgo' => 120, 'status_pesanan' => 'selesai', 'status_pembayaran' => 'valid', 'qty' => 3],
                ['daysAgo' => 90,  'status_pesanan' => 'selesai', 'status_pembayaran' => 'valid', 'qty' => 2],
                ['daysAgo' => 60,  'status_pesanan' => 'selesai', 'status_pembayaran' => 'valid', 'qty' => 4],
                ['daysAgo' => 30,  'status_pesanan' => 'dikirim', 'status_pembayaran' => 'valid', 'qty' => 2],
                ['daysAgo' => 5,   'status_pesanan' => 'dibayar', 'status_pembayaran' => 'valid', 'qty' => 3],
                ['daysAgo' => 0,   'status_pesanan' => 'menunggu_verifikasi', 'status_pembayaran' => 'menunggu_verifikasi', 'qty' => 1],
                ['daysAgo' => 0,   'status_pesanan' => 'menunggu_pembayaran', 'status_pembayaran' => 'belum_bayar', 'qty' => 2],
            ];

            foreach ($samples as $idx => $sample) {
                $produk = $produkDisetujui[$idx % max(1, $produkDisetujui->count())] ?? null;
                if (!$produk) {
                    continue;
                }

                $tanggal = $now->copy()->subDays($sample['daysAgo']);
                $total = $produk->harga * $sample['qty'];

                $pesanan = Pesanan::create([
                    'id_pembeli' => $pembeli->id,
                    'tanggal_pesan' => $tanggal,
                    'status_pesanan' => $sample['status_pesanan'],
                    'total_harga' => $total,
                    'alamat_pengiriman' => $pembeli->alamat_pengiriman ?? 'Bandung',
                ]);

                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id,
                    'id_produk' => $produk->id_produk,
                    'jumlah' => $sample['qty'],
                    'harga_satuan' => $produk->harga,
                ]);

                Pembayaran::create([
                    'id_pesanan' => $pesanan->id,
                    'metode_pembayaran' => $idx % 2 === 0 ? 'transfer_bca' : 'ewallet_dana',
                    'status_pembayaran' => $sample['status_pembayaran'],
                    'tanggal_bayar' => $sample['status_pembayaran'] === 'valid' ? $tanggal : null,
                    'bukti_bayar' => null,
                ]);
            }
        }

        $adminUser = User::where('email', 'admin@demo.test')->first();
        if ($adminUser) {
            Notifikasi::firstOrCreate(
                [
                    'id_user' => $adminUser->id,
                    'jenis_notifikasi' => 'produk',
                    'isi_pesan' => 'Ada 3 produk baru menunggu moderasi admin.',
                ],
                ['status_baca' => false, 'tanggal_kirim' => now()]
            );
            Notifikasi::firstOrCreate(
                [
                    'id_user' => $adminUser->id,
                    'jenis_notifikasi' => 'pembayaran',
                    'isi_pesan' => '1 bukti pembayaran baru perlu diverifikasi.',
                ],
                ['status_baca' => false, 'tanggal_kirim' => now()]
            );
        }
    }

    private function resolveProductPhoto(string $nama, string $kategori): string
    {
        $uniqueMap = [
            // Wanita
            'Kemeja Linen Relaxed Fit' => 'images/produks/demo-kemeja-linen-wanita.jpg',
            'Celana Kulot Pleated Linen' => 'images/produks/demo-celana-kulot-linen.webp',
            'Kemeja Batik Modern Slim' => 'images/produks/batik-shirt.jpg',
            'Cardigan Rajut Cable Knit' => 'images/produks/demo-cardigan-rajut.webp',
            'Tote Bag Kanvas Tebal' => 'images/produks/demo-tote-bag-kanvas.webp',
            'Syal Rajut Hangat Musim Hujan' => 'images/produks/demo-syal-rajut.webp',
            'Sepatu Heels Wanita' => 'images/produks/demo-sepatu-heels-wanita.webp',
            'Dress Batik Wanita' => 'images/produks/demo-dress-batik-wanita.webp',

            // Pria
            'Kaos Oversize Cotton Combed' => 'images/produks/demo-kaos-oversize.jpg',
            'Kaos Henley Lengan Panjang' => 'images/produks/demo-kaos-henley.jpg',
            'Kaos Stripe Vintage Retro' => 'images/produks/demo-kaos-stripe.webp',
            'Kaos Graphic Minimalist' => 'images/produks/demo-kaos-graphic.jpg',
            'Kemeja Flanel Kotak Klasik' => 'images/produks/demo-kemeja-flanel.webp',
            'Kemeja Oxford Smart Casual' => 'images/produks/demo-kemeja-oxford-casual.webp',
            'Celana Chino Slim Tapered' => 'images/produks/demo-celana-chino-slim.webp',
            'Celana Cargo Streetwear' => 'images/produks/demo-celana-cargo.jpg',
            'Celana Denim Straight Cut' => 'images/produks/demo-celana-denim.webp',
            'Topi Baseball Twill Polos' => 'images/produks/baseball-cap.jpg',
            'Sepatu Sneakers Pria' => 'images/produks/demo-sneakers-pria.webp',
            'Kemeja Batik Pria Lengan Panjang' => 'images/produks/demo-kemeja-batik-pria.webp',

            // Sports
            'Jaket Bomber Parasut Windbreaker' => 'images/produks/demo-jaket-bomber.jpg',
            'Hoodie Fleece Heavyweight' => 'images/produks/demo-hoodie-fleece.jpg',
            'Kaos Olahraga Dry Fit Pria' => 'images/produks/demo-kaos-dryfit-pria.webp',
            'Celana Training Jogger' => 'images/produks/demo-celana-jogger.webp',
            'Jaket Windbreaker Olahraga' => 'images/produks/demo-jaket-windbreaker.jpg',
            'Kaos Olahraga Dry Fit Wanita' => 'images/produks/demo-kaos-dryfit-wanita.jpg',
            'Sepatu Lari Running' => 'images/produks/demo-sepatu-lari.webp',
            'Topi Sport Baseball' => 'images/produks/demo-topi-sport.webp',

            // Anak
            'Kaos Anak Cotton Combed' => 'images/produks/demo-kaos-anak.webp',
            'Kemeja Anak Flanel' => 'images/produks/demo-kemeja-anak.webp',
            'Celana Anak Chino' => 'images/produks/demo-celana-anak.webp',
            'Sepatu Anak Sneakers' => 'images/produks/demo-sepatu-anak.webp',
            'Tas Anak Sekolah' => 'images/produks/kids-backpack.jpg',
            'Kemeja Batik Anak' => 'images/produks/demo-kemeja-batik-anak.webp',

            // Luxury
            'Jaket Denim Trucker Wash' => 'images/produks/demo-jaket-denim.webp',
            'Sabuk Kulit Minimalis' => 'images/produks/demo-sabuk-kulit.webp',
            'Jaket Kulit Premium' => 'images/produks/demo-jaket-kulit.jpg',
            'Sepatu Loafer Kulit' => 'images/produks/demo-sepatu-loafer.webp',

            // Beauty
            'Serum Wajah Vitamin C' => 'images/produks/demo-serum-vitc.webp',
            'Bedak Compact Natural' => 'images/produks/demo-bedak-compact.webp',
            'Shampo Haircare Anti Rontok' => 'images/produks/demo-shampo-haircare.webp',
            'Lipstik Matte Tahan Lama' => 'images/produks/demo-lipstik-matte.webp',
            'Kuas Makeup Set 8pcs' => 'images/produks/demo-kuas-makeup.webp',
            'Parfum Floral 50ml' => 'images/produks/demo-parfum-floral.webp',
        ];

        return $uniqueMap[$nama] ?? 'images/produks/linen-midi-dress.jpg';
    }
}
