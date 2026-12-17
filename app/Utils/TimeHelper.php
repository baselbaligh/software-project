<?php
declare(strict_types=1);

namespace App\Utils;

use App\Config\Constants;
use App\Core\AppException;
use DateTimeImmutable;
use DateTimeZone;

class TimeHelper
{
    public static function tz(): DateTimeZone
    {
        return new DateTimeZone($_ENV['APP_TIMEZONE'] ?? 'Africa/Cairo');
    }

    public static function hourToTime(int $hour): string
    {
        return sprintf('%02d:00', $hour);
    }

    public static function timeToHour(string $time): int
    {
        if (!preg_match('/^(0[0-9]|1[0-9]|2[0-3]):00$/', $time)) {
            throw new AppException(400, 'Invalid time format. Expected HH:00 on the hour.');
        }
        $hour = (int) substr($time, 0, 2);
        if ($hour < Constants::OPEN_HOUR || $hour > Constants::LAST_START_HOUR) {
            throw new AppException(400, 'Selected start time is outside opening hours (08:00 to 21:00).');
        }
        return $hour;
    }

    public static function isValidDate(string $date): bool
    {
        $dt = DateTimeImmutable::createFromFormat('Y-m-d', $date, self::tz());
        return $dt !== false && $dt->format('Y-m-d') === $date;
    }

    public static function todayString(): string
    {
        return (new DateTimeImmutable('now', self::tz()))->format('Y-m-d');
    }

    public static function isPastDate(string $date): bool
    {
        return $date < self::todayString();
    }

    public static function isPastHour(string $date, int $hour): bool
    {
        $today = self::todayString();
        if ($date < $today) {
            return true;
        }
        if ($date > $today) {
            return false;
        }
        $nowHour = (int) (new DateTimeImmutable('now', self::tz()))->format('G');
        return $hour <= $nowHour;
    }
}
