<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Core\AppException;
use App\Utils\TimeHelper;
use PHPUnit\Framework\TestCase;

final class TimeHelperTest extends TestCase
{
    public function testHourConversionAndValidation(): void
    {
        $this->assertSame('08:00', TimeHelper::hourToTime(8));
        $this->assertSame('21:00', TimeHelper::hourToTime(21));
        $this->assertSame(8, TimeHelper::timeToHour('08:00'));
        $this->assertSame(21, TimeHelper::timeToHour('21:00'));
    }

    public function testRejectsOutsideOpeningHours(): void
    {
        $this->expectException(AppException::class);
        TimeHelper::timeToHour('22:00');
    }

    public function testValidatesDateFormat(): void
    {
        $this->assertTrue(TimeHelper::isValidDate('2027-05-15'));
        $this->assertFalse(TimeHelper::isValidDate('2027-02-30'));
        $this->assertFalse(TimeHelper::isValidDate('15-05-2027'));
    }
}
