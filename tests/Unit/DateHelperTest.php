<?php

namespace Tests\Unit;

use App\Helpers\DateHelper;
use Carbon\Carbon;
use DateTime;
use PHPUnit\Framework\TestCase;

class DateHelperTest extends TestCase
{
    public function test_calculate_age_with_valid_string_date(): void
    {
        $birthDate = '2010-05-15';
        $targetDate = '2025-05-15';

        $age = DateHelper::calculateAge($birthDate, $targetDate);

        $this->assertSame(15, $age);
    }

    public function test_calculate_age_with_carbon_instance(): void
    {
        $birthDate = Carbon::parse('2012-08-10');
        $targetDate = Carbon::parse('2025-08-10');

        $age = DateHelper::calculateAge($birthDate, $targetDate);

        $this->assertSame(13, $age);
    }

    public function test_calculate_age_with_date_time_instance(): void
    {
        $birthDate = new DateTime('2000-01-01');
        $targetDate = new DateTime('2020-01-01');

        $age = DateHelper::calculateAge($birthDate, $targetDate);

        $this->assertSame(20, $age);
    }

    public function test_calculate_age_before_birthday_in_the_same_year(): void
    {
        $birthDate = '2010-12-25';
        $targetDate = '2025-06-01'; // Belum ulang tahun di 2025

        $age = DateHelper::calculateAge($birthDate, $targetDate);

        $this->assertSame(14, $age);
    }

    public function test_calculate_age_after_birthday_in_the_same_year(): void
    {
        $birthDate = '2010-01-01';
        $targetDate = '2025-06-01'; // Sudah ulang tahun di 2025

        $age = DateHelper::calculateAge($birthDate, $targetDate);

        $this->assertSame(15, $age);
    }

    public function test_calculate_age_returns_null_for_null_or_empty(): void
    {
        $this->assertNull(DateHelper::calculateAge(null));
        $this->assertNull(DateHelper::calculateAge(''));
    }

    public function test_calculate_age_returns_null_for_invalid_date(): void
    {
        $this->assertNull(DateHelper::calculateAge('not-a-valid-date'));
    }


    public function test_format_date_with_valid_date(): void
    {
        Carbon::setLocale('id');

        $formatted = DateHelper::formatDate('2010-05-15', 'd F Y');

        $this->assertSame('15 Mei 2010', $formatted);
    }

    public function test_format_date_with_carbon_instance(): void
    {
        Carbon::setLocale('id');

        $formatted = DateHelper::formatDate(Carbon::parse('2010-12-01'), 'd M Y');

        $this->assertSame('01 Des 2010', $formatted);
    }

    public function test_format_date_returns_default_for_null_or_invalid_date(): void
    {
        $this->assertSame('-', DateHelper::formatDate(null));
        $this->assertSame('Belum diatur', DateHelper::formatDate(null, 'd F Y', 'Belum diatur'));
        $this->assertSame('-', DateHelper::formatDate('invalid-date'));
    }
}
