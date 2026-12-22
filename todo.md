# TODO - Fadzril | Review + Laporan (CHO&CO)

> Branch: `feature/review-laporan`
> PRD acuan: Bagian 2 poin 13 (Review dan Laporan), Bagian 5 tabel `reviews` dan `laporans`, Bagian 6 Acceptance Criteria
> Aturan: Semua halaman pakai `@extends('layouts.app')` + `@section('content')`. Validasi lewat Form Request. Logika laporan di Service class. Hak akses lewat middleware role + Policy. Jangan ubah controller / route / migration milik anggota lain tanpa kesepakatan. Route ditulis dalam satu blok bertanda `// ===== F6: REVIEW DAN LAPORAN =====`.

## 0. Keputusan yang Harus Disepakati Dulu (Tanya Grup)
- [x] Boleh tambah kolom (bukan tabel) di `reviews`: `balasan`, `balasan_at`, `status`, `alasan_moderasi`? (kalau tidak boleh, jobdesk 2 dan 3 dicoret dari PRD)
- [x] Nama tabel produk di repo: benar `tb_produk` dengan PK `id_produk`? (cek isi `Schema::create(...)` di migration produk)
- [x] Status pesanan yang dihitung di laporan: `dibayar`, `diproses`, `dikirim`, `selesai`
- [x] Produk terlaris dihitung dari `detail_pesanans`
- [ ] Siapa yang membuat seeder pesanan per status (kalau belum ada, buat seeder sementara sendiri)

## 1. Database - Migration dan Seeder
- [x] Isi `up()` migration `reviews` sesuai PRD: `id_pembeli`, `id_produk`, `nama_pengulas`, `rating`, `komentar`, `tanggal_review` (+ 4 kolom tambahan jika disetujui)
- [x] Migration penyesuaian `laporans` untuk skema F6: `id_user`, `id_penjual` (nullable), `jenis`, `periode_awal`, `periode_akhir`, `total_transaksi`, `total_pendapatan`, `format`
- [ ] FK ke produk memakai `constrained('tb_produk', 'id_produk')`
- [ ] `php -l` kedua file migration: No syntax errors
- [ ] `php artisan migrate:fresh` berhasil (17 tabel, termasuk `migrations`)
- [ ] Cek kolom: `Schema::getColumnListing('reviews')` dan `('laporans')` sesuai PRD
- [ ] Seeder review: minimal 3 review pada pesanan `selesai`
- [ ] Seeder pesanan sementara (jika seeder tim lain belum ada): 1 pesanan per status
- [ ] `php artisan migrate:fresh --seed` jalan tanpa error

## 2. Model dan Relasi
- [ ] `app/Models/Review.php`: `$fillable`, `belongsTo` Pembeli dan Produk (sebut kunci `id_pembeli`, `id_produk`)
- [x] `app/Models/Laporan.php`: `$fillable`, `$casts` tanggal, `belongsTo` User dan Penjual
- [ ] Minta pemilik model menambah relasi: `Produk::reviews()` (Anake) dan `Pembeli::reviews()` (Hafidz)
- [ ] Cek model `Produk` memakai `$table = 'tb_produk'` dan `$primaryKey = 'id_produk'`

## 3. Jobdesk 1 - Review Pembeli
- [ ] `ReviewRequest` (rating 1 sampai 5, komentar maksimal 1000 karakter)
- [ ] `ReviewController` (Pembeli): `store`, `update`, `destroy`
- [ ] Syarat: pembeli pernah membeli produk itu pada pesanan berstatus `selesai`
- [ ] Satu review per produk per pembeli (ubah jika sudah ada, bukan dobel)
- [ ] `ReviewPolicy`: pembeli hanya mengubah / menghapus review miliknya
- [ ] Isi `nama_pengulas` dari nama user saat review dibuat (snapshot)
- [ ] Hitung rata-rata rating dan jumlah review per produk (hanya review `tampil`)
- [ ] View `reviews/_list.blade.php` (rata-rata bintang + daftar review)
- [ ] View `reviews/_form.blade.php` (pilih 1 sampai 5 bintang + komentar)
- [ ] Hapus review memakai modal konfirmasi
- [ ] Route review dibungkus middleware `role:pembeli`

## 4. Jobdesk 2 - Balasan Penjual (butuh kolom tambahan)
- [x] `BalasanReviewRequest` (balasan wajib, maksimal 500 karakter)
- [x] `Penjual\ReviewController@balas`: simpan `balasan` dan `balasan_at`
- [x] Policy: penjual hanya membalas review pada produk miliknya (cek `tb_produk.id_penjual` dan `penjuals.id_user`)
- [x] Halaman daftar ulasan dan form balasan penjual (`penjual/reviews/index.blade.php`)
- [x] Route dibungkus middleware `role:penjual`

## 5. Jobdesk 3 - Moderasi Review (Admin) (butuh kolom tambahan)
- [x] `ModerasiReviewRequest` (alasan wajib saat menyembunyikan dan menghapus)
- [x] `Admin\ReviewController`: `index`, `sembunyikan`, `tampilkan`, `destroy`
- [x] View `admin/reviews/index.blade.php` (tabel review + filter status + tombol aksi)
- [x] Review `disembunyikan` tidak tampil di detail produk dan tidak masuk rata-rata
- [x] Modal konfirmasi dengan alasan wajib untuk hapus dan sembunyikan
- [x] Route dibungkus middleware `role:admin`

## 6. Jobdesk 4 - Laporan
- [x] `LaporanFilterRequest` (`periode_awal`, `periode_akhir`, awal tidak boleh setelah akhir)
- [x] `app/Services/LaporanService.php`: total transaksi, total pendapatan, produk terlaris, rekap per penjual
- [x] Query lewat `detail_pesanans` -> `tb_produk` -> `penjuals` (tabel `pesanans` tidak punya `id_penjual`)
- [x] Hanya pesanan dengan status yang disepakati di bagian 0
- [x] Controller admin: laporan seluruh platform + filter tanggal (`LaporanPenjualanController`)
- [x] `Penjual\LaporanController`: hanya laporan toko sendiri (cari `penjuals.id_user` = user login)
- [x] Simpan empat riwayat laporan per filter ke tabel `laporans`
- [x] View admin baru `admin/laporan-f6/index.blade.php` (laporan legacy tidak diubah)
- [x] View `penjual/laporan/index.blade.php`
- [x] Periode tanpa transaksi tampil 0, bukan error
- [x] Format harga `Rp 1.250.000` dan tanggal `04 Des 2026`

## 7. Jobdesk 5 - Ekspor PDF dan CSV
- [x] Pasang `barryvdh/laravel-dompdf` v3.1.2 yang kompatibel dengan Laravel 9 dan PHP 8.1+
- [x] View `laporan/pdf.blade.php` dengan CSS inline tanpa CDN
- [x] Tombol Unduh PDF di halaman laporan Admin dan Penjual
- [x] Ekspor CSV memakai `response()->streamDownload`
- [x] Isi kolom `format` (`pdf` atau `csv`) di `laporans` saat diunduh
- [x] Penjual tidak bisa mengunduh data toko lain

## 8. Integrasi dengan Tim Lain (Bukan Dikerjakan, Hanya Disambung)
- [ ] Minta Anake menyisipkan `@include('reviews._list')` di halaman detail produk
- [ ] Minta Nasya menambah menu Review dan Laporan di navbar (Admin) dan Laporan (Penjual)
- [ ] Pakai middleware role dari Hafidz (`pembeli`, `penjual`, `admin`)
- [ ] Syarat review: status `selesai` dari alur pesanan Rs Aji
- [ ] Cocokkan nama kolom `pesanans` dan `detail_pesanans` dengan migration Akmil
- [ ] Rebase / merge `main` ke branch sebelum membuka Pull Request

## 9. Pengujian
- [ ] Minimal 10 test case manual (ID, skenario, langkah, hasil diharapkan, hasil aktual, status)
- [ ] Test: review valid tersimpan dan tampil di detail produk
- [ ] Test: rating 0 dan 6 ditolak
- [ ] Test: pembeli belum membeli / pesanan belum `selesai` tidak bisa review
- [ ] Test: pembeli tidak bisa menghapus review orang lain (403)
- [ ] Test: penjual membalas review produk sendiri berhasil, produk orang lain ditolak
- [ ] Test: admin menyembunyikan review, review hilang dari detail produk
- [x] Test: laporan sesuai periode dan status pesanan
- [x] Test: penjual hanya melihat laporan tokonya
- [x] Test: pembeli/penjual membuka laporan Admin ditolak
- [x] Test: PDF dan CSV terunduh dan isinya sesuai filter layar
- [ ] Test: pembeli membuka halaman laporan Admin ditolak
- [ ] (Bonus) PHPUnit feature test untuk review dan laporan

## 10. Verifikasi Akhir
- [ ] `php artisan view:clear` + `php artisan migrate:fresh --seed`
- [ ] `php artisan serve`, login `pembeli@demo.test`: beri review di produk yang sudah selesai
- [ ] Login `penjual@demo.test`: balas review dan lihat laporan toko
- [ ] Login `admin@demo.test`: moderasi review dan lihat laporan + unduh PDF / CSV
- [ ] `git status`: hanya file milik F6 yang masuk commit (tanpa `.env`, `vendor`, `bootstrap/cache`)
- [ ] `git push -u origin feature/review-laporan`
- [ ] Buka Pull Request ke `main` (jangan commit langsung ke `main`)

## Tugas Non-Coding
- [ ] Dokumen pengujian modul Review dan Laporan (DOCX dan PDF)
- [ ] File presentasi (jika disepakati kelompok menjadi bagianku)

## BUKAN Jobdesk Saya (Jangan Diubah)
- Login, Registrasi, Profil, middleware role - milik Hafidz
- Layout, Homepage, Dashboard Admin, Kelola User - milik Nasya
- Produk, Katalog, Detail Produk, Moderasi Produk, Dashboard Penjual - milik Anake
- Keranjang, Checkout, Riwayat Pesanan - milik Akmil
- Pembayaran, Status Pesanan, Notifikasi, Kelola Transaksi - milik Rs Aji