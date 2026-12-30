# Project Context - Fadzril (F6) Marketplace Laravel

## Aturan Wajib
- Selalu baca prd.md dan todo.md sebelum menulis kode.
- Kerjakan 1 task pada satu waktu: Explore -> Plan -> Implement -> Verify.
- Jangan kerjakan semua task sekaligus. Tunggu bilang LANJUT.
- Jika PRD dan todo.md bertentangan, atau ada kolom yang belum disepakati, berhenti dan tanya. Jangan menebak.
- Jangan ubah file milik anggota lain. Kalau butuh perubahan di sana, tulis sebagai permintaan, bukan edit langsung.

## Lingkup F6 (Review dan Laporan)
- Review Pembeli: beri, ubah, hapus review untuk produk pada pesanan berstatus `selesai`.
- Balasan Penjual pada review produk miliknya (butuh kolom tambahan, cek keputusan grup).
- Moderasi review oleh Admin: sembunyikan, tampilkan, hapus (butuh kolom tambahan, cek keputusan grup).
- Laporan: Admin melihat seluruh platform, Penjual hanya tokonya. Filter tanggal. Riwayat disimpan di tabel `laporans`.
- Ekspor laporan ke PDF (barryvdh/laravel-dompdf) dan CSV.
- Tabel milikku: `reviews`, `laporans`. Tabel lain hanya DIBACA.

## Arsitektur
- MVC Laravel: Model (data), View (Blade), Controller (tipis).
- Logika kompleks taruh di Service (`app/Services/LaporanService.php`), bukan di Controller.
- Validasi wajib lewat Form Request, bukan di Controller.
- Query lewat Eloquent + relasi. Query agregat laporan boleh Query Builder. Akses DB yang ubah >1 tabel wajib DB::transaction.
- Semua halaman pakai `@extends('layouts.app')` + `@section('content')`. Jangan buat layout sendiri.
- Pakai komponen Blade bersama (alert, modal konfirmasi, pagination). Tombol hapus / sembunyikan wajib modal konfirmasi.
- Route ditulis dalam satu blok bertanda `// ===== F6: REVIEW DAN LAPORAN =====` di routes/web.php.

## Clean Code
- Naming konsisten: class PascalCase, method/variabel camelCase.
- 1 method hanya 1 tanggung jawab, maksimal 10-15 baris kalau bisa.
- Jangan tulis komentar noise / journal.
- Jangan hardcode kredensial, pakai .env.
- Teks antarmuka Bahasa Indonesia, harga `Rp 1.250.000`, tanggal `04 Des 2026`.

## Defensive & Security
- Validasi semua input dengan guard clauses / Form Request.
- Password wajib Hash::make.
- Hak akses lewat middleware role + Policy, jangan cuma sembunyiin tombol di frontend.
  - Pembeli hanya mengubah / menghapus review miliknya.
  - Penjual hanya membalas review pada produk miliknya dan hanya melihat laporan tokonya.
  - Halaman moderasi dan laporan seluruh platform hanya untuk Admin.
- Upload file wajib validasi tipe + ukuran (gambar: jpg, jpeg, png, webp maks 2 MB).
- Jangan tampilkan stack trace ke user, pakai halaman error 403, 404, 500.
- Jangan pakai SQL mentah dengan input user tanpa binding.
- Dilarang menghapus data transaksi (`pesanans`, `pembayarans`). Laporan hanya membaca.

## Database
- Total 17 tabel (termasuk `migrations`), jangan tambah tabel baru.
- Penamaan revisi 14 Des 2026: tabel produk `tb_produk` dengan PK `id_produk`, FK berformat `id_<model>` (contoh `id_user`, `id_pembeli`, `id_produk`, `id_pesanan`, `id_penjual`). Tabel lain PK-nya `id`.
- Cek isi `Schema::create(...)` di migration produk sebelum membuat FK. FK ke produk: `constrained('tb_produk', 'id_produk')`.
- Uang pakai decimal(12,2) (laporan: total_pendapatan decimal(14,2)). Status pakai nilai persis di prd.md.
- Dilarang memakai `active`, `pending`, `approved` untuk status.

### Skema tabel milikku (PRD revisi 14 Des 2026)
- `reviews`: id, id_pembeli, id_produk, nama_pengulas, rating (1-5), komentar, tanggal_review. Kolom tambahan `balasan`, `balasan_at`, `status` (`tampil`/`disembunyikan`), `alasan_moderasi` hanya dibuat jika sudah disetujui grup.
- `laporans`: id, id_user, id_penjual (nullable), jenis (`transaksi`, `pendapatan`, `produk_terlaris`, `per_penjual`), periode_awal, periode_akhir, total_transaksi, total_pendapatan, format (`pdf`/`csv`, nullable).

### Tabel yang hanya dibaca
- `pesanans`: status_pesanan, tanggal_pesan, total_harga, id_pembeli (tidak punya id_penjual).
- `detail_pesanans`: id_pesanan, id_produk, jumlah, harga_satuan.
- `tb_produk`: id_produk, id_penjual, nama_produk.
- `penjuals`: id, id_user, nama_toko.
- Laporan per penjual dihitung lewat detail_pesanans -> tb_produk -> penjuals.

### Nilai baku yang dipakai F6
- Status pesanan: `menunggu_pembayaran`, `menunggu_verifikasi`, `dibayar`, `diproses`, `dikirim`, `selesai`, `dibatalkan`, `kadaluarsa`
- Status review: `tampil`, `disembunyikan`
- Role: `pembeli`, `penjual`, `admin`
- Status pesanan yang dihitung di laporan: ikuti keputusan grup (usulan: `dibayar`, `diproses`, `dikirim`, `selesai`).

## Git
- Branch: feature/review-laporan
- Dilarang commit langsung ke main. Buat Pull Request.
- Commit hanya file milik F6. Jangan ikutkan `.env`, `vendor`, `bootstrap/cache`.
- Setiap `git pull`, jalankan `php artisan migrate:fresh --seed` jika ada migration baru, dan `composer install` jika composer.lock berubah.