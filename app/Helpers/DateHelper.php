<?php

namespace App\Helpers;

use Carbon\Carbon;
use DateTimeInterface;
use Throwable;

class DateHelper
{
    public const DAFTAR_BULAN = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public static function getDaftarBulan(): array
    {
        return self::DAFTAR_BULAN;
    }
    /**
     * Hitung umur dari tanggal lahir.
     *
     * @param string|DateTimeInterface|null $birthDate
     * @param string|DateTimeInterface|null $atDate Tanggal patokan perhitungan (default: hari ini)
     * @return int|null
     */
    public static function calculateAge(string|DateTimeInterface|null $birthDate, string|DateTimeInterface|null $atDate = null): ?int
    {
        if (empty($birthDate)) {
            return null;
        }

        try {
            $parsedBirthDate = $birthDate instanceof DateTimeInterface
                ? Carbon::instance($birthDate)
                : Carbon::parse($birthDate);

            $targetDate = $atDate
                ? ($atDate instanceof DateTimeInterface ? Carbon::instance($atDate) : Carbon::parse($atDate))
                : Carbon::now();

            return (int) $parsedBirthDate->diffInYears($targetDate);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Format umur menjadi string siap tampil (contoh: "15 tahun").
     *
     * @param string|DateTimeInterface|null $birthDate
     * @param string $suffix
     * @param string $default
     * @param string|DateTimeInterface|null $atDate
     * @return string
     */

    /**
     * Format tanggal dengan locale translation (default Bahasa Indonesia).
     *
     * @param string|DateTimeInterface|null $date
     * @param string $format
     * @param string $default
     * @return string
     */
    public static function formatDate(
        string|DateTimeInterface|null $date,
        string $format = 'd F Y',
        string $default = '-'
    ): string {
        if (empty($date)) {
            return $default;
        }

        try {
            $parsedDate = $date instanceof DateTimeInterface
                ? Carbon::instance($date)
                : Carbon::parse($date);

            return $parsedDate->translatedFormat($format);
        } catch (Throwable) {
            return $default;
        }
    }
}
