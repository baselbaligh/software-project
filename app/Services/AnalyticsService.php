<?php
declare(strict_types=1);

namespace App\Services;

use App\Config\Constants;
use App\Repositories\StatsRepo;
use App\Utils\TimeHelper;
use DateTimeImmutable;

class AnalyticsService
{
    private StatsRepo $repo;

    public function __construct(?StatsRepo $repo = null)
    {
        $this->repo = $repo ?? new StatsRepo();
    }

    public function getStats(int $ownerId): array
    {
        $now = new DateTimeImmutable('now', TimeHelper::tz());
        $today = $now->format('Y-m-d');
        $thisMonthStart = $now->format('Y-m-01');
        $nextMonthStart = $now->modify('first day of next month')->format('Y-m-d');
        $lastMonthStart = $now->modify('first day of last month')->format('Y-m-d');
        $daysElapsed = (int) $now->format('j');

        $raw = $this->repo->getOwnerStatsData($ownerId, $today, $thisMonthStart, $nextMonthStart, $lastMonthStart);

        $thisMonth = $raw['bookingsThisMonth'];
        $lastMonth = $raw['bookingsLastMonth'];
        $changePercent = $lastMonth > 0
            ? round((($thisMonth - $lastMonth) / $lastMonth) * 100, 1)
            : null;

        $hoursPerDay = Constants::CLOSE_HOUR - Constants::OPEN_HOUR; // 14
        $capacity = ($hoursPerDay * $daysElapsed * $raw['activeFacilities']) - $raw['blockedHoursThisMonth'];
        $occupancyPercent = $capacity > 0
            ? (int) round(($raw['bookedHoursThisMonth'] / $capacity) * 100)
            : 0;

        $bySport = [];
        $popularSport = null;
        if (!empty($raw['bySportRows']) && $thisMonth > 0) {
            $popularSport = $raw['bySportRows'][0]['sport'];
            foreach ($raw['bySportRows'] as $row) {
                $cnt = (int) $row['cnt'];
                $bySport[] = [
                    'sport'    => $row['sport'],
                    'bookings' => $cnt,
                    'percent'  => (int) round(($cnt / $thisMonth) * 100),
                ];
            }
        }

        return [
            'totalBookings'      => $raw['totalBookings'],
            'upcoming'           => $raw['upcoming'],
            'cancelledThisMonth' => $raw['cancelledThisMonth'],
            'bookingsThisMonth'  => $thisMonth,
            'bookingsLastMonth'  => $lastMonth,
            'changePercent'      => $changePercent,
            'revenueThisMonth'   => (float) $raw['revenueThisMonth'],
            'occupancyPercent'   => $occupancyPercent,
            'popularSport'       => $popularSport,
            'bySport'            => $bySport,
        ];
    }
}
