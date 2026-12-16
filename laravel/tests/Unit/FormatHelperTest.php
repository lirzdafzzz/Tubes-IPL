<?php

namespace Tests\Unit;

use App\Support\FormatHelper;
use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use TypeError;

class FormatHelperTest extends TestCase
{
    public function test_rupiah_formats_integer_amount(): void
    {
        $this->assertSame('Rp 12.345', FormatHelper::rupiah(12345));
    }

    /**
     * @dataProvider decimalAmountProvider
     */
    public function test_rupiah_rounds_decimal_amounts_to_whole_rupiah(float $amount, string $expected): void
    {
        $this->assertSame($expected, FormatHelper::rupiah($amount));
    }

    public static function decimalAmountProvider(): array
    {
        return [
            'rounds down' => [12345.49, 'Rp 12.345'],
            'rounds up' => [12345.67, 'Rp 12.346'],
        ];
    }

    public function test_rupiah_accepts_numeric_strings(): void
    {
        $this->assertSame('Rp 12.346', FormatHelper::rupiah('12345.67'));
    }

    public function test_rupiah_rejects_nonnumeric_strings(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Nominal harus berupa angka.');

        FormatHelper::rupiah('bukan-angka');
    }

    public function test_rupiah_rejects_values_outside_the_declared_types(): void
    {
        $this->expectException(TypeError::class);

        FormatHelper::rupiah([]);
    }

    public function test_tanggal_formats_month_name_in_indonesian(): void
    {
        $this->assertSame('05 Februari 2024', FormatHelper::tanggal('2024-02-05'));
    }

    /**
     * @dataProvider timestampProvider
     */
    public function test_tanggal_converts_timestamps_to_jakarta_date(string $timestamp, string $expected): void
    {
        $this->assertSame($expected, FormatHelper::tanggal($timestamp));
    }

    public static function timestampProvider(): array
    {
        return [
            'UTC timestamp crossing Jakarta midnight' => [
                '2024-01-01 18:00:00',
                '02 Januari 2024',
            ],
            'timestamp with explicit offset' => [
                '2024-01-01T23:30:00-05:00',
                '02 Januari 2024',
            ],
        ];
    }

    public function test_tanggal_converts_datetime_immutable_from_its_timezone(): void
    {
        $date = new DateTimeImmutable(
            '2024-01-02 00:30:00',
            new DateTimeZone('Asia/Tokyo')
        );

        $this->assertSame('01 Januari 2024', FormatHelper::tanggal($date));
    }

    public function test_tanggal_does_not_include_time(): void
    {
        $formatted = FormatHelper::tanggal('2024-01-01 18:00:00');

        $this->assertSame('02 Januari 2024', $formatted);
        $this->assertStringNotContainsString(':', $formatted);
    }
}
