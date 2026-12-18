<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class PanelController extends Controller
{
    private const KATEGORI_STORAGE_PATH = 'admin_kategoris.json';

    /**
     * Menampilkan daftar pengguna dari tabel users + profil pembeli/penjual.
     */
    public function pengguna(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $role = trim((string) $request->query('role', ''));
        $status = trim((string) $request->query('status', ''));

        $query = User::with(['pembeli', 'penjual', 'admin']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (in_array($role, ['pembeli', 'penjual', 'admin'], true)) {
            $query->where('role', $role);
        }

        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $query->where('status', $status);
        }

        $users = $query->latest()->paginate(10);

        return view('admin.pengguna.index', compact('users', 'search', 'role', 'status'));
    }

    /**
     * Mengaktifkan atau menonaktifkan akun pengguna.
     */
    public function togglePenggunaStatus(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $statusBaru = $user->status === 'aktif' ? 'nonaktif' : 'aktif';
        $user->update(['status' => $statusBaru]);

        $label = $statusBaru === 'aktif' ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$label}.");
    }

    /**
     * Menampilkan daftar penjual yang menunggu verifikasi (status user nonaktif) dan seluruh penjual.
     */
    public function verifikasiPenjual(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', 'semua'));

        $query = Penjual::with(['user', 'produks']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_toko', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($status === 'menunggu' || $status === 'nonaktif' || $status === 'ditolak') {
            $query->whereHas('user', fn ($u) => $u->where('status', 'nonaktif'));
        } elseif ($status === 'aktif' || $status === 'disetujui') {
            $query->whereHas('user', fn ($u) => $u->where('status', 'aktif'));
        }

        $penjuals = $query->latest()->paginate(10)->withQueryString();

        $totalMenunggu = Penjual::whereHas('user', fn ($q) => $q->where('status', 'nonaktif'))->count();
        $totalAktif = Penjual::whereHas('user', fn ($q) => $q->where('status', 'aktif'))->count();
        $totalDitolak = 0;
        $totalSemua = $totalMenunggu + $totalAktif;

        return view('admin.penjual.verifikasi', compact(
            'penjuals',
            'totalMenunggu',
            'totalAktif',
            'totalDitolak',
            'totalSemua',
            'search',
            'status'
        ));
    }

    /**
     * Menyetujui akun penjual (mengaktifkan user penjual) & kirim notifikasi.
     */
    public function setujuiPenjual(Penjual $penjual)
    {
        if ($penjual->user) {
            $penjual->user->update(['status' => 'aktif']);

            Notifikasi::create([
                'id_user' => $penjual->user->id,
                'jenis_notifikasi' => 'verifikasi_penjual',
                'isi_pesan' => "Selamat! Toko \"{$penjual->nama_toko}\" telah disetujui dan diaktifkan oleh Admin.",
                'status_baca' => false,
                'tanggal_kirim' => now(),
            ]);
        }

        return back()->with('success', "Penjual \"{$penjual->nama_toko}\" berhasil disetujui dan diaktifkan.");
    }

    /**
     * Menolak / menonaktifkan akun penjual & kirim ke tabel notifikasis.
     */
    public function tolakPenjual(Request $request, Penjual $penjual)
    {
        if ($penjual->user) {
            $penjual->user->update(['status' => 'nonaktif']);

            Notifikasi::create([
                'id_user' => $penjual->user->id,
                'jenis_notifikasi' => 'verifikasi_penjual',
                'isi_pesan' => "Toko \"{$penjual->nama_toko}\" ditolak/dinonaktifkan oleh Admin.",
                'status_baca' => false,
                'tanggal_kirim' => now(),
            ]);
        }

        return back()->with('success', "Penjual \"{$penjual->nama_toko}\" berhasil ditolak / dinonaktifkan.");
    }

    /**
     * Menampilkan daftar seluruh produk untuk moderasi admin (dengan filter tab & pencarian).
     */
    public function moderasiProduk(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', 'semua'));

        $query = Produk::with('penjual.user');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhereHas('penjual', function ($p) use ($search) {
                      $p->where('nama_toko', 'like', "%{$search}%");
                  });
            });
        }

        if ($status === 'menunggu') {
            $query->where('status', Produk::STATUS_MENUNGGU);
        } elseif ($status === 'disetujui') {
            $query->where('status', Produk::STATUS_DISETUJUI);
        } elseif ($status === 'ditolak') {
            $query->where('status', Produk::STATUS_DITOLAK);
        }

        $produkMenunggu = $query->latest('id_produk')->paginate(10)->withQueryString();

        $totalMenunggu = Produk::where('status', Produk::STATUS_MENUNGGU)->count();
        $totalDisetujui = Produk::where('status', Produk::STATUS_DISETUJUI)->count();
        $totalDitolak = Produk::where('status', Produk::STATUS_DITOLAK)->count();
        $totalSemua = $totalMenunggu + $totalDisetujui + $totalDitolak;

        return view('admin.produk.moderasi', compact(
            'produkMenunggu',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak',
            'totalSemua',
            'search',
            'status'
        ));
    }

    /**
     * Menyetujui produk agar tampil di katalog.
     */
    public function setujuiProduk(Produk $produk)
    {
        $dataUpdate = ['status' => Produk::STATUS_DISETUJUI];
        if (Schema::hasColumn('tb_produk', 'alasan_penolakan')) {
            $dataUpdate['alasan_penolakan'] = null;
        }

        $produk->update($dataUpdate);

        return back()->with('success', "Produk \"{$produk->nama_produk}\" berhasil disetujui.");
    }

    /**
     * Menolak produk yang diajukan penjual beserta alasan wajib.
     */
    public function tolakProduk(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'alasan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'alasan.required' => 'Alasan penolakan wajib diisi.',
            'alasan.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $alasan = trim($validated['alasan']);

        $dataUpdate = ['status' => Produk::STATUS_DITOLAK];
        if (Schema::hasColumn('tb_produk', 'alasan_penolakan')) {
            $dataUpdate['alasan_penolakan'] = $alasan;
        }

        $produk->update($dataUpdate);

        return back()->with('success', "Produk \"{$produk->nama_produk}\" ditolak. Alasan: {$alasan}");
    }

    /**
     * Menampilkan laporan transaksi dari tabel pesanans dan total omzet.
     */
    public function laporanTransaksi()
    {
        $paidStatuses = ['dibayar', 'diproses', 'dikirim', 'selesai'];

        $pesanans = Pesanan::with(['pembeli.user', 'pembayaran'])
            ->latest('tanggal_pesan')
            ->paginate(10);

        $totalTransaksi = Pesanan::count();
        $transaksiSelesai = Pesanan::where('status_pesanan', 'selesai')->count();
        $totalOmzet = (float) Pesanan::whereIn('status_pesanan', $paidStatuses)->sum('total_harga');

        return view('admin.laporan.index', compact(
            'pesanans',
            'totalTransaksi',
            'transaksiSelesai',
            'totalOmzet'
        ));
    }

    /**
     * Menampilkan daftar kategori dari database tb_produk + kategori tambahan & info banner.
     */
    public function kategoriBanner()
    {
        $countsFromDb = Produk::select('kategori', DB::raw('COUNT(*) as total'))
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        $customKategoris = $this->readCustomKategoris();

        $semuaNama = $countsFromDb->keys()
            ->merge($customKategoris)
            ->unique()
            ->values();

        $kategoris = $semuaNama->map(fn ($nama) => [
            'nama' => $nama,
            'total_produk' => (int) ($countsFromDb[$nama] ?? 0),
        ]);

        return view('admin.kategori.index', compact('kategoris'));
    }

    /**
     * Menambahkan kategori baru ke daftar kategori yang dikelola admin.
     */
    public function storeKategori(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:50'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori maksimal 50 karakter.',
        ]);

        $nama = trim($validated['nama']);
        $custom = $this->readCustomKategoris();

        if (!in_array($nama, $custom, true)) {
            $custom[] = $nama;
            $this->writeCustomKategoris($custom);
        }

        return back()->with('success', "Kategori \"{$nama}\" berhasil ditambahkan.");
    }

    /**
     * Menghapus kategori tambahan (jika tidak memiliki produk di database).
     */
    public function destroyKategori(string $kategori)
    {
        $jumlahProduk = Produk::where('kategori', $kategori)->count();
        if ($jumlahProduk > 0) {
            return back()->with('error', "Kategori \"{$kategori}\" tidak dapat dihapus karena masih digunakan oleh {$jumlahProduk} produk.");
        }

        $custom = array_values(array_filter(
            $this->readCustomKategoris(),
            fn ($item) => $item !== $kategori
        ));
        $this->writeCustomKategoris($custom);

        return back()->with('success', "Kategori \"{$kategori}\" berhasil dihapus.");
    }

    private function readCustomKategoris(): array
    {
        if (!Storage::disk('local')->exists(self::KATEGORI_STORAGE_PATH)) {
            return [];
        }

        $decoded = json_decode(Storage::disk('local')->get(self::KATEGORI_STORAGE_PATH), true);

        return is_array($decoded) ? $decoded : [];
    }

    private function writeCustomKategoris(array $kategoris): void
    {
        Storage::disk('local')->put(self::KATEGORI_STORAGE_PATH, json_encode(array_values($kategoris)));
    }
}