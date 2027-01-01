<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan statistik dan grafik penjualan untuk Admin.
     */
    public function index()
    {
        $now = Carbon::now();

        $totalUsers = User::count();
        $jumlahPembeli = User::where('role', 'pembeli')->count();
        $jumlahPenjual = User::where('role', 'penjual')->count();
        $jumlahAdmin = User::where('role', 'admin')->count();

        $produkMenunggu = Produk::where('status', 'menunggu')->count();
        $produkDisetujui = Produk::whereIn('status', ['disetujui', 'active'])->count();

        $paidStatuses = ['dibayar', 'diproses', 'dikirim', 'selesai'];

        $pesananHariIni = Pesanan::whereDate('tanggal_pesan', $now->toDateString())->count();
        $pendapatanBulanIni = (float) Pesanan::whereYear('tanggal_pesan', $now->year)
            ->whereMonth('tanggal_pesan', $now->month)
            ->whereIn('status_pesanan', $paidStatuses)
            ->sum('total_harga');

        $pembayaranMenunggu = Pembayaran::whereIn('status_pembayaran', ['menunggu_verifikasi', 'pending'])->count();
        $totalPengguna = $totalUsers;
        $pembayaranPerluVerifikasi = $pembayaranMenunggu;
        $totalPesanan = Pesanan::count();

        // Grafik penjualan 6 bulan terakhir (agregasi aman untuk MySQL & SQLite)
        $startMonth = $now->copy()->subMonths(5)->startOfMonth();
        $pesananGrafik = Pesanan::where('tanggal_pesan', '>=', $startMonth)
            ->whereIn('status_pesanan', $paidStatuses)
            ->get(['tanggal_pesan', 'total_harga']);

        $chartLabels = [];
        $chartRevenue = [];
        $chartOrders = [];

        $namaBulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = $now->copy()->subMonths($i);
            $key = $bulan->format('Y-m');
            $chartLabels[] = $namaBulan[(int) $bulan->month] . ' ' . $bulan->year;

            $filtered = $pesananGrafik->filter(function ($item) use ($key) {
                return Carbon::parse($item->tanggal_pesan)->format('Y-m') === $key;
            });

            $chartRevenue[] = (float) $filtered->sum('total_harga');
            $chartOrders[] = $filtered->count();
        }

        $userTerbaru = User::latest()->take(5)->get();
        $pesananTerbaru = Pesanan::with('pembeli.user')
            ->latest('tanggal_pesan')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalPengguna' => $totalPengguna,
            'jumlahPembeli' => $jumlahPembeli,
            'jumlahPenjual' => $jumlahPenjual,
            'jumlahAdmin' => $jumlahAdmin,
            'produkMenunggu' => $produkMenunggu,
            'produkDisetujui' => $produkDisetujui,
            'pesananHariIni' => $pesananHariIni,
            'pendapatanBulanIni' => $pendapatanBulanIni,
            'pembayaranMenunggu' => $pembayaranMenunggu,
            'pembayaranPerluVerifikasi' => $pembayaranPerluVerifikasi,
            'totalPesanan' => $totalPesanan,
            'chartLabels' => $chartLabels,
            'chartRevenue' => $chartRevenue,
            'chartOrders' => $chartOrders,
            'userTerbaru' => $userTerbaru,
            'pesananTerbaru' => $pesananTerbaru,
        ]);
    }
}
