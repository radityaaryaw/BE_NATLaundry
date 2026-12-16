<?php

namespace App\Support;
class Format
{
    public const BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public static function rupiah(mixed $nilai): string
    {
        return 'Rp ' . number_format((float) $nilai, 0, ',', '.');
    }

    public static function angka(mixed $nilai): string
    {
        $nilai = (float) $nilai;

        return rtrim(rtrim(number_format($nilai, 2, ',', '.'), '0'), ',');
    }

    public static function tanggal(?string $nilai): string
    {
        if (! $nilai) {
            return '-';
        }

        $t = new \DateTimeImmutable($nilai);

        return (int) $t->format('j') . ' ' . self::BULAN[(int) $t->format('n')] . ' ' . $t->format('Y');
    }

    public static function bulan(int $bulan): string
    {
        return self::BULAN[$bulan] ?? '-';
    }
}
