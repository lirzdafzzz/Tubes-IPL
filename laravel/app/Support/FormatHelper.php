<?php

namespace App\Support;

use DateTimeInterface;
use Illuminate\Support\Carbon;
use InvalidArgumentException;

final class FormatHelper
{
    public static function rupiah(int|float|string $amount): string
    {
        if (! is_numeric($amount)) {
            throw new InvalidArgumentException('Nominal harus berupa angka.');
        }

        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    public static function tanggal(DateTimeInterface|string $value): string
    {
        return Carbon::parse($value, 'UTC')
            ->setTimezone('Asia/Jakarta')
            ->locale('id')
            ->translatedFormat('d F Y');
    }
}
