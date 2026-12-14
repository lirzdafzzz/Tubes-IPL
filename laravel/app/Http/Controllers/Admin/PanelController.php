<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
    public function verifikasiPenjual()
    {
        $penjualMenunggu = Penjual::with('user')
            ->whereHas('user', fn ($q) => $q->where('status', 'nonaktif'))
            ->latest()
            ->get();

        $semuaPenjual = Penjual::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.penjual.verifikasi', compact('penjualMenunggu', 'semuaPenjual'));
    }

    /**
     * Menyetujui akun penjual (mengaktifkan user penjual).
     */
    public function setujuiPenjual(Penjual $penjual)
    {
        if ($penjual->user) {
            $penjual->user->update(['status' => 'aktif']);
        }

        return back()->with('success', "Penjual {$penjual->nama_toko} berhasil disetujui dan diaktifkan.");
    }

    /**
     * Menolak / menonaktifkan akun penjual.
     */
    public function tolakPenjual(Penjual $penjual)
    {
        if ($penjual->user) {
            $penjual->user->update(['status' => 'nonaktif']);
        }

        return back()->with('success', "Penjual {$penjual->nama_toko} ditolak / dinonaktifkan.");
    }

    /**
     * Menampilkan daftar produk yang menunggu moderasi admin.
     */
    public function moderasiProduk()
    {
        $produkMenunggu = Produk::with('penjual.user')
            ->where('status', Produk::STATUS_MENUNGGU)
            ->latest('id_produk')
            ->paginate(10);

        $totalMenunggu = Produk::where('status', Produk::STATUS_MENUNGGU)->count();
        $totalDisetujui = Produk::where('status', Produk::STATUS_DISETUJUI)->count();
        $totalDitolak = Produk::where('status', Produk::STATUS_DITOLAK)->count();

        return view('admin.produk.moderasi', compact(
            'produkMenunggu',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak'
        ));
    }

    /**
     * Menyetujui produk agar tampil di katalog.
     */
    public function setujuiProduk(Produk $produk)
    {
        $produk->update(['status' => Produk::STATUS_DISETUJUI]);

        return back()->with('success', "Produk \"{$produk->nama_produk}\" berhasil disetujui.");
    }

    /**
     * Menolak produk yang diajukan penjual.
     */
    public function tolakProduk(Produk $produk)
    {
        $produk->update(['status' => Produk::STATUS_DITOLAK]);

        return back()->with('success', "Produk \"{$produk->nama_produk}\" telah ditolak.");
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
