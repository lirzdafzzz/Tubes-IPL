# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## Sistem Informasi E-Commerce Fashion dan Lifestyle CHO & CO

**Catatan versi:** Dokumen ini menggunakan format PRD contoh dan disesuaikan dengan tugas e-commerce fashion CHO & CO. Aplikasi menggunakan Laravel 9, Blade, Bootstrap, dan MySQL. Migrasi repo saat ini masih berupa kerangka: tabel `users` dan `tb_produk` mempunyai kolom bisnis, sedangkan tabel domain lainnya sebagian besar baru berisi `id`, `created_at`, dan `updated_at`. Karena itu, kebutuhan fitur di bawah adalah target aplikasi; kekurangan skema yang perlu diselesaikan ditandai secara eksplisit. Batas 17 tabel dipertahankan dan tidak ada tabel baru yang diusulkan.

---

## 1. Gambaran Umum dan Tujuan

### 1.1 Deskripsi Singkat

Sistem Informasi E-Commerce Fashion dan Lifestyle CHO & CO adalah aplikasi web untuk menampilkan dan menjual produk fashion. Pembeli dapat mencari produk, mengelola keranjang, membuat pesanan, mengunggah bukti pembayaran, memantau status pesanan, dan memberikan review. Penjual mengelola produk dan memproses pesanan. Admin mengelola akses pengguna, memoderasi produk, memverifikasi pembayaran, dan melihat laporan.

Pembayaran pada versi ini dilakukan secara manual. Aplikasi mencatat informasi pesanan dan pembayaran, tetapi tidak mengirim dana atau terhubung ke payment gateway.

### 1.2 Tujuan Sistem

- Menyediakan katalog produk fashion yang dapat dicari dan difilter.
- Memungkinkan penjual mengelola produk, stok, dan pesanan miliknya.
- Memungkinkan pembeli melakukan checkout dengan validasi stok.
- Mencatat pesanan, detail harga, alamat pengiriman, dan status pembayaran.
- Membatasi data dan tindakan pengguna berdasarkan peran.
- Menyediakan moderasi produk, notifikasi, review, serta laporan transaksi.
- Menggunakan skema 17 tabel yang telah tersedia; perubahan kolom dilakukan melalui migration dan tanpa menambah tabel.

### 1.3 Target Pengguna

**1. Pembeli**

- Membuat akun, melihat katalog, mencari produk, dan mengelola keranjang.
- Membuat pesanan dan mengunggah bukti pembayaran.
- Melihat pesanan sendiri dan memperbarui status penerimaan.
- Memberikan satu review untuk produk yang telah dibeli sesuai ketentuan aplikasi.

**2. Penjual**

- Membuat profil toko dan mengelola produk serta stok miliknya.
- Mengajukan produk untuk moderasi.
- Melihat dan memperbarui status pesanan yang berisi produk tokonya.
- Melihat ringkasan penjualan tokonya.

**3. Admin**

- Mengelola data pengguna yang tersedia dan memastikan akun memiliki peran yang benar.
- Menyetujui atau menolak produk.
- Memeriksa bukti dan memperbarui status pembayaran.
- Melihat ringkasan transaksi dan laporan.

---

## 2. Lingkup Fitur (Scope)

### 2.1 In-Scope (Wajib Dibangun)

**1. Login, Registrasi, dan Hak Akses**

Pengguna mendaftar dan login dengan email serta password. Peran aplikasi adalah `pembeli`, `penjual`, dan `admin`. Hak akses diperiksa pada backend, bukan hanya dengan menyembunyikan tombol di frontend.

Migrasi `users` saat ini belum mempunyai kolom `role`. Penyimpanan peran harus disepakati dan ditambahkan melalui migration pada tabel yang sudah ada sebelum fitur otorisasi dianggap selesai.

**2. Profil Pengguna**

- Pembeli mengelola nama, email, password, dan alamat pengiriman.
- Penjual mengelola nama, email, nama toko, dan deskripsi toko.
- Admin mengelola data akun sesuai kolom yang tersedia.
- Status aktif/nonaktif akun dan penghapusan akun bukan bagian versi ini karena kolom dan aturan retensi datanya belum tersedia.

**3. Beranda, Katalog, dan Pencarian**

- Menampilkan produk yang berstatus aplikasi `disetujui`.
- Mencari produk berdasarkan nama atau deskripsi.
- Memfilter kategori, rentang harga, ukuran, dan mengurutkan hasil.
- Menampilkan detail produk, harga, stok, ukuran, warna, deskripsi, dan gambar.

Kategori aplikasi: `Wanita`, `Pria`, `Sports`, `Anak`, `Luxury`, dan `Beauty`. Kategori disimpan sebagai string; database saat ini tidak memakai tabel kategori atau ENUM.

**4. Pengelolaan Produk oleh Penjual**

- Membuat, melihat, mengubah, dan menghapus produk milik sendiri jika tidak terikat pada transaksi yang harus dipertahankan.
- Mengelola nama, kategori, ukuran, warna, harga, stok, deskripsi, dan gambar.
- Produk baru berstatus aplikasi `menunggu` sampai dimoderasi.
- Produk berstatus `ditolak` dapat diperbaiki dan diajukan kembali.

**5. Moderasi Produk oleh Admin**

- Melihat daftar produk yang menunggu moderasi.
- Menyetujui atau menolak produk.
- Menampilkan alasan penolakan kepada penjual.
- Hanya produk berstatus aplikasi `disetujui` yang tampil pada katalog pembeli.

Kolom `status` produk yang ada saat ini berupa string dengan default legacy `active`. Kolom alasan penolakan belum tersedia dan perlu ditambahkan jika fitur tersebut dipakai.

**6. Keranjang dan Checkout**

- Pembeli menambah, mengubah jumlah, dan menghapus item keranjang.
- Keranjang hanya berisi produk dari satu penjual dalam satu waktu; validasi dilakukan pada aplikasi.
- Sistem memeriksa status produk dan stok sebelum checkout.
- Checkout menyimpan alamat pengiriman dan harga satuan sebagai data transaksi.
- Stok berkurang dalam transaksi database setelah pesanan berhasil dibuat.

**7. Pesanan dan Invoice**

- Pembeli melihat riwayat serta detail pesanan miliknya.
- Aplikasi menampilkan invoice dalam halaman web; file PDF tidak diwajibkan.
- Penjual hanya dapat melihat pesanan yang memuat produknya.
- Status pesanan mengikuti alur pada Bagian 4 dan 7.
- Nama dan ukuran produk tidak tersimpan sebagai snapshot pada skema saat ini; detail historis mengacu pada produk terkait.

**8. Pembayaran Manual**

- Pembeli memilih metode pembayaran yang tersedia dan mengunggah bukti pembayaran.
- Admin memeriksa bukti dan memperbarui status menjadi valid atau ditolak.
- Pembayaran tidak diproses otomatis dan tidak menggunakan payment gateway.
- Bukti pembayaran dibatasi tipe dan ukuran file sesuai aturan teknis.

**9. Pengiriman dan Penyelesaian Pesanan**

- Penjual memperbarui status pesanan, termasuk status `dikirim`.
- Pembeli dapat mengonfirmasi pesanan diterima.
- Aplikasi menampilkan status pesanan, tetapi tidak menyediakan pemilihan kurir, nomor resi, atau pelacakan kurir.

**10. Pembatalan, Kadaluarsa, dan Stok**

- Pembeli dapat membatalkan pesanan yang belum dibayar sesuai aturan status.
- Pesanan yang tidak dibayar selama 24 jam dapat ditandai `kadaluarsa` oleh proses terjadwal.
- Stok dikembalikan satu kali jika pesanan dibatalkan atau kadaluarsa.
- Perubahan status dan stok dilakukan secara atomik.

**11. Notifikasi**

Aplikasi mencatat notifikasi terkait produk, pesanan, dan pembayaran. Notifikasi disimpan pada tabel `notifikasis` yang saat ini belum mempunyai kolom bisnis.

**12. Review**

- Pembeli dapat memberikan satu review untuk satu produk setelah pesanan terkait selesai.
- Review berisi rating dan komentar.
- Balasan penjual dan moderasi review oleh admin tidak termasuk versi ini.
- Tabel `reviews` saat ini masih kosong selain kolom bawaan; kolom review dan keterkaitan dengan pesanan merupakan kebutuhan skema yang belum tersedia.

**13. Laporan**

- Admin melihat ringkasan transaksi dan pendapatan.
- Penjual melihat ringkasan penjualan tokonya sendiri.
- Laporan dapat diunduh sebagai CSV dan PDF sisi server.
- Laporan akuntansi dan laporan pajak bukan bagian versi ini.

### 2.2 Out-of-Scope (Tidak Dibangun pada Versi Ini)

- Penambahan tabel di luar 17 tabel yang sudah ada.
- Payment gateway dan transfer dana otomatis.
- Integrasi API kurir, ongkir aktual, nomor resi, dan pelacakan pengiriman.
- Pesanan yang berisi produk dari beberapa penjual.
- Wishlist, kupon, chat pembeli-penjual, retur/refund, dan banner dinamis.
- Balasan penjual pada review dan moderasi review oleh admin.
- Status aktif/nonaktif akun dan penghapusan akun.
- Aplikasi mobile native, login sosial, multi-bahasa, dan deployment produksi.

---

## 3. Tech Stack dan Constraints (Batasan Teknis)

### 3.1 Tech Stack

1. **Frontend:** Blade Template, Bootstrap 5.3.3, dan Bootstrap Icons dari CDN.
2. **Backend:** PHP 8+ dan Laravel 9 sesuai `composer.json`.
3. **Database:** MySQL atau MariaDB yang kompatibel dengan migration Laravel.
4. **Autentikasi:** Session Laravel.
5. **Version Control:** Git dan GitHub; pekerjaan dilakukan pada branch dan digabungkan melalui pull request.

`barryvdh/laravel-dompdf` v3.1.2 digunakan untuk ekspor PDF laporan dan membutuhkan PHP 8.1+. Batas minimum PHP proyek diselaraskan menjadi `^8.1`. Chart.js, Tailwind, dan Alpine.js tidak tercantum pada dependency frontend/backend saat ini.

### 3.2 Batasan Teknis

- Nama tabel mengikuti migration repo, termasuk `tb_produk`; jangan mengasumsikan Laravel memakai nama tabel plural standar untuk produk.
- Total tabel database tetap 17. Jika ada kebutuhan kolom baru, perubahan dilakukan melalui migration pada tabel yang sudah ada setelah disepakati tim.
- Migrasi bisnis saat ini belum melengkapi sebagian besar tabel domain. Fitur tidak boleh dianggap sudah tersimpan dengan benar sebelum kolom dan relasinya tersedia.
- Role, status, dan kategori disimpan sebagai string dan divalidasi pada lapisan aplikasi; tidak ada ENUM database untuk nilai tersebut.
- Operasi yang mengubah beberapa tabel, seperti checkout dan pemulihan stok, wajib menggunakan `DB::transaction`.
- Akses data menggunakan Eloquent dan relasi. Query Builder dapat digunakan untuk dashboard dan laporan.
- Validasi input dilakukan di server melalui Form Request.
- Hak akses menggunakan middleware dan pemeriksaan kepemilikan data pada backend.
- Password wajib di-hash dengan `Hash::make`; password mentah tidak boleh disimpan.
- Query SQL tidak boleh menyisipkan input pengguna tanpa binding.
- Gambar produk dibatasi jpg, jpeg, png, atau webp, maksimal 2 MB. Bukti bayar dibatasi jpg, png, atau pdf, maksimal 2 MB.
- File publik disimpan melalui storage Laravel dan diakses dengan `storage:link`.
- Aplikasi menggunakan Bahasa Indonesia, format harga `Rp 1.250.000`, dan tampilan responsif mulai lebar 360 px.
- Tombol hapus atau batalkan harus meminta konfirmasi.

### 3.3 Nilai Aplikasi

| Objek | Nilai |
|---|---|
| Role | `pembeli`, `penjual`, `admin` |
| Status produk | `menunggu`, `disetujui`, `ditolak` |
| Kategori | `Wanita`, `Pria`, `Sports`, `Anak`, `Luxury`, `Beauty` |
| Ukuran | `XS`, `S`, `M`, `L`, `XL`, `XXL`, `All Size`, `38`, `39`, `40`, `41`, `42` |
| Status pesanan | `menunggu_pembayaran`, `menunggu_verifikasi`, `dibayar`, `diproses`, `dikirim`, `selesai`, `dibatalkan`, `kadaluarsa` |
| Status pembayaran | `belum_bayar`, `menunggu_verifikasi`, `valid`, `ditolak` |
| Metode pembayaran | `transfer_bca`, `transfer_mandiri`, `ewallet_dana`, `ewallet_ovo` |

Nilai tersebut adalah kontrak aplikasi. Migration `tb_produk` saat ini memberikan default legacy `active`; kolom pesanan dan pembayaran belum tersedia. Alur aplikasi harus mengisi status eksplisit dan tidak boleh mengandalkan nilai default yang tidak sesuai.

---

## 4. Core User Flows (Alur Pengguna Utama)

### 4.1 Flow Registrasi dan Login

1. Pengguna membuka halaman registrasi atau login.
2. Pengguna memasukkan nama, email, dan password.
3. Sistem memvalidasi data dan menyimpan password dalam bentuk hash.
4. Saat registrasi, pengguna memilih peran pembeli atau penjual; akun admin dibuat oleh pengelola sistem.
5. Sistem memeriksa role pada backend dan mengarahkan pengguna ke halaman yang sesuai.
6. Kredensial salah ditolak dengan pesan yang aman dan tidak membocorkan informasi sensitif.
7. Login dibatasi lima kegagalan dalam 15 menit menggunakan RateLimiter.

Kolom role belum ada pada migration `users`; autentikasi berbasis role membutuhkan perubahan kolom sebelum flow ini dapat berfungsi.

### 4.2 Flow Pembeli – Katalog sampai Checkout

1. Pembeli membuka beranda dan katalog.
2. Sistem hanya menampilkan produk yang status aplikasinya `disetujui`.
3. Pembeli mencari produk atau menerapkan filter kategori, harga, ukuran, dan pengurutan.
4. Pembeli membuka detail produk dan memilih jumlah.
5. Sistem menolak produk yang tidak disetujui, stok kosong, atau jumlah melebihi stok.
6. Pembeli menambahkan produk ke keranjang. Keranjang tidak boleh mencampur penjual.
7. Pembeli memeriksa keranjang, alamat pengiriman, dan total.
8. Saat checkout, sistem mengunci/memvalidasi ulang stok dan membuat pesanan beserta detail.
9. Sistem mengurangi stok hanya jika seluruh transaksi checkout berhasil.
10. Sistem menampilkan invoice dan status awal pesanan `menunggu_pembayaran`.

### 4.3 Flow Pembeli – Pembayaran dan Penyelesaian

1. Pembeli memilih metode pembayaran manual.
2. Pembeli mengunggah bukti bayar sebelum batas waktu pembayaran.
3. Sistem menyimpan path bukti dan mengubah status pembayaran serta pesanan menjadi menunggu verifikasi.
4. Admin memeriksa bukti.
5. Jika valid, admin mengubah status pembayaran menjadi `valid` dan pesanan menjadi `dibayar`.
6. Jika ditolak, admin memberi keputusan penolakan melalui pesan aplikasi; pembeli mengunggah bukti ulang sebelum batas waktu.
7. Penjual memproses pesanan dan mengubah status ke `diproses`, lalu `dikirim`.
8. Pembeli mengonfirmasi penerimaan dan status menjadi `selesai`.
9. Pembeli dapat membuat review untuk produk pada pesanan selesai.

Status penolakan dan pesan penolakan memerlukan kolom yang belum ada pada tabel pembayaran.

### 4.4 Flow Penjual – Produk dan Pesanan

1. Penjual melengkapi profil toko.
2. Penjual membuat produk dengan kategori, ukuran, warna, harga, stok, deskripsi, dan gambar.
3. Produk baru masuk status `menunggu`.
4. Admin menyetujui atau menolak produk.
5. Penjual melihat keputusan dan memperbaiki produk yang ditolak.
6. Penjual melihat pesanan yang berisi produk miliknya.
7. Penjual memproses pesanan yang sudah dibayar dan memperbarui status hingga `dikirim`.
8. Penjual melihat ringkasan penjualan berdasarkan detail pesanan.

Nomor resi dan kurir tidak disimpan dalam versi ini.

### 4.5 Flow Admin – Moderasi dan Laporan

1. Admin masuk ke dashboard.
2. Admin mencari dan meninjau produk berstatus `menunggu`.
3. Admin menyetujui produk atau menolaknya dengan alasan.
4. Admin memverifikasi bukti pembayaran.
5. Admin melihat ringkasan transaksi dan pendapatan berdasarkan periode.
6. Admin dapat mengunduh laporan CSV.

---

## 5. Data Model dan Database Schema

Database yang terbentuk dari migration repo berjumlah **17 tabel**: 12 tabel domain, 4 tabel Laravel (`users`, `password_resets`, `personal_access_tokens`, `failed_jobs`), dan tabel pencatatan `migrations`.

**Penting:** Skema berikut menggambarkan migration yang tersedia saat ini, bukan skema lengkap yang dibutuhkan oleh seluruh fitur PRD. Selain `users` dan `tb_produk`, tabel domain yang ada masih berupa kerangka `id`, `created_at`, dan `updated_at`. Tidak ada foreign key bisnis yang didefinisikan oleh migration saat ini. Gap yang diperlukan untuk mengimplementasikan fitur dijabarkan pada Bagian 5.15.

### 5.1 Tabel `users`

Tabel akun bawaan Laravel.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key, auto increment |
| `name` | VARCHAR(255) | Nama pengguna |
| `email` | VARCHAR(255) | Email, unique |
| `email_verified_at` | TIMESTAMP | Nullable |
| `password` | VARCHAR(255) | Password hash |
| `remember_token` | VARCHAR(100) | Nullable |
| `created_at`, `updated_at` | TIMESTAMP | Dibuat oleh `$table->timestamps()` |

Kolom `role`, status akun, dan foto profil belum tersedia.

### 5.2 Tabel `pembelis`

Migration saat ini hanya membuat `id` (BIGINT UNSIGNED, primary key, auto increment), `created_at`, dan `updated_at`. Kolom profil pembeli serta foreign key ke `users` belum tersedia.

### 5.3 Tabel `penjuals`

Migration saat ini hanya membuat `id` (BIGINT UNSIGNED, primary key, auto increment), `created_at`, dan `updated_at`. Kolom `id_user`, nama toko, deskripsi, dan rating belum tersedia.

### 5.4 Tabel `admins`

Migration saat ini hanya membuat `id` (BIGINT UNSIGNED, primary key, auto increment), `created_at`, dan `updated_at`. Kolom relasi akun admin belum tersedia.

### 5.5 Tabel `tb_produk`

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id_produk` | BIGINT UNSIGNED | Primary key, auto increment |
| `id_penjual` | BIGINT UNSIGNED | Nilai penjual; belum memiliki foreign key pada migration |
| `nama_produk` | VARCHAR(255) | Wajib |
| `kategori` | VARCHAR(255) | Wajib; nilai divalidasi aplikasi |
| `ukuran` | VARCHAR(255) | Wajib |
| `warna` | VARCHAR(255) | Wajib |
| `harga` | DECIMAL(10,2) | Wajib |
| `stok` | INT | Wajib |
| `deskripsi` | TEXT | Wajib |
| `gambar` | VARCHAR(255) | Nullable |
| `status` | VARCHAR(255) | Default migration `active` (legacy) |
| `created_at`, `updated_at` | TIMESTAMP | Dibuat oleh `$table->timestamps()` |

Kolom `status` berupa string, bukan ENUM. Kebutuhan aplikasi memakai `menunggu`, `disetujui`, dan `ditolak`; aplikasi wajib mengisi status secara eksplisit. Alasan penolakan dan waktu moderasi belum disimpan.

### 5.6 Tabel `keranjangs`

Migration saat ini hanya membuat `id`, `created_at`, dan `updated_at`. Relasi ke pembeli dan tanggal pembuatan keranjang belum tersedia.

### 5.7 Tabel `item_keranjangs`

Migration saat ini hanya membuat `id`, `created_at`, dan `updated_at`. Relasi keranjang-produk, jumlah, dan subtotal belum tersedia.

### 5.8 Tabel `pesanans`

Migration saat ini hanya membuat `id`, `created_at`, dan `updated_at`. Pembeli, tanggal, status, total harga, dan alamat pengiriman belum tersedia.

### 5.9 Tabel `detail_pesanans`

Migration saat ini hanya membuat `id`, `created_at`, dan `updated_at`. Relasi pesanan-produk, jumlah, dan harga satuan belum tersedia.

### 5.10 Tabel `pembayarans`

Migration saat ini hanya membuat `id`, `created_at`, dan `updated_at`. Metode, status, bukti pembayaran, dan relasi ke pesanan belum tersedia.

### 5.11 Tabel `reviews`

Migration saat ini hanya membuat `id`, `created_at`, dan `updated_at`. Pembeli, produk, rating, komentar, dan relasi review ke pesanan belum tersedia.

### 5.12 Tabel `notifikasis`

Migration saat ini hanya membuat `id`, `created_at`, dan `updated_at`. Pemilik, jenis, isi, dan status baca notifikasi belum tersedia.

### 5.13 Tabel `laporans`

Migration saat ini hanya membuat `id`, `created_at`, dan `updated_at`. Data pembuat laporan, periode, dan ringkasan laporan belum tersedia.

### 5.14 Tabel Bawaan Laravel

- `password_resets`: tabel reset password bawaan migration Laravel.
- `personal_access_tokens`: tabel token Sanctum.
- `failed_jobs`: tabel antrean job gagal.
- `migrations`: tabel pencatatan migration, dibuat oleh Laravel.

### 5.15 Relasi Target dan Gap Skema

Relasi berikut adalah kebutuhan target aplikasi. Relasi tersebut **belum** dibuat oleh migration domain saat ini:

1. `users.id` 1:1 ke profil `pembelis`, `penjuals`, atau `admins`.
2. `penjuals.id` 1:N ke `tb_produk.id_penjual`.
3. `pembelis.id` 1:1 ke `keranjangs.id_pembeli`, 1:N ke `pesanans.id_pembeli` dan `reviews.id_pembeli`.
4. `keranjangs.id` 1:N ke `item_keranjangs.id_keranjang`.
5. `tb_produk.id_produk` 1:N ke `item_keranjangs.id_produk`, `detail_pesanans.id_produk`, dan `reviews.id_produk`.
6. `pesanans.id` 1:N ke `detail_pesanans.id_pesanan`, 1:1 ke `pembayarans.id_pesanan`.
7. Review perlu dikaitkan dengan transaksi selesai agar sistem dapat memvalidasi kelayakan review.

Untuk mendukung fitur tanpa menambah tabel, migration perlu melengkapi kolom pada tabel yang sudah ada. Kebutuhan minimum:

- `users`: kolom role aplikasi.
- `pembelis`: `id_user`, alamat pengiriman, dan data profil yang disepakati.
- `penjuals`: `id_user`, nama toko, dan deskripsi toko.
- `admins`: `id_user` atau pemetaan admin ke akun yang disepakati.
- `tb_produk`: foreign key `id_penjual`; alasan penolakan bila moderasi dengan alasan tetap diwajibkan.
- `keranjangs`: `id_pembeli` dan waktu pembuatan.
- `item_keranjangs`: `id_keranjang`, `id_produk`, jumlah, subtotal, serta unique untuk produk per keranjang.
- `pesanans`: `id_pembeli`, tanggal, status, total, dan snapshot alamat.
- `detail_pesanans`: `id_pesanan`, `id_produk`, jumlah, dan harga satuan.
- `pembayarans`: `id_pesanan`, metode, status, waktu bayar, dan path bukti.
- `reviews`: `id_pembeli`, `id_produk`, relasi pesanan yang selesai, rating, komentar, dan waktu review.
- `notifikasis`: `id_user`, jenis, isi, status baca, dan waktu kirim.
- `laporans`: identitas admin pembuat, periode, dan agregat laporan bila laporan akan disimpan.

Harga produk saat ini DECIMAL(10,2); nilai uang transaksi yang ditambahkan sebaiknya menggunakan DECIMAL(12,2). Data transaksi minimal menyimpan snapshot alamat dan harga satuan. Snapshot nama dan ukuran produk tidak termasuk versi ini.

### 5.16 Data Seeder

`DatabaseSeeder` saat ini belum membuat data demo. Sebelum penerimaan aplikasi, seeder perlu menyediakan:

- Akun demo pembeli, penjual, dan admin dengan password yang di-hash.
- Minimal 20 produk yang mencakup enam kategori dan status produk yang diperlukan untuk menguji katalog serta moderasi.
- Data keranjang, pesanan, detail pesanan, dan pembayaran untuk skenario uji utama.
- Review untuk pesanan selesai serta notifikasi contoh.
- Data yang konsisten dengan seluruh foreign key setelah migration dilengkapi.

---

## 6. Acceptance Criteria (Kriteria Selesai)

- [ ] Aplikasi dapat dijalankan dengan versi PHP dan Laravel yang ditetapkan repo.
- [ ] `php artisan migrate:fresh --seed` berhasil setelah migration dan seeder untuk fitur selesai disiapkan.
- [ ] Registrasi menyimpan password sebagai hash dan menetapkan role yang valid.
- [ ] Login berhasil mengarahkan pengguna ke halaman sesuai role.
- [ ] Pengguna tanpa hak akses tidak dapat menjalankan aksi dengan mengakses URL langsung.
- [ ] Katalog hanya menampilkan produk berstatus `disetujui`.
- [ ] Pencarian, filter kategori/harga/ukuran, dan pengurutan memberikan hasil sesuai parameter.
- [ ] Penjual hanya dapat mengubah produk yang dimilikinya.
- [ ] Perubahan produk baru atau yang diajukan ulang masuk antrean moderasi.
- [ ] Admin dapat menyetujui atau menolak produk; alasan penolakan tersimpan jika kolomnya disediakan.
- [ ] Pembeli dapat mengelola keranjang tanpa mencampur produk dari penjual berbeda.
- [ ] Sistem memvalidasi ulang stok saat checkout dan tidak menghasilkan stok negatif.
- [ ] Checkout membuat pesanan dan detail secara atomik; kegagalan tidak meninggalkan transaksi parsial.
- [ ] Harga satuan dan alamat pesanan tidak berubah ketika data produk/profil berubah setelah checkout.
- [ ] Pembeli hanya dapat melihat pesanan miliknya; penjual hanya melihat pesanan produk tokonya.
- [ ] Pembayaran manual menyimpan metode, status, dan path bukti.
- [ ] Admin dapat memvalidasi atau menolak pembayaran dan sistem memperbarui status pesanan sesuai alur.
- [ ] Pesanan yang dibatalkan atau kadaluarsa mengembalikan stok tepat satu kali.
- [ ] Pembeli dapat mengonfirmasi penerimaan pesanan dan memberi review sesuai aturan pembelian.
- [ ] Notifikasi dapat ditampilkan kepada pemiliknya sendiri.
- [ ] Laporan admin dan penjual hanya memuat data yang menjadi hak akses masing-masing.
- [ ] File upload tervalidasi berdasarkan tipe dan ukuran.
- [ ] Sistem tidak mengklaim mengirim pembayaran atau mengintegrasikan kurir secara nyata.

**Catatan kesiapan:** Sebagian besar acceptance criteria membutuhkan kolom dan relasi yang saat ini belum tersedia. Kriteria tersebut menjadi target setelah perubahan migration pada tabel yang sudah ada; bukan klaim bahwa fitur sudah berjalan.

---

## 7. Aturan Keranjang, Stok, dan Pesanan

### 7.1 Keranjang

- Satu keranjang dimiliki satu pembeli.
- Satu produk hanya muncul satu kali pada keranjang; perubahan jumlah memperbarui item yang sama.
- Semua item dalam satu keranjang harus berasal dari penjual yang sama.
- Harga pada tampilan keranjang mengikuti harga produk terkini hingga checkout.
- Produk yang sudah tidak disetujui atau stoknya tidak mencukupi tidak dapat di-checkout.

### 7.2 Checkout dan Penghitungan Total

Untuk setiap baris detail:

`subtotal_item = jumlah × harga_satuan`

Total pesanan:

`total_harga = jumlah seluruh subtotal_item`

Ongkir tidak dihitung pada versi ini karena kurir dan ongkir berada di luar lingkup. Nilai total harus dihitung ulang di server, bukan dipercaya dari browser.

Proses checkout dilakukan dalam `DB::transaction`:

1. Validasi pembeli, produk, status persetujuan, jumlah, dan stok.
2. Simpan pesanan dan detail dengan alamat serta harga satuan saat checkout.
3. Kurangi stok.
4. Hapus item keranjang setelah pesanan berhasil.
5. Jika salah satu langkah gagal, batalkan seluruh perubahan.

### 7.3 Status Pesanan

| Dari | Ke | Pemicu |
|---|---|---|
| Baru | `menunggu_pembayaran` | Pembeli checkout |
| `menunggu_pembayaran` | `menunggu_verifikasi` | Pembeli mengirim bukti pembayaran |
| `menunggu_pembayaran` | `dibatalkan` | Pembeli membatalkan |
| `menunggu_pembayaran` | `kadaluarsa` | Proses terjadwal setelah 24 jam |
| `menunggu_verifikasi` | `dibayar` | Admin memvalidasi pembayaran |
| `menunggu_verifikasi` | `menunggu_pembayaran` | Admin menolak bukti; pembeli dapat mengunggah ulang |
| `dibayar` | `diproses` | Penjual mulai memproses |
| `diproses` | `dikirim` | Penjual memperbarui status |
| `dikirim` | `selesai` | Pembeli mengonfirmasi penerimaan |

Transisi lain ditolak. Pembatalan atau kadaluarsa hanya mengembalikan stok sekali, walaupun proses terjadwal dijalankan berulang.

### 7.4 Retensi dan Penghapusan

- Pesanan dan pembayaran tidak dihapus untuk memperbaiki status.
- Produk yang sudah dirujuk transaksi tidak boleh dihapus permanen; penjual dapat menyembunyikan/nonaktifkan produk hanya jika status tersebut disepakati dan disimpan pada kolom yang tersedia.
- Penghapusan akun tidak termasuk lingkup sampai dampaknya pada histori transaksi ditetapkan.

---

## 8. Pembayaran dan Notifikasi

### 8.1 Pembayaran Manual

Metode pembayaran aplikasi:

- `transfer_bca`
- `transfer_mandiri`
- `ewallet_dana`
- `ewallet_ovo`

Alur pembayaran:

1. Pembeli memilih metode dan mengunggah bukti.
2. Sistem menyimpan file di storage dan mencatat path pada pembayaran.
3. Status pembayaran berubah ke `menunggu_verifikasi`.
4. Admin memeriksa bukti.
5. Bukti valid mengubah status menjadi `valid`; bukti tidak valid mengubah status menjadi `ditolak`.
6. Status pesanan mengikuti hasil verifikasi.

Sistem tidak mengakses rekening bank, tidak memverifikasi transfer otomatis, dan tidak mengirim dana. Kolom pembayaran belum tersedia pada migration saat ini sehingga harus ditambahkan pada tabel `pembayarans` yang sudah ada.

### 8.2 Keamanan Upload

- Gambar produk: jpg, jpeg, png, webp, maksimal 2 MB.
- Bukti pembayaran: jpg, png, pdf, maksimal 2 MB.
- Validasi MIME/type dan ukuran dilakukan di server.
- Nama file tidak boleh dipercaya sebagai path; file disimpan melalui mekanisme storage Laravel.
- Pengguna hanya dapat melihat file bukti yang terkait pesanan miliknya; admin dapat melihat bukti untuk verifikasi.

### 8.3 Notifikasi

Notifikasi aplikasi dapat dibuat untuk:

- Keputusan moderasi produk.
- Bukti pembayaran diterima atau ditolak.
- Pesanan berpindah status.
- Pesanan dibatalkan atau kadaluarsa.

Pengguna hanya dapat membaca notifikasi miliknya. Migration tabel `notifikasis` belum mempunyai kolom bisnis atau foreign key pengguna.

---

## 9. Skenario Pengujian (Acceptance Test)

### 9.1 Pengujian Login dan Hak Akses

| No. | Skenario Pengujian | Hasil yang Diharapkan |
|---:|---|---|
| 1 | Pembeli login dengan kredensial valid | Sistem login dan menampilkan halaman pembeli |
| 2 | Login dengan password salah | Login ditolak dengan pesan aman |
| 3 | Pengguna mencoba membuka halaman admin | Akses ditolak |
| 4 | Penjual mencoba mengubah produk penjual lain | Akses ditolak |
| 5 | Pembeli mencoba membuka pesanan pembeli lain | Akses ditolak |
| 6 | Login gagal berulang | RateLimiter membatasi percobaan sesuai konfigurasi |

### 9.2 Pengujian Katalog dan Moderasi Produk

| No. | Skenario Pengujian | Hasil yang Diharapkan |
|---:|---|---|
| 1 | Produk berstatus `disetujui` ditampilkan | Produk terlihat di katalog |
| 2 | Produk berstatus `menunggu` atau `ditolak` dibuka dari katalog | Produk tidak tampil |
| 3 | Pembeli mencari nama produk | Hasil sesuai kata kunci |
| 4 | Pembeli memfilter kategori dan ukuran | Hasil memenuhi filter |
| 5 | Penjual mengirim produk baru | Produk masuk antrean moderasi |
| 6 | Admin menolak produk | Status berubah dan alasan ditampilkan jika kolom tersedia |

### 9.3 Pengujian Keranjang dan Checkout

| No. | Skenario Pengujian | Hasil yang Diharapkan |
|---:|---|---|
| 1 | Pembeli menambahkan produk tersedia | Item tampil pada keranjang |
| 2 | Pembeli mengubah jumlah ke nilai valid | Jumlah dan subtotal dihitung ulang |
| 3 | Pembeli menambahkan produk dari penjual berbeda | Sistem menolak atau meminta keranjang dikosongkan dahulu |
| 4 | Jumlah checkout melebihi stok | Checkout ditolak dan stok tidak berubah |
| 5 | Checkout berhasil | Pesanan/detail dibuat dan stok berkurang |
| 6 | Kesalahan terjadi saat checkout | Tidak ada pesanan parsial dan stok tetap |
| 7 | Pembeli mengubah alamat profil setelah checkout | Alamat snapshot pesanan lama tidak berubah |

### 9.4 Pengujian Pembayaran dan Status Pesanan

| No. | Skenario Pengujian | Hasil yang Diharapkan |
|---:|---|---|
| 1 | Bukti bayar dengan tipe dan ukuran valid diunggah | File disimpan dan pembayaran menunggu verifikasi |
| 2 | File dengan tipe tidak diizinkan diunggah | Sistem menolak file |
| 3 | Admin memvalidasi bukti | Status pembayaran `valid`, pesanan menjadi `dibayar` |
| 4 | Admin menolak bukti | Status menjadi `ditolak` dan pembeli mendapat notifikasi |
| 5 | Pembeli membatalkan pesanan belum dibayar | Pesanan dibatalkan dan stok kembali sekali |
| 6 | Pesanan melewati 24 jam tanpa pembayaran | Pesanan kadaluarsa dan stok kembali sekali |
| 7 | Penjual mencoba memproses pesanan sebelum dibayar | Transisi ditolak |
| 8 | Pembeli mengonfirmasi pesanan terkirim | Pesanan menjadi `selesai` |

### 9.5 Pengujian Review, Notifikasi, dan Laporan

| No. | Skenario Pengujian | Hasil yang Diharapkan |
|---:|---|---|
| 1 | Pembeli memberi review setelah pesanan selesai | Review tersimpan |
| 2 | Pembeli mencoba memberi review kedua untuk produk yang sama | Sistem menolak review duplikat |
| 3 | Pembeli mencoba membaca notifikasi pengguna lain | Akses ditolak |
| 4 | Penjual melihat laporan toko | Data hanya berasal dari produk tokonya |
| 5 | Admin mengunduh laporan CSV | File berisi data sesuai filter periode |

---

## 10. Hal yang Perlu Dikonfirmasi Sebelum Implementasi

1. **Role pengguna:** tentukan apakah role disimpan pada kolom `users.role` atau cara lain pada tabel yang ada.
2. **Migration domain:** lengkapi kolom dan relasi pada tabel-tabel stub sebelum implementasi checkout, pembayaran, review, notifikasi, dan laporan.
3. **Moderasi produk:** pastikan perlu tidaknya menyimpan alasan penolakan; jika ya, tambahkan kolom pada `tb_produk`.
4. **Snapshot transaksi:** versi ini menyimpan alamat dan harga satuan. Tentukan apakah nama dan ukuran produk juga perlu disimpan untuk histori.
5. **Pembatalan dan batas pembayaran:** sepakati apakah pembeli dapat membatalkan setelah mengunggah bukti dan bagaimana proses 24 jam dijalankan.
6. **Pengiriman:** versi ini hanya mencatat status `dikirim`; pemilihan kurir dan resi tetap di luar lingkup.
7. **Review:** tentukan apakah review harus terhubung ke detail pesanan; kebutuhan versi ini mensyaratkan pesanan selesai.
8. **Laporan:** tentukan filter periode dan kolom CSV yang diwajibkan.
9. **Seeder:** `DatabaseSeeder` saat ini belum mengisi data demo; sepakati dataset yang dibutuhkan untuk demo dan pengujian.

Semua kebutuhan di atas merupakan keputusan atau gap yang belum terselesaikan pada migration saat ini. Tidak ada fitur yang bergantung padanya yang boleh dianggap sudah tersedia sebelum keputusan dan implementasinya selesai.

**Akhir Dokumen PRD**