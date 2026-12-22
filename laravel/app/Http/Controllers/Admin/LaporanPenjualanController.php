<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LaporanExportRequest;
use App\Http\Requests\LaporanFilterRequest;
use App\Services\LaporanExportService;
use App\Services\LaporanService;

class LaporanPenjualanController extends Controller
{
    public function index(LaporanFilterRequest $request, LaporanService $laporanService)
    {
        $filter = $request->validated();
        $periodeAwal = $filter['periode_awal'] ?? null;
        $periodeAkhir = $filter['periode_akhir'] ?? null;
        $laporan = $laporanService->laporanAdmin($periodeAwal, $periodeAkhir);

        if ($periodeAwal && $periodeAkhir) {
            $laporanService->simpanRiwayat($request->user(), null, $periodeAwal, $periodeAkhir, $laporan);
        }

        return view('admin.laporan-f6.index', compact('laporan', 'periodeAwal', 'periodeAkhir'));
    }

    public function pdf(
        LaporanExportRequest $request,
        LaporanService $laporanService,
        LaporanExportService $exportService
    ) {
        $filter = $request->validated();
        $laporan = $laporanService->laporanAdmin($filter['periode_awal'], $filter['periode_akhir']);
        $response = $exportService->pdf(
            $laporan,
            $filter['periode_awal'],
            $filter['periode_akhir'],
            'platform'
        );

        $laporanService->simpanRiwayat(
            $request->user(),
            null,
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
        $filter = $request->validated();
        $laporan = $laporanService->laporanAdmin($filter['periode_awal'], $filter['periode_akhir']);

        $laporanService->simpanRiwayat(
            $request->user(),
            null,
            $filter['periode_awal'],
            $filter['periode_akhir'],
            $laporan,
            'csv'
        );

        return $exportService->csv(
            $laporan,
            $filter['periode_awal'],
            $filter['periode_akhir'],
            'platform'
        );
    }
}
