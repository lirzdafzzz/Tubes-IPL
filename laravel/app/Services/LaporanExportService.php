<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Response;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanExportService
{
    public function pdf(
        array $laporan,
        string $periodeAwal,
        string $periodeAkhir,
        string $lingkup,
        ?string $namaToko = null
    ): Response {
        return Pdf::loadView('laporan.pdf', compact(
            'laporan',
            'periodeAwal',
            'periodeAkhir',
            'lingkup',
            'namaToko'
        ))
            ->setPaper('a4', 'landscape')
            ->download($this->namaFile($periodeAwal, $periodeAkhir, $lingkup, 'pdf'));
    }

    public function csv(
        array $laporan,
        string $periodeAwal,
        string $periodeAkhir,
        string $lingkup,
        ?string $namaToko = null
    ): StreamedResponse {
        $rows = $this->barisCsv($laporan, $periodeAwal, $periodeAkhir, $lingkup, $namaToko);

        return response()->streamDownload(function () use ($rows) {
            $stream = fopen('php://output', 'wb');

            if ($stream === false) {
                throw new RuntimeException('Tidak dapat membuka aliran CSV untuk ditulis.');
            }

            if (fwrite($stream, "\xEF\xBB\xBF") === false) {
                fclose($stream);
                throw new RuntimeException('Tidak dapat menulis BOM pada berkas CSV.');
            }

            foreach ($rows as $row) {
                if (fputcsv($stream, $row, ',', '"', '') === false) {
                    fclose($stream);
                    throw new RuntimeException('Tidak dapat menulis baris laporan ke berkas CSV.');
                }
            }

            fclose($stream);
        }, $this->namaFile($periodeAwal, $periodeAkhir, $lingkup, 'csv'), [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function barisCsv(
        array $laporan,
        string $periodeAwal,
        string $periodeAkhir,
        string $lingkup,
        ?string $namaToko
    ): array {
        $baris = [
            ['Laporan Penjualan'],
            ['Lingkup', $this->cell($namaToko ? 'Toko: ' . $namaToko : $lingkup)],
            ['Periode', format_tanggal($periodeAwal) . ' - ' . format_tanggal($periodeAkhir)],
            [],
            ['Ringkasan'],
            ['Total Transaksi', $laporan['total_transaksi']],
            ['Total Pendapatan', format_rupiah($laporan['total_pendapatan'])],
            [],
            ['Produk Terlaris'],
            ['Produk', 'Jumlah Terjual', 'Pendapatan'],
        ];

        foreach ($laporan['produk_terlaris'] as $produk) {
            $baris[] = [
                $this->cell($produk->nama_produk),
                number_format($produk->jumlah_terjual, 0, ',', '.'),
                format_rupiah($produk->total_pendapatan),
            ];
        }

        $baris[] = [];
        $baris[] = ['Rekap per Penjual'];
        $baris[] = ['Nama Toko', 'Total Transaksi', 'Total Pendapatan'];

        foreach ($laporan['per_penjual'] as $rekap) {
            $baris[] = [
                $this->cell($rekap->nama_toko),
                number_format($rekap->total_transaksi, 0, ',', '.'),
                format_rupiah($rekap->total_pendapatan),
            ];
        }

        return $baris;
    }

    private function cell(string $value): string
    {
        return preg_match('/^[\t\r\n ]*[=+\-@]/u', $value) === 1 ? "'" . $value : $value;
    }

    private function namaFile(string $periodeAwal, string $periodeAkhir, string $lingkup, string $format): string
    {
        $prefix = $lingkup === 'platform' ? 'laporan-platform' : 'laporan-toko';

        return $prefix . '-' . Carbon::parse($periodeAwal)->toDateString()
            . '-' . Carbon::parse($periodeAkhir)->toDateString() . '.' . $format;
    }
}
