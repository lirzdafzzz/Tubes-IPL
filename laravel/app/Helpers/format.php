<?php

use Carbon\Carbon;

if (!function_exists('format_rupiah')) {
    /**
     * Format angka menjadi format mata uang Rupiah (contoh: Rp 1.250.000).
     */
    function format_rupiah(float|int|string|null $nominal): string
    {
        $nilai = (float) ($nominal ?? 0);

        return 'Rp ' . number_format($nilai, 0, ',', '.');
    }
}

if (!function_exists('format_tanggal')) {
    /**
     * Format tanggal menjadi format Indonesia singkat (contoh: 04 Des 2026).
     */
    function format_tanggal(Carbon|\DateTimeInterface|string|null $tanggal, string $fallback = '-'): string
    {
        if (empty($tanggal)) {
            return $fallback;
        }

        $bulanIndo = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        try {
            $carbon = $tanggal instanceof Carbon ? $tanggal : Carbon::parse($tanggal);
            $bulan = $bulanIndo[(int) $carbon->format('n')] ?? $carbon->format('M');

            return $carbon->format('d') . ' ' . $bulan . ' ' . $carbon->format('Y');
        } catch (\Throwable $e) {
            return $fallback;
        }
    }
}
