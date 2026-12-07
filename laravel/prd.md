# Product Requirements Document (PRD): Toko Fashion Online (Tubes Kelompok 5)

> **Petunjuk untuk Agen AI (baca dulu)**
> Kamu adalah ahli software development (Laravel full-stack) yang mampu merancang database, membangun backend dan frontend, menulis pengujian, dan merapikan struktur repo.
> 1. Baca seluruh dokumen ini sebelum menulis kode.
> 2. Jika pengguna belum menyebut nomor fitur, tanyakan satu hal saja: "Kamu mengerjakan Fitur nomor berapa?"
> 3. Kerjakan **hanya fitur tersebut** (backend + frontend). Jangan mengubah tabel atau kolom milik fitur lain.
> 4. **Dilarang membuat tabel baru.** Database sudah final: 16 tabel (bagian 5). Kolom tambahan hanya lewat migration tabel yang sudah ada milik fitur yang bersangkutan.
> 5. Patuhi bagian 3 (constraint) dan bagian 6 (skema tabel). Jika butuh dependensi yang belum ada, buat stub/seeder sementara dengan komentar `// TODO: ganti dengan fitur <nama>`.
> 6. Setelah selesai, beri ringkasan: file yang dibuat, route, cara menjalankan, dan cara menguji.
>
> Prompt siap pakai: *"Baca `prd.md`. Saya mengerjakan **Fitur N**. Kerjakan backend dan frontend sesuai PRD, mulai dari migration (jika ada perubahan kolom), model, seeder, controller, route, lalu view."*

---

## 1. Gambaran Umum dan Tujuan

### 1.1 Gambaran umum
Toko Fashion Online adalah aplikasi web marketplace pakaian dengan tiga peran pengguna:

| Role | Peran |
|---|---|
| **Pembeli** | Mencari produk, memasukkan ke keranjang, checkout, membayar, melacak pesanan, memberi review |
| **Penjual** | Mengelola produk dan stok, memproses dan mengirim pesanan, membalas review, melihat laporan tokonya |
| **Admin** | Mengelola user, memoderasi produk dan review, memverifikasi pembayaran, melihat dashboard dan laporan |

### 1.2 Tujuan
1. Alur lengkap dari registrasi sampai review berjalan tanpa error.
2. Pekerjaan dibagi per jobdesk (backend + frontend): seluruh anggota masing-masing 5 jobdesk.
3. Seluruh data tersimpan di **16 tabel** yang sudah ada di repo, tanpa tabel tambahan.
4. Aplikasi dapat dijalankan oleh anggota mana pun dengan `php artisan migrate:fresh --seed`.
5. Menjadi bahan tugas besar IPL: kode, dokumen pengujian, presentasi, dan aktivitas GitHub.

### 1.3 Indikator keberhasilan
- Semua fitur pada bagian 2.1 lolos kriteria selesai di bagian 7.
- Minimal 10 test case terdokumentasi per anggota.
- Alur utama berjalan tanpa error: daftar, login, beli, bayar, kirim, selesai, review.

---

## 2. Lingkup Fitur (Scope)

### 2.1 In scope

| No | Fitur | Penanggung jawab | Jumlah jobdesk |
|---|---|---|---|
| F1 | Akun, Login, Hak Akses | Hafidz Hasyim | 5 |
| F2 | Layout Bersama, Dashboard Admin, Kelola User | Nasya Alya Mustika | 5 |
| F3 | Produk, Katalog, Moderasi Produk | Anake Dwi Iriawan | 5 |
| F4 | Keranjang, Checkout, Riwayat Pesanan | Akmil Nurul Ikhwan | 5 |
| F5 | Pembayaran, Status Pesanan, Notifikasi | Rs Aji Laksamana Jang Jang Sejati | 5 |
| F6 | Review dan Laporan | Fadzril Faturrohman | 5 |

**F1 Akun, Login, Hak Akses (Hafidz)**
1. Registrasi Pembeli dan Penjual
2. Login dan logout, pesan "kredensial salah", pembatasan percobaan login, blokir akun `nonaktif`
3. Middleware hak akses per role dan halaman error 403, 404, 500
4. Kelola profil (data diri, alamat pengiriman, foto)
5. Ganti password serta lupa dan reset password

**F2 Layout Bersama, Dashboard Admin, Kelola User (Nasya)**
1. Layout bersama: navbar, menu per role, pencarian, ikon akun dan keranjang, ikon notifikasi, footer
2. Komponen Blade bersama: alert, modal konfirmasi, pagination, kartu produk
3. Halaman utama: banner statis, kategori, produk terbaru, produk terlaris
4. Dashboard Admin: statistik dan grafik
5. Kelola user oleh Admin (cari, filter role dan status, ubah, aktifkan atau nonaktifkan, hapus) dan kelola data Admin di tabel `admins`

**F3 Produk, Katalog, Moderasi Produk (Anake)**
1. CRUD produk milik Penjual (kategori, ukuran, harga, stok, gambar); produk baru atau diedit berstatus `menunggu`
2. Katalog dengan pencarian, filter (kategori, harga, ukuran), sorting, pagination
3. Halaman detail produk (dengan slot review dari F6)
4. Moderasi produk oleh Admin (setujui atau tolak dengan alasan wajib) dan revisi produk ditolak
5. Dashboard Penjual (jumlah produk, stok menipis, pesanan masuk, pendapatan)

**F4 Keranjang, Checkout, Riwayat Pesanan (Akmil)**
1. Keranjang: tambah, ubah qty, hapus item per ukuran; hitung subtotal; tolak produk dari penjual berbeda
2. Cek stok; stok kurang berarti item ditandai dan checkout terkunci
3. Checkout: isi atau pilih alamat penerima, pilih kurir, hitung ongkir, simpan pesanan dan detail dalam DB transaction, kurangi stok, kosongkan keranjang
4. Riwayat pesanan Pembeli (filter status) dan detail pesanan
5. Pembatalan pesanan sebelum dibayar (stok dikembalikan) dan halaman invoice pesanan

**F5 Pembayaran, Status Pesanan, Notifikasi (Aji)**
1. Pilih metode pembayaran, instruksi, batas waktu bayar 24 jam, upload bukti bayar
2. Verifikasi pembayaran oleh Admin (valid atau tolak dengan alasan)
3. Alur status pesanan: Penjual memproses dan input resi, mengirim; Pembeli konfirmasi diterima; timeline status
4. Admin kelola transaksi (daftar, filter status dan tanggal, detail); Penjual melihat daftar pesanan masuk
5. Notifikasi otomatis (daftar, tandai dibaca, badge) dan pembatalan otomatis pesanan kedaluwarsa

**F6 Review dan Laporan (Fadzril)**
1. Review Pembeli (beri, ubah, hapus) hanya untuk pesanan `selesai`, tampil di detail produk beserta rata-rata rating
2. Balasan Penjual pada review
3. Moderasi review oleh Admin (sembunyikan, tampilkan, hapus)
4. Laporan dengan filter tanggal: total transaksi, total pendapatan, produk terlaris, per penjual; laporan khusus Penjual; riwayat laporan disimpan di `laporans`
5. Ekspor laporan ke PDF dan CSV

### 2.2 Out of scope (tidak dikerjakan)
- **Tabel tambahan di luar 16 tabel repo** (alamat berganda, wishlist, kupon, kategori master, stok per ukuran, banyak gambar produk, riwayat status, log aktivitas, dan sejenisnya)
- Payment gateway sungguhan; pembayaran hanya transfer manual dengan bukti
- Integrasi API ongkir sungguhan; ongkir memakai tarif tetap per kurir di file konfigurasi
- Chat Pembeli dan Penjual
- Satu pesanan berisi produk dari banyak penjual (satu pesanan hanya untuk satu penjual)
- Banner dinamis, aplikasi mobile native, multi-bahasa
- Pengembalian barang, refund, retur
- Login sosial dan verifikasi email wajib
- Deployment ke server produksi

---

## 3. Tech Stack dan Constraint

### 3.1 Tech stack

| Lapisan | Teknologi |
|---|---|
| Bahasa | PHP sesuai kebutuhan versi Laravel di `composer.json` repo |
| Framework backend | Laravel, ikuti versi yang sudah dipakai di repo `Tubes-IPL/laravel` (migration bawaan `password_resets` dan `personal_access_tokens` menunjukkan Laravel 8 sampai 10). Jangan upgrade versi |
| Database | MySQL 8 (atau MariaDB 10.6+) |
| Frontend | Blade + Tailwind CSS (atau Bootstrap 5, disepakati kelompok di awal dan tidak diganti) |
| JavaScript | Vanilla JS atau Alpine.js; Chart.js untuk grafik |
| PDF | `barryvdh/laravel-dompdf` |
| Autentikasi | Session auth bawaan Laravel (Breeze boleh dipakai sebagai dasar) |
| Pengujian | Test case manual (wajib), PHPUnit feature test (bonus) |
| Version control | Git + GitHub, satu branch per anggota |

### 3.2 Aturan backend
- Validasi input **wajib** lewat Form Request (bukan di dalam controller).
- Akses data lewat Eloquent dan relasi; query agregat laporan dan dashboard boleh memakai Query Builder.
- Operasi yang mengubah lebih dari satu tabel **wajib** dibungkus `DB::transaction`.
- Hak akses lewat middleware role dan Policy kepemilikan data (Penjual hanya mengubah produk dan pesanan miliknya, Pembeli hanya melihat pesanannya sendiri).
- Controller tipis; logika bisnis kompleks (checkout, alur status) di Service class.
- Pembatasan percobaan login memakai `RateLimiter` Laravel (5 kali gagal, tunggu 15 menit), **tanpa kolom tambahan**.
- Tarif ongkir disimpan di `config/ongkir.php`, bukan di database.
- File upload disimpan di `storage/app/public` dan diakses lewat `storage:link`.

### 3.3 Aturan frontend
- Semua halaman memakai layout bersama dari F2 (`layouts/app.blade.php`); tidak boleh membuat layout sendiri.
- Gunakan komponen Blade bersama (alert, modal konfirmasi, pagination, kartu produk) dari F2.
- Responsif minimal untuk lebar 360 px sampai desktop.
- Teks antarmuka berbahasa Indonesia; format harga `Rp 1.250.000`; format tanggal `04 Des 2026`.
- Tombol aksi destruktif (hapus, batalkan) **wajib** memakai modal konfirmasi.

### 3.4 Aturan database
- **Total tabel tetap 16.** Dilarang menambah tabel baru.
- Nama tabel jamak snake_case; foreign key bernama `<model>_id` (`pembeli_id`, `penjual_id`, `produk_id`, `pesanan_id`).
- Semua perubahan skema lewat migration; dilarang mengubah database langsung lewat phpMyAdmin.
- Pemilik tabel boleh menyesuaikan migration miliknya agar sesuai bagian 6 (kelompok memakai `migrate:fresh`) dan wajib memberi tahu grup; anggota lain yang butuh kolom meminta ke pemilik tabel.
- Tabel bawaan Laravel (`failed_jobs`, `personal_access_tokens`) dibiarkan dan tidak dipakai.
- Setiap fitur wajib punya seeder demo; `php artisan migrate:fresh --seed` harus berjalan tanpa error.
- Uang memakai `decimal(12,2)`; status memakai nilai persis seperti bagian 3.5.
- Data transaksi yang tidak boleh berubah (nama produk, harga, ukuran, alamat) disimpan sebagai snapshot di `detail_pesanans` dan `pesanans`.

### 3.5 Nilai baku (wajib sama di seluruh kode)

| Objek | Nilai |
|---|---|
| Role | `pembeli`, `penjual`, `admin` |
| Status user | `aktif`, `nonaktif` |
| Status produk | `menunggu`, `disetujui`, `ditolak` |
| Kategori produk | `kaos`, `kemeja`, `celana`, `jaket`, `aksesoris` |
| Ukuran | `S`, `M`, `L`, `XL`, `XXL`, `ALL` |
| Status pesanan | `menunggu_pembayaran`, `menunggu_verifikasi`, `dibayar`, `diproses`, `dikirim`, `selesai`, `dibatalkan`, `kadaluarsa` |
| Status pembayaran | `belum_bayar`, `menunggu_verifikasi`, `valid`, `ditolak` |
| Status review | `tampil`, `disembunyikan` |
| Metode bayar | `transfer_bca`, `transfer_mandiri`, `ewallet_dana`, `ewallet_ovo` |
| Kurir | `jne`, `jnt`, `sicepat` |

### 3.6 Larangan (aturan ketat)
- **Dilarang menambah tabel baru** di luar 16 tabel pada bagian 5.
- **Dilarang** menyimpan password tanpa hash; gunakan `Hash::make`.
- **Dilarang** menulis query SQL mentah dengan input pengguna tanpa binding.
- **Dilarang** menaruh logika hak akses hanya di frontend (menyembunyikan tombol tidak cukup).
- **Dilarang** mengubah tabel atau kolom milik fitur lain tanpa kesepakatan kelompok.
- **Dilarang** hard-code kredensial atau path lokal; gunakan `.env` dan sertakan `.env.example`.
- **Dilarang** commit langsung ke `main`; kerja di branch `feature/<nama-fitur>` dan buat pull request.
- **Dilarang** mengunggah file tanpa validasi tipe dan ukuran (gambar: jpg, jpeg, png, webp, maks 2 MB; bukti bayar: jpg, png, pdf, maks 2 MB).
- **Dilarang** menghapus data transaksi (`pesanans`, `pembayarans`); gunakan perubahan status.
- **Dilarang** menambah library besar di luar tabel 3.1 tanpa persetujuan kelompok.
- **Dilarang** menampilkan stack trace ke pengguna; gunakan halaman error dari F1.

---

## 4. Core User Flow

### 4.1 Alur Pembeli
1. Pembeli registrasi dan login (F1), lalu membuka halaman utama (F2).
2. Pembeli mencari produk di katalog dengan filter kategori, harga, ukuran (F3).
3. Pembeli membuka detail produk, memilih ukuran, klik **Tambah ke Keranjang** (F3, F4). Produk dari penjual berbeda dengan isi keranjang ditolak dengan pesan jelas.
4. Pembeli membuka keranjang dan mengubah qty (F4). Jika stok kurang, item ditandai dan tombol Checkout terkunci.
5. Pembeli checkout: mengisi alamat penerima, memilih kurir, melihat ringkasan biaya, klik **Buat Pesanan** (F4). Status `menunggu_pembayaran`, stok berkurang.
6. Pembeli memilih metode bayar dan mengunggah bukti sebelum batas 24 jam (F5). Status `menunggu_verifikasi`.
7. Setelah pembayaran valid dan barang dikirim, Pembeli menerima notifikasi dan melacak status di timeline (F5).
8. Pembeli menekan **Pesanan Diterima**; status `selesai` (F5).
9. Pembeli memberi review dan rating (F6).

### 4.2 Alur Penjual
1. Penjual registrasi dan login, lengkapi profil toko (F1).
2. Penjual menambah produk (kategori, ukuran, harga, stok, gambar); status `menunggu` (F3).
3. Admin menyetujui atau menolak; Penjual menerima notifikasi. Jika ditolak, Penjual merevisi dan mengajukan ulang (F3, F5).
4. Saat pesanan `dibayar`, Penjual memproses (`diproses`), mengisi no. resi, dan menandai `dikirim` (F5).
5. Penjual membalas review (F6) dan melihat laporan tokonya (F6).

### 4.3 Alur Admin
1. Admin login dan melihat dashboard statistik (F2).
2. Admin mengelola user (F2) dan memoderasi produk (F3).
3. Admin memverifikasi bukti bayar dan mengelola transaksi (F5).
4. Admin memoderasi review, melihat laporan, dan mengekspor PDF (F6).

### 4.4 Alur status pesanan

| Dari | Ke | Dipicu oleh |
|---|---|---|
| (baru) | `menunggu_pembayaran` | Pembeli checkout |
| `menunggu_pembayaran` | `menunggu_verifikasi` | Pembeli upload bukti bayar |
| `menunggu_pembayaran` | `dibatalkan` | Pembeli membatalkan |
| `menunggu_pembayaran` | `kadaluarsa` | Scheduler (lewat 24 jam) |
| `menunggu_verifikasi` | `dibayar` | Admin menandai pembayaran `valid` |
| `menunggu_verifikasi` | `menunggu_pembayaran` | Admin menolak bukti (Pembeli upload ulang) |
| `dibayar` | `diproses` | Penjual memproses |
| `diproses` | `dikirim` | Penjual input no. resi |
| `dikirim` | `selesai` | Pembeli konfirmasi diterima |

Transisi di luar tabel ini **harus ditolak**. Saat `dibatalkan` atau `kadaluarsa`, stok dikembalikan. Timeline status dibangun dari kolom waktu di `pesanans` (`created_at`, `dibayar_at`, `dikirim_at`, `selesai_at`).

---

## 5. Data Model dan Database Skema

### 5.1 Daftar 16 tabel dan pemilik

| No | Tabel | Pemilik | Status di repo |
|---|---|---|---|
| 1 | `users` | F2 Nasya (dipakai F1 untuk registrasi dan login) | Sudah ada |
| 2 | `pembelis` | F1 Hafidz | Sudah ada |
| 3 | `penjuals` | F1 Hafidz | Sudah ada |
| 4 | `admins` | F2 Nasya | Sudah ada |
| 5 | `password_resets` | F1 Hafidz | Bawaan Laravel |
| 6 | `produks` | F3 Anake | Sudah ada |
| 7 | `keranjangs` | F4 Akmil | Sudah ada |
| 8 | `item_keranjangs` | F4 Akmil | Sudah ada |
| 9 | `pesanans` | F4 Akmil (kolom status dipakai F5) | Sudah ada |
| 10 | `detail_pesanans` | F4 Akmil | Sudah ada |
| 11 | `pembayarans` | F5 Aji | Sudah ada |
| 12 | `notifikasis` | F5 Aji | Sudah ada |
| 13 | `reviews` | F6 Fadzril | Sudah ada |
| 14 | `laporans` | F6 Fadzril | Sudah ada |
| 15 | `failed_jobs` | Bawaan Laravel | Tidak dipakai |
| 16 | `personal_access_tokens` | Bawaan Laravel | Tidak dipakai |

F2 (Nasya) memegang tabel `users` dan `admins`. Dashboard juga membaca `produks`, `pesanans`, dan `pembayarans` lewat query.

F1 (Hafidz) memegang `pembelis`, `penjuals`, dan `password_resets`, serta memakai `users` milik F2 untuk registrasi, login, dan profil. Karena itu **migration `users` dibereskan F2 paling awal** (kolom `role`, `status`, `foto` sudah ada), dan F1 meminta kolom tambahan ke F2.

### 5.2 Relasi antar tabel

| Relasi | Keterangan |
|---|---|
| `users` 1 : 1 `pembelis` / `penjuals` / `admins` | Satu user punya satu profil sesuai role |
| `users` 1 : N `notifikasis`, `laporans` | |
| `penjuals` 1 : N `produks` | |
| `pembelis` 1 : 1 `keranjangs`; `keranjangs` 1 : N `item_keranjangs` | |
| `produks` 1 : N `item_keranjangs`, `detail_pesanans`, `reviews` | |
| `pembelis` 1 : N `pesanans`; `penjuals` 1 : N `pesanans` | Satu pesanan satu penjual |
| `pesanans` 1 : N `detail_pesanans` | |
| `pesanans` 1 : 1 `pembayarans` | |
| `detail_pesanans` 1 : 1 `reviews` | Satu review per item pesanan |
| `pembelis` 1 : N `reviews` | |

### 5.3 Diagram ringkas

```
users ─┬─ pembelis ─┬─ keranjangs ── item_keranjangs ── produks
       │            ├─ pesanans ─┬─ detail_pesanans ── reviews
       │            │            └─ pembayarans
       │            └─ reviews
       ├─ penjuals ─┬─ produks
       │            └─ pesanans
       ├─ admins
       ├─ notifikasis
       └─ laporans
```

---

## 6. Detail Tabel (Field, Tipe, Isi)

Keterangan: **PK** primary key, **FK** foreign key, **U** unique, **N** nullable. Kolom `created_at` dan `updated_at` ada di semua tabel. Skema di bawah adalah acuan; pemilik tabel mencocokkan migration miliknya dengan skema ini.

### 6.1 F1: Akun

Tabel `users` dimiliki F2 (lihat 6.2). F1 hanya menulis datanya: `name`, `email`, `password`, `role`, dan `foto` saat registrasi atau edit profil. Perubahan struktur kolom `users` diminta ke F2.

**`pembelis`**: id PK, user_id FK U, no_hp varchar(20), alamat text N, kota varchar(80) N, kode_pos varchar(10) N. (Alamat di sini menjadi alamat default saat checkout.)

**`penjuals`**: id PK, user_id FK U, nama_toko varchar(100), deskripsi_toko text N, no_hp varchar(20), alamat_toko varchar(255).

**`password_resets`**: email (index), token varchar(255), created_at. Tabel bawaan Laravel.

### 6.2 F2: Layout, Dashboard, dan Kelola User

**`users`**

| Field | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | varchar(100) | Nama lengkap |
| email | varchar(150) U | |
| password | varchar(255) | Hash bcrypt |
| role | enum(`pembeli`,`penjual`,`admin`) | |
| status | enum(`aktif`,`nonaktif`) | Default `aktif` |
| foto | varchar(255) N | Path foto profil |
| remember_token | varchar(100) N | |

**`admins`**: id PK, user_id FK U, jabatan varchar(50) N. Akun Admin tidak bisa mendaftar sendiri; dibuat lewat seeder F2 dan dikelola Admin lewat halaman kelola user (ubah jabatan).

Kelola user mengubah kolom `status`, `name`, dan `email` pada `users` (`role` hanya dibaca); penghapusan user mengikuti aturan relasi di migration. Angka dashboard dihitung dari tabel milik fitur lain:

| Statistik | Sumber |
|---|---|
| Jumlah user per role | `users` |
| Produk menunggu moderasi | `produks` (status `menunggu`) |
| Pesanan hari ini dan pendapatan bulan ini | `pesanans` (status `dibayar` ke atas) |
| Pembayaran menunggu verifikasi | `pembayarans` |
| Grafik penjualan per hari atau bulan | `pesanans` |

### 6.3 F3: Produk

**`produks`**

| Field | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| penjual_id | FK penjuals | |
| nama | varchar(150) | |
| deskripsi | text | |
| kategori | enum(`kaos`,`kemeja`,`celana`,`jaket`,`aksesoris`) | |
| ukuran | varchar(40) | Daftar ukuran tersedia, dipisah koma, misalnya `S,M,L,XL` |
| harga | decimal(12,2) | |
| berat_gram | int | Default 300 |
| stok | int | Stok total produk (>= 0) |
| gambar | varchar(255) N | Path gambar utama |
| status | enum(`menunggu`,`disetujui`,`ditolak`) | Default `menunggu` |
| alasan_tolak | varchar(255) N | Wajib saat `ditolak` |
| jumlah_terjual | int | Default 0; bertambah saat pesanan `selesai` |

### 6.4 F4: Keranjang dan Pesanan

**`keranjangs`**: id PK, pembeli_id FK U.

**`item_keranjangs`**: id PK, keranjang_id FK, produk_id FK, ukuran varchar(10), qty int (>= 1). Unique (keranjang_id, produk_id, ukuran).

**`pesanans`**

| Field | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| no_invoice | varchar(30) U | Format `INV-YYYYMMDD-XXXX` |
| pembeli_id | FK pembelis | |
| penjual_id | FK penjuals | |
| penerima, no_hp_penerima | varchar | Snapshot alamat |
| alamat_pengiriman, kota, kode_pos | text/varchar | Snapshot alamat |
| kurir | enum(`jne`,`jnt`,`sicepat`) | |
| subtotal | decimal(12,2) | Jumlah harga item |
| ongkir | decimal(12,2) | Dari `config/ongkir.php` |
| total | decimal(12,2) | subtotal + ongkir |
| status | enum nilai status pesanan | Default `menunggu_pembayaran` |
| batas_bayar | datetime | created_at + 24 jam |
| dibayar_at | datetime N | Diisi saat pembayaran valid |
| no_resi | varchar(50) N | Diisi Penjual saat kirim |
| dikirim_at | datetime N | |
| selesai_at | datetime N | |

**`detail_pesanans`**: id PK, pesanan_id FK, produk_id FK, nama_produk varchar(150) (snapshot), ukuran varchar(10) (snapshot), harga decimal(12,2) (snapshot), qty int, subtotal decimal(12,2).

### 6.5 F5: Pembayaran dan Notifikasi

**`pembayarans`**: id PK, pesanan_id FK U, metode enum (lihat 3.5), bukti varchar(255) N, status enum(`belum_bayar`,`menunggu_verifikasi`,`valid`,`ditolak`) default `belum_bayar`, alasan_tolak varchar(255) N, diverifikasi_at datetime N.

**`notifikasis`**: id PK, user_id FK, judul varchar(100), isi varchar(255), tipe varchar(30) (`pesanan`, `pembayaran`, `produk`, `review`), tautan varchar(255) N, dibaca_at datetime N.

### 6.6 F6: Review dan Laporan

**`reviews`**: id PK, pembeli_id FK, produk_id FK, detail_pesanan_id FK U, rating tinyint (1 sampai 5), komentar text N, balasan text N (balasan Penjual), balasan_at datetime N, status enum(`tampil`,`disembunyikan`) default `tampil`, alasan_moderasi varchar(255) N.

**`laporans`**: id PK, dibuat_oleh FK users, penjual_id FK penjuals N (kosong berarti laporan seluruh platform), jenis enum(`transaksi`,`pendapatan`,`produk_terlaris`,`per_penjual`), periode_awal date, periode_akhir date, total_transaksi int, total_pendapatan decimal(14,2), format enum(`pdf`,`csv`) N.

### 6.7 Data seeder minimal

| Data | Jumlah / isi |
|---|---|
| Akun demo | `admin@demo.test`, `penjual@demo.test`, `pembeli@demo.test` (password `password`) |
| Produk | Minimal 20, mencakup kelima kategori dan ketiga status, tiap produk punya stok dan ukuran |
| Pesanan | Minimal 1 pesanan untuk tiap status agar dashboard, laporan, dan timeline bisa diuji |
| Review | Minimal 3 review pada pesanan `selesai` |

---

## 7. Kriteria Selesai (Definition of Done)

### 7.1 Kriteria global
- [ ] `php artisan migrate:fresh --seed` berjalan tanpa error dan jumlah tabel tetap 16.
- [ ] Semua route dilindungi middleware role dan Policy kepemilikan data.
- [ ] Validasi input dan pesan error berbahasa Indonesia.
- [ ] UI memakai layout bersama, responsif, dan konsisten.
- [ ] Minimal 10 test case manual terdokumentasi per anggota (ID, skenario, langkah, hasil diharapkan, hasil aktual, status).
- [ ] Branch di-push, pull request dibuat dan di-merge ke `main`.
- [ ] Tidak melanggar larangan pada bagian 3.6.

### 7.2 Kriteria per fitur

| Fitur | Dianggap selesai jika |
|---|---|
| F1 Akun | Pengguna bisa daftar sebagai pembeli dan penjual, login, logout; login salah menampilkan "kredensial salah"; setelah 5x gagal login ditahan 15 menit; akun `nonaktif` ditolak login; reset password berjalan; Pembeli tidak bisa membuka halaman Admin (403); profil, alamat, foto, ganti password berfungsi; halaman 403/404/500 tampil |
| F2 Layout dan Dashboard | Semua halaman memakai layout bersama; menu berbeda per role; pencarian di navbar mengarah ke katalog; komponen bersama bisa dipakai anggota lain; halaman utama menampilkan produk `disetujui`; dashboard Admin menampilkan statistik dan grafik yang cocok dengan data; Admin bisa cari, filter role dan status, ubah, nonaktifkan, dan hapus user (Admin tidak bisa menghapus atau menonaktifkan akunnya sendiri); data jabatan Admin di `admins` bisa diubah; migration `users` sesuai 6.2 sudah ada sebelum F1 mulai |
| F3 Produk | Penjual hanya bisa mengubah produk miliknya; produk baru berstatus `menunggu`; hanya produk `disetujui` tampil di katalog; upload gambar tervalidasi; filter kategori, harga, ukuran, sorting, pagination bekerja; Admin bisa setujui atau tolak (alasan wajib) dan Penjual menerima notifikasi; produk ditolak bisa direvisi dan diajukan ulang; stok menipis (<= 5) ditandai di dashboard Penjual |
| F4 Keranjang dan Checkout | Item keranjang bisa ditambah, diubah, dihapus; produk dari penjual lain ditolak; stok kurang mengunci checkout; checkout membuat pesanan + detail, mengurangi stok, mengosongkan keranjang dalam satu transaksi (gagal berarti semua dibatalkan); ongkir sesuai kurir; pembatalan mengembalikan stok; riwayat pesanan bisa difilter per status; invoice tampil |
| F5 Pembayaran dan Status | Bukti bayar terunggah dan tervalidasi tipenya; Admin bisa menandai valid atau tolak dengan alasan; hanya transisi status pada tabel 4.4 yang diterima; scheduler membatalkan pesanan lewat 24 jam dan mengembalikan stok; Penjual input resi dan menandai kirim; Pembeli konfirmasi diterima; notifikasi muncul di tiap perubahan penting dan badge belum dibaca akurat; timeline status tampil |
| F6 Review dan Laporan | Review hanya bisa dibuat untuk item pesanan `selesai` dan satu kali; Pembeli bisa ubah dan hapus review sendiri; Penjual bisa membalas; Admin bisa sembunyikan atau hapus review; rata-rata rating di detail produk benar; laporan sesuai filter tanggal dan angkanya cocok dengan data seeder; Penjual hanya melihat laporan tokonya; ekspor PDF dan CSV bisa diunduh dan terbaca rapi; riwayat laporan tercatat di `laporans` |

### 7.3 Kriteria selesai proyek
- [ ] Seluruh alur di bagian 4 dapat didemokan dari awal sampai akhir tanpa error.
- [ ] Dokumen pengujian (DOCX dan PDF) gabungan seluruh anggota selesai.
- [ ] File presentasi selesai.
- [ ] ZIP aplikasi final berisi source code, `.env.example`, dan README cara menjalankan.
- [ ] Setiap anggota memiliki aktivitas GitHub (commit dan pull request) pada branch miliknya.
