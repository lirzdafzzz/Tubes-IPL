<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Laporan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class LaporanService
{
    private const STATUS_TERHITUNG = ['dibayar', 'diproses', 'dikirim', 'selesai'];

    private const JENIS_LAPORAN = ['transaksi', 'pendapatan', 'produk_terlaris', 'per_penjual'];

    public function laporanAdmin(?string $periodeAwal, ?string $periodeAkhir): array
    {
        if (!$this->periodeTersedia($periodeAwal, $periodeAkhir)) {
            return $this->laporanKosong();
        }

        $pesanans = $this->queryPesanan($periodeAwal, $periodeAkhir);
        $details = $this->queryDetailPesanan($periodeAwal, $periodeAkhir);

        return [
            'total_transaksi' => (int) (clone $pesanans)->count('id'),
            'total_pendapatan' => (float) (clone $pesanans)->sum('total_harga'),
            'produk_terlaris' => $this->produkTerlaris($details),
            'per_penjual' => $this->rekapPenjual($details),
        ];
    }

    public function laporanPenjual(int $idPenjual, ?string $periodeAwal, ?string $periodeAkhir): array
    {
        if (!$this->periodeTersedia($periodeAwal, $periodeAkhir)) {
            return $this->laporanKosong();
        }

        $details = $this->queryDetailPesanan($periodeAwal, $periodeAkhir)
            ->where('produk.id_penjual', $idPenjual);
        $ringkasan = (clone $details)
            ->selectRaw('COUNT(DISTINCT pesanan.id) as total_transaksi')
            ->selectRaw('COALESCE(SUM(detail.jumlah * detail.harga_satuan), 0) as total_pendapatan')
            ->first();

        return [
            'total_transaksi' => (int) $ringkasan->total_transaksi,
            'total_pendapatan' => (float) $ringkasan->total_pendapatan,
            'produk_terlaris' => $this->produkTerlaris($details),
            'per_penjual' => $this->rekapPenjual($details),
        ];
    }

    public function simpanRiwayat(
        User $user,
        ?int $idPenjual,
        string $periodeAwal,
        string $periodeAkhir,
        array $laporan,
        ?string $format = null
    ): void {
        $rentang = $periodeAwal . ' s/d ' . $periodeAkhir;
        $idAdmin = $user->isAdmin()
            ? Admin::where('user_id', $user->id)->value('id')
            : null;

        DB::transaction(function () use ($user, $idPenjual, $periodeAwal, $periodeAkhir, $laporan, $format, $rentang, $idAdmin) {
            foreach (self::JENIS_LAPORAN as $jenis) {
                Laporan::create([
                    'id_user' => $user->id,
                    'id_penjual' => $idPenjual,
                    'jenis' => $jenis,
                    'periode_awal' => $periodeAwal,
                    'periode_akhir' => $periodeAkhir,
                    'total_transaksi' => $laporan['total_transaksi'],
                    'total_pendapatan' => $laporan['total_pendapatan'],
                    'format' => $format,
                    'id_admin' => $idAdmin,
                    'periode' => $rentang,
                    'tanggal_generate' => now(),
                ]);
            }
        });
    }

    private function queryPesanan(string $periodeAwal, string $periodeAkhir): Builder
    {
        return DB::table('pesanans')
            ->whereIn('status_pesanan', self::STATUS_TERHITUNG)
            ->whereBetween('tanggal_pesan', $this->rentangTanggal($periodeAwal, $periodeAkhir));
    }

    private function queryDetailPesanan(string $periodeAwal, string $periodeAkhir): Builder
    {
        return DB::table('detail_pesanans as detail')
            ->join('pesanans as pesanan', 'pesanan.id', '=', 'detail.id_pesanan')
            ->join('tb_produk as produk', 'produk.id_produk', '=', 'detail.id_produk')
            ->whereIn('pesanan.status_pesanan', self::STATUS_TERHITUNG)
            ->whereBetween('pesanan.tanggal_pesan', $this->rentangTanggal($periodeAwal, $periodeAkhir));
    }

    private function produkTerlaris(Builder $details)
    {
        return (clone $details)
            ->select('produk.id_produk', 'produk.nama_produk')
            ->selectRaw('SUM(detail.jumlah) as jumlah_terjual')
            ->selectRaw('SUM(detail.jumlah * detail.harga_satuan) as total_pendapatan')
            ->groupBy('produk.id_produk', 'produk.nama_produk')
            ->orderByDesc('jumlah_terjual')
            ->limit(10)
            ->get();
    }

    private function rekapPenjual(Builder $details)
    {
        return (clone $details)
            ->join('penjuals as penjual', 'penjual.id', '=', 'produk.id_penjual')
            ->select('penjual.id', 'penjual.nama_toko')
            ->selectRaw('COUNT(DISTINCT pesanan.id) as total_transaksi')
            ->selectRaw('SUM(detail.jumlah * detail.harga_satuan) as total_pendapatan')
            ->groupBy('penjual.id', 'penjual.nama_toko')
            ->orderByDesc('total_pendapatan')
            ->get();
    }

    private function rentangTanggal(string $periodeAwal, string $periodeAkhir): array
    {
        return [
            Carbon::parse($periodeAwal)->startOfDay(),
            Carbon::parse($periodeAkhir)->endOfDay(),
        ];
    }

    private function periodeTersedia(?string $periodeAwal, ?string $periodeAkhir): bool
    {
        return $periodeAwal !== null && $periodeAkhir !== null;
    }

    private function laporanKosong(): array
    {
        return [
            'total_transaksi' => 0,
            'total_pendapatan' => 0,
            'produk_terlaris' => collect(),
            'per_penjual' => collect(),
        ];
    }
}
