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
     * dengan nama, kategori, ukuran, warna, dan foto produk yang 100% sesuai dan unik.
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
            // ================= WANITA =================
            [
                'nama' => 'Blouse Kasual Lengan Pendek Wanita',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Putih',
                'harga' => 195000,
                'stok' => 22,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kemeja-linen-wanita.jpg',
                'deskripsi' => 'Blouse lengan pendek wanita berbahan katun lembut dengan potongan boat-neck yang nyaman dipakai sehari-hari.',
            ],
            [
                'nama' => 'Kaos Katun Kasual Wanita',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Ungu',
                'harga' => 135000,
                'stok' => 18,
                'status' => 'menunggu',
                'gambar' => 'images/produks/demo-kaos-graphic.jpg',
                'deskripsi' => 'Kaos katun wanita V-neck dengan desain kasual ringan dan breathable untuk aktivitas santai.',
            ],
            [
                'nama' => 'Midi Dress Abu Kasual Wanita',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L',
                'warna' => 'Abu-abu',
                'harga' => 265000,
                'stok' => 10,
                'status' => 'menunggu',
                'gambar' => 'images/produks/demo-cardigan-rajut.webp',
                'deskripsi' => 'Midi dress wanita warna abu-abu dengan potongan modern yang rapi dan mudah dipadupadankan.',
            ],
            [
                'nama' => 'Dress Tartan Kotak Wanita',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L',
                'warna' => 'Merah Tartan',
                'harga' => 285000,
                'stok' => 18,
                'status' => 'ditolak',
                'gambar' => 'images/produks/demo-syal-rajut.webp',
                'deskripsi' => 'Dress wanita motif tartan klasik dengan siluet feminin untuk gaya kasual maupun semi-formal.',
            ],
            [
                'nama' => 'Dress Hijau Kasual Wanita',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L',
                'warna' => 'Hijau Pea',
                'harga' => 275000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-celana-jogger.webp',
                'deskripsi' => 'Dress wanita warna hijau segar berbahan ringan dan jatuh elegan untuk acara siang maupun santai.',
            ],
            [
                'nama' => 'Evening Gown Hitam Wanita',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Hitam',
                'harga' => 450000,
                'stok' => 15,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-dress-batik-wanita.webp',
                'deskripsi' => 'Gaun malam hitam elegan dengan potongan ramping untuk pesta dan acara formal.',
            ],
            [
                'nama' => 'Setelan Rok Kulit Wanita',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L',
                'warna' => 'Hitam',
                'harga' => 360000,
                'stok' => 14,
                'status' => 'ditolak',
                'gambar' => 'images/produks/demo-celana-kulot-linen.webp',
                'deskripsi' => 'Setelan atasan korset dan rok beraksen kulit modern untuk tampilan bold dan stylish.',
            ],
            [
                'nama' => 'Rok Midi Hitam Korset Wanita',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L',
                'warna' => 'Hitam',
                'harga' => 340000,
                'stok' => 16,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-celana-denim.webp',
                'deskripsi' => 'Setelan rok midi hitam elegan dengan detail pinggang pas untuk acara formal maupun malam.',
            ],
            [
                'nama' => 'Setelan Blazer Formal Wanita',
                'kategori' => 'Wanita',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Merah Hitam',
                'harga' => 480000,
                'stok' => 12,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-celana-chino-slim.webp',
                'deskripsi' => 'Setelan blazer dan celana formal wanita bermotif modern untuk tampilan profesional.',
            ],
            [
                'nama' => 'Handbag Wanita Biru Elegan',
                'kategori' => 'Wanita',
                'ukuran' => 'All Size',
                'warna' => 'Biru',
                'harga' => 295000,
                'stok' => 40,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-tote-bag-kanvas.webp',
                'deskripsi' => 'Tas tangan wanita berwarna biru dengan kompartemen luas dan tali bahu yang nyaman.',
            ],
            [
                'nama' => 'Sepatu Heels Wanita Hitam',
                'kategori' => 'Wanita',
                'ukuran' => '36, 37, 38, 39, 40',
                'warna' => 'Hitam',
                'harga' => 380000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-sepatu-heels-wanita.webp',
                'deskripsi' => 'Sepatu hak tinggi wanita berwarna hitam klasik dengan desain ramping untuk acara kantor dan pesta.',
            ],

            // ================= PRIA =================
            [
                'nama' => 'Kaos Raglan Slim Fit Pria',
                'kategori' => 'Pria',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Putih Hitam',
                'harga' => 125000,
                'stok' => 45,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kaos-oversize.jpg',
                'deskripsi' => 'Kaos raglan lengan tiga perempat pria berbahan katun lembut dengan potongan slim fit.',
            ],
            [
                'nama' => 'Kaos Lengan Panjang Kasual Pria',
                'kategori' => 'Pria',
                'ukuran' => 'M, L, XL',
                'warna' => 'Biru Navy',
                'harga' => 145000,
                'stok' => 30,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kaos-henley.jpg',
                'deskripsi' => 'Kaos lengan panjang pria berbahan katun adem untuk gaya kasual minimalis.',
            ],
            [
                'nama' => 'Kaos Graphic Pria Hitam',
                'kategori' => 'Pria',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Hitam',
                'harga' => 139000,
                'stok' => 25,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kaos-stripe.webp',
                'deskripsi' => 'Kaos pria hitam dengan sablon grafis modern berbahan katun combed nyaman dipakai.',
            ],
            [
                'nama' => 'Kemeja Flanel Kotak Pria',
                'kategori' => 'Pria',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Merah Kotak',
                'harga' => 210000,
                'stok' => 19,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kemeja-flanel.webp',
                'deskripsi' => 'Kemeja flanel kotak-kotak klasik pria berbahan lembut yang cocok dipakai tunggal atau sebagai outer.',
            ],
            [
                'nama' => 'Kemeja Kotak Biru Hitam Pria',
                'kategori' => 'Pria',
                'ukuran' => 'M, L, XL',
                'warna' => 'Biru Hitam',
                'harga' => 220000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kaos-dryfit-pria.webp',
                'deskripsi' => 'Kemeja kotak biru hitam pria dengan potongan rapi untuk gaya smart casual harian.',
            ],
            [
                'nama' => 'Kemeja Lengan Pendek Kasual Pria',
                'kategori' => 'Pria',
                'ukuran' => 'M, L, XL',
                'warna' => 'Biru Muda',
                'harga' => 205000,
                'stok' => 32,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kemeja-oxford-casual.webp',
                'deskripsi' => 'Kemeja lengan pendek kasual pria berbahan katun ringan yang sejuk sepanjang hari.',
            ],
            [
                'nama' => 'Kemeja Kotak Smart Casual Pria',
                'kategori' => 'Pria',
                'ukuran' => 'M, L, XL',
                'warna' => 'Cokelat Kotak',
                'harga' => 235000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kemeja-batik-pria.webp',
                'deskripsi' => 'Kemeja kotak pria lengan panjang berbahan katun halus untuk kerja maupun acara santai.',
            ],
            [
                'nama' => 'Kemeja Batik Pria Lengan Panjang',
                'kategori' => 'Pria',
                'ukuran' => 'M, L, XL',
                'warna' => 'Cokelat Batik',
                'harga' => 295000,
                'stok' => 16,
                'status' => 'disetujui',
                'gambar' => 'images/produks/batik-shirt.jpg',
                'deskripsi' => 'Kemeja batik pria lengan panjang motif modern warna cokelat dengan potongan slim fit elegan.',
            ],
            [
                'nama' => 'Jaket Katun Kasual Pria',
                'kategori' => 'Pria',
                'ukuran' => 'M, L, XL',
                'warna' => 'Khaki',
                'harga' => 345000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-celana-cargo.jpg',
                'deskripsi' => 'Jaket katun pria warna khaki dengan banyak saku fungsional untuk gaya harian maupun outdoor.',
            ],
            [
                'nama' => 'Topi Baseball Twill Polos',
                'kategori' => 'Pria',
                'ukuran' => 'All Size',
                'warna' => 'Hitam',
                'harga' => 85000,
                'stok' => 50,
                'status' => 'disetujui',
                'gambar' => 'images/produks/baseball-cap.jpg',
                'deskripsi' => 'Topi baseball katun twill hitam polos dengan pengatur ukuran di bagian belakang.',
            ],
            [
                'nama' => 'Sepatu Sneakers High-Top Pria',
                'kategori' => 'Pria',
                'ukuran' => '40, 41, 42, 43',
                'warna' => 'Merah Hitam',
                'harga' => 550000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-sneakers-pria.webp',
                'deskripsi' => 'Sepatu sneakers high-top pria dengan kombinasi warna merah hitam dan sol karet anti-slip.',
            ],

            // ================= SPORTS =================
            [
                'nama' => 'Jaket Windbreaker Olahraga',
                'kategori' => 'Sports',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Biru Navy',
                'harga' => 320000,
                'stok' => 24,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-jaket-bomber.jpg',
                'deskripsi' => 'Jaket windbreaker ringan tahan angin dan gerimis, ideal untuk lari pagi maupun bersepeda.',
            ],
            [
                'nama' => 'Jaket Outdoor Sport Fleece 3-in-1',
                'kategori' => 'Sports',
                'ukuran' => 'M, L, XL, XXL',
                'warna' => 'Ungu Gelap',
                'harga' => 420000,
                'stok' => 35,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-hoodie-fleece.jpg',
                'deskripsi' => 'Jaket outdoor berlapis fleece hangat yang tahan angin untuk hiking dan olahraga cuaca dingin.',
            ],
            [
                'nama' => 'Kaos Olahraga Dry Fit Wanita',
                'kategori' => 'Sports',
                'ukuran' => 'S, M, L, XL',
                'warna' => 'Merah',
                'harga' => 145000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kaos-dryfit-wanita.jpg',
                'deskripsi' => 'Kaos olahraga wanita berbahan moisture-wicking cepat kering untuk gym, yoga, dan lari.',
            ],
            [
                'nama' => 'Sepatu Lari Running Trainers',
                'kategori' => 'Sports',
                'ukuran' => '39, 40, 41, 42',
                'warna' => 'Multicolor',
                'harga' => 560000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-sepatu-lari.webp',
                'deskripsi' => 'Sepatu lari dengan bantalan empuk dan grip responsif untuk latihan lari jarak pendek maupun jauh.',
            ],
            [
                'nama' => 'Sepatu Olahraga Lapangan Cleats',
                'kategori' => 'Sports',
                'ukuran' => '40, 41, 42, 43',
                'warna' => 'Biru Putih',
                'harga' => 490000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kemeja-batik-anak.webp',
                'deskripsi' => 'Sepatu olahraga lapangan dengan traksi kuat dan desain ergonomis untuk performa maksimal.',
            ],
            [
                'nama' => 'Tas Ransel Outdoor Sport',
                'kategori' => 'Sports',
                'ukuran' => 'All Size',
                'warna' => 'Biru Navy',
                'harga' => 310000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-jaket-windbreaker.jpg',
                'deskripsi' => 'Tas ransel outdoor tahan air berkapasitas besar untuk perlengkapan olahraga dan perjalanan.',
            ],
            [
                'nama' => 'Kacamata Sport UV Protection',
                'kategori' => 'Sports',
                'ukuran' => 'All Size',
                'warna' => 'Hitam',
                'harga' => 165000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-topi-sport.webp',
                'deskripsi' => 'Kacamata hitam sport dengan lensa pelindung UV400 untuk aktivitas lari dan bersepeda siang hari.',
            ],

            // ================= ANAK =================
            [
                'nama' => 'Dress Biru Kasual Anak',
                'kategori' => 'Anak',
                'ukuran' => 'S, M, L',
                'warna' => 'Biru',
                'harga' => 125000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kaos-anak.webp',
                'deskripsi' => 'Dress anak perempuan warna biru cerah berbahan katun lembut yang nyaman dipakai bermain.',
            ],
            [
                'nama' => 'Summer Dress Anak Perempuan',
                'kategori' => 'Anak',
                'ukuran' => 'S, M, L',
                'warna' => 'Floral',
                'harga' => 135000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kemeja-anak.webp',
                'deskripsi' => 'Dress musim panas anak bermotif ceria berbahan adem dan ramah di kulit anak.',
            ],
            [
                'nama' => 'Dress Pendek Anak Ceria',
                'kategori' => 'Anak',
                'ukuran' => 'S, M, L',
                'warna' => 'Merah Muda',
                'harga' => 120000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-celana-anak.webp',
                'deskripsi' => 'Dress pendek anak dengan potongan longgar sehingga bebas bergerak sepanjang hari.',
            ],
            [
                'nama' => 'Sepatu Sneakers Sport Anak',
                'kategori' => 'Anak',
                'ukuran' => '32, 33, 34, 35',
                'warna' => 'Putih Merah',
                'harga' => 240000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-sepatu-anak.webp',
                'deskripsi' => 'Sepatu sneakers anak ringan warna putih merah dengan bantalan empuk untuk sekolah dan bermain.',
            ],
            [
                'nama' => 'Tas Ransel Sekolah Anak',
                'kategori' => 'Anak',
                'ukuran' => 'All Size',
                'warna' => 'Biru',
                'harga' => 165000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/kids-backpack.jpg',
                'deskripsi' => 'Tas ransel sekolah anak warna biru dengan tali bahu empuk dan kantong botol minum samping.',
            ],

            // ================= LUXURY =================
            [
                'nama' => 'Tas Kulit Luxury Desainer',
                'kategori' => 'Luxury',
                'ukuran' => 'All Size',
                'warna' => 'Hitam',
                'harga' => 2450000,
                'stok' => 15,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-jaket-denim.webp',
                'deskripsi' => 'Tas kulit desainer berstruktur elegan dengan detail hardware premium untuk tampilan eksklusif.',
            ],
            [
                'nama' => 'Jam Tangan Strap Kulit Luxury',
                'kategori' => 'Luxury',
                'ukuran' => 'All Size',
                'warna' => 'Cokelat Tua',
                'harga' => 1350000,
                'stok' => 27,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-sabuk-kulit.webp',
                'deskripsi' => 'Jam tangan analog luxury dengan strap kulit cokelat asli dan dial minimalis berkelas.',
            ],
            [
                'nama' => 'Jaket Kulit Biker Premium',
                'kategori' => 'Luxury',
                'ukuran' => 'M, L, XL',
                'warna' => 'Hitam',
                'harga' => 1500000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-jaket-kulit.jpg',
                'deskripsi' => 'Jaket kulit moto biker hitam premium dengan resleting metalik dan potongan tajam elegan.',
            ],
            [
                'nama' => 'Sepatu Slip-On Kulit Luxury',
                'kategori' => 'Luxury',
                'ukuran' => '39, 40, 41, 42',
                'warna' => 'Hitam Cokelat',
                'harga' => 620000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-sepatu-loafer.webp',
                'deskripsi' => 'Alas kaki slip-on kulit kombinasi hitam cokelat yang empuk dan berkelas.',
            ],

            // ================= BEAUTY =================
            [
                'nama' => 'Hydrating Body & Face Lotion',
                'kategori' => 'Beauty',
                'ukuran' => 'All Size',
                'warna' => 'Putih',
                'harga' => 115000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-serum-vitc.webp',
                'deskripsi' => 'Lotion pelembap harian untuk wajah dan tubuh yang cepat meresap tanpa rasa lengket.',
            ],
            [
                'nama' => 'Bedak Tabur Compact Natural',
                'kategori' => 'Beauty',
                'ukuran' => 'All Size',
                'warna' => 'Natural',
                'harga' => 120000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-bedak-compact.webp',
                'deskripsi' => 'Bedak halus hasil akhir matte natural untuk mengontrol minyak sepanjang hari.',
            ],
            [
                'nama' => 'Ultra Moisture Shea Body Wash',
                'kategori' => 'Beauty',
                'ukuran' => 'All Size',
                'warna' => 'Putih',
                'harga' => 95000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-shampo-haircare.webp',
                'deskripsi' => 'Sabun mandi cair dengan kandungan shea butter untuk menjaga kelembapan kulit.',
            ],
            [
                'nama' => 'Lipstik Matte Merah Tahan Lama',
                'kategori' => 'Beauty',
                'ukuran' => 'All Size',
                'warna' => 'Merah',
                'harga' => 105000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-lipstik-matte.webp',
                'deskripsi' => 'Lipstik matte berpigmen tinggi warna merah klasik yang lembut dan tahan lama di bibir.',
            ],
            [
                'nama' => 'Eyeshadow Palette Natural Mirror',
                'kategori' => 'Beauty',
                'ukuran' => 'All Size',
                'warna' => 'Nude Earth',
                'harga' => 155000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-kuas-makeup.webp',
                'deskripsi' => 'Palet eyeshadow bernuansa natural lengkap dengan cermin praktis untuk riasan harian.',
            ],
            [
                'nama' => 'Parfum Floral Eau de Parfum 50ml',
                'kategori' => 'Beauty',
                'ukuran' => 'All Size',
                'warna' => 'Floral',
                'harga' => 380000,
                'stok' => 20,
                'status' => 'disetujui',
                'gambar' => 'images/produks/demo-parfum-floral.webp',
                'deskripsi' => 'Eau de parfum beraroma bunga segar dan elegan yang tahan lama hingga 8 jam.',
            ],
        ];

        foreach ($katalog as $index => $item) {
            $idPenjual = $index % 2 === 0 ? $penjualUtama->id : $penjualKedua->id;

            Produk::updateOrCreate(
                ['id_penjual' => $idPenjual, 'nama_produk' => $item['nama']],
                [
                    'kategori' => $item['kategori'],
                    'ukuran' => $item['ukuran'],
                    'warna' => $item['warna'],
                    'harga' => $item['harga'],
                    'stok' => $item['stok'],
                    'deskripsi' => $item['deskripsi'],
                    'gambar' => $item['gambar'],
                    'status' => $item['status'],
                ]
            );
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
}
