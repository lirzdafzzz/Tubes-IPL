<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Http\Requests\LaporanExportRequest;
use App\Http\Requests\LaporanFilterRequest;
use App\Services\LaporanExportService;
use App\Services\LaporanService;

class LaporanController extends Controller
{
    public function index(LaporanFilterRequest $request, LaporanService $laporanService)
    {
        $penjual = $request->user()->penjual()->firstOrFail();
        $filter = $request->validated();
        $periodeAwal = $filter['periode_awal'] ?? null;
        $periodeAkhir = $filter['periode_akhir'] ?? null;
        $laporan = $laporanService->laporanPenjual($penjual->id, $periodeAwal, $periodeAkhir);

        if ($periodeAwal && $periodeAkhir) {
            $laporanService->simpanRiwayat($request->user(), $penjual->id, $periodeAwal, $periodeAkhir, $laporan);
        }

        return view('penjual.laporan.index', compact('laporan', 'penjual', 'periodeAwal', 'periodeAkhir'));
    }

    public function pdf(
        LaporanExportRequest $request,
        LaporanService $laporanService,
        LaporanExportService $exportService
    ) {
        $penjual = $request->user()->penjual()->firstOrFail();
        $filter = $request->validated();
        $laporan = $laporanService->laporanPenjual(
            $penjual->id,
            $filter['periode_awal'],
            $filter['periode_akhir']
        );
        $response = $exportService->pdf(
            $laporan,
            $filter['periode_awal'],
            $filter['periode_akhir'],
            'toko',
            $penjual->nama_toko
        );

        $laporanService->simpanRiwayat(
            $request->user(),
            $penjual->id,
            $filter['periode_awal'],
            $filter['periode_akhir'],
            $laporan,
            'pdf'
        );

        return $response;
    }

    public function csv(
        LaporanExportRequest $request,
        LaporanService $laporanService,
        LaporanExportService $exportService
    ) {
        $penjual = $request->user()->penjual()->firstOrFail();
        $filter = $request->validated();
        $laporan = $laporanService->laporanPenjual(
            $penjual->id,
            $filter['periode_awal'],
            $filter['periode_akhir']
        );

        $laporanService->simpanRiwayat(
            $request->user(),
            $penjual->id,
            $filter['periode_awal'],
            $filter['periode_akhir'],
            $laporan,
            'csv'
        );

        return $exportService->csv(
            $laporan,
            $filter['periode_awal'],
            $filter['periode_akhir'],
            'toko',
            $penjual->nama_toko
        );
    }
}
