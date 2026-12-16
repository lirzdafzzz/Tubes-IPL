# Dokumentasi Jobdesk F5 — CHO & CO

Ringkasan implementasi dan status pekerjaan F5 pada proyek CHO & CO.

## 1. Layout Bersama

Layout utama berada di `laravel/resources/views/layouts/app.blade.php` dan memuat Bootstrap 5.3.3. Layout menyediakan navbar, area pencarian, akun, keranjang, notifikasi, footer, serta tempat untuk komponen alert dan confirmation modal.

| Area | Kondisi |
|---|---|
| Navbar dan layout | Tersedia dengan penyempurnaan responsivitas dan aksesibilitas |
| Pencarian, akun, keranjang, notifikasi | Elemen tampilan tersedia; integrasi data dan route belum lengkap |
| Footer | Tersedia di layout utama |
| Alert dan confirmation modal | Dipanggil dari layout |

Menu dan aksi yang memerlukan data pengguna atau backend belum dianggap sebagai integrasi fungsional hanya karena elemen UI tersedia.

## 2. Komponen Bersama

| Komponen | Fungsi dan catatan |
|---|---|
| `laravel/app/Support/FormatHelper.php` | Memformat harga ke Rupiah dan tanggal ke bahasa Indonesia |
| `laravel/resources/views/components/alert.blade.php` | Menampilkan flash message dan validation errors dengan escaping Blade |
| `laravel/resources/views/components/confirmation-modal.blade.php` | Modal konfirmasi Bootstrap dengan fungsi JavaScript `showConfirmation()` |
| `laravel/resources/views/components/pagination.blade.php` | Pagination Bootstrap responsif; halaman aktif memakai `aria-current="page"` |
| `laravel/resources/views/components/product-card.blade.php` | Kartu gambar, nama, kategori, harga, fallback gambar, dan indikator stok habis; belum memiliki tautan detail karena route detail belum tersedia |

Pengujian menemukan bahwa klik konfirmasi berulang pada confirmation modal dapat menjalankan callback lebih dari sekali. Temuan tersebut belum diperbaiki.

## 3. Homepage

File utama: `laravel/resources/views/home.blade.php`; route beranda: `laravel/routes/web.php`.

- Banner dan kategori dipertahankan.
- Tombol **SHOP NOW** menuju bagian Produk Terbaru.
- Bagian Produk Terbaru dan Produk Terlaris menggunakan Product Card dalam grid responsif.
- Saat ini route mengirim koleksi kosong untuk kedua bagian. Empty state ditampilkan sebagai gantinya; tidak ada produk dummy.
- Produk tidak ditampilkan sebelum kontrak status persetujuan F3 tersedia. Nilai default `active` pada schema tidak dianggap bukti persetujuan.
- Produk Terlaris menunggu kontrak F4 tentang transaksi berhasil dan jumlah produk terjual.

## 4. Payment

File tampilan: `laravel/resources/views/pembayaran/index.blade.php`.

- Halaman menggunakan layout utama dan menampilkan pilihan Transfer Bank, E-Wallet, serta COD secara visual.
- Informasi batas pembayaran 24 jam ditampilkan tanpa countdown palsu.
- Area unggah bukti, ringkasan pesanan, dan total pembayaran masih berupa placeholder.
- Pemilihan metode hanya mengubah tampilan. Belum ada penyimpanan pembayaran, unggah file sungguhan, atau verifikasi Admin.
- `PaymentMethodController` menyediakan daftar metode statis dan route yang tersedia adalah GET `/pembayaran`; integrasi pesanan dan pembayaran masih menunggu kontrak F1/F4.

## 5. Hasil Pengujian

Pengujian berikut dijalankan secara terarah, bukan sebagai satu rangkaian full suite.

| Pengujian | Hasil |
|---|---:|
| `tests/Unit/FormatHelperTest.php` | 11 tests, 13 assertions — lulus |
| `tests/Feature/AlertTest.php` | 8 tests, 26 assertions — lulus |
| `tests/js/confirmation-modal.test.js` | 8 tests — lulus; perilaku callback ganda tercatat |
| `tests/Feature/PaginationTest.php` | 7 tests, 13 assertions — lulus |
| `tests/Feature/ProductCardTest.php` | 10 tests, 18 assertions — lulus |
| `tests/Feature/HomepageTest.php` | 2 tests, 10 assertions — lulus |

PHP lint dan pemeriksaan kompilasi Blade terkait juga dijalankan pada perubahan yang relevan.

## 6. Pekerjaan yang Belum Selesai

- **Persetujuan produk F3:** nilai status atau scope produk yang disetujui Admin belum tersedia dalam kode. Homepage tetap menampilkan empty state sampai kontrak tersedia.
- **Produk Terlaris F4:** model dan schema pesanan/pembayaran belum menyediakan relasi, kuantitas, atau definisi transaksi berhasil yang dapat digunakan untuk pemeringkatan.
- **Katalog dan detail produk:** route katalog/detail belum tersedia; Product Card belum dapat mengarah ke halaman detail.
- **Payment:** penyimpanan pembayaran, upload bukti, validasi tenggat, verifikasi Admin, dan perubahan status pesanan belum terintegrasi.
- **Integrasi navbar:** pencarian, akun, keranjang, notifikasi, serta menu berdasarkan role masih memerlukan kontrak backend/auth yang sesuai.
- **Confirmation modal:** perlu tindak lanjut agar klik konfirmasi berulang tidak menjalankan callback berkali-kali.
- Pengujian end-to-end lintas modul dan pengujian full suite belum dilakukan.

Migration atau database tidak diubah dalam pekerjaan F5 ini.

## 7. Ringkasan Commit dan Branch GitHub

Repository: `lirzdafzzz/Tubes-IPL`

| Informasi | Nilai |
|---|---|
| Branch aktif | `fitur/metode-pembayaran` |
| Tracking branch | `origin/fitur/metode-pembayaran` |
| HEAD | `554730f` — `feat: menyelesaikan komponen bersama dan homepage` |
| Commit F5 terkait sebelumnya | `13f6b7a` — `feat: menambahkan fitur metode pembayaran` |

Saat pemeriksaan, HEAD lokal sama dengan HEAD remote untuk branch tersebut. Dokumentasi ini dibuat tanpa commit atau push.
