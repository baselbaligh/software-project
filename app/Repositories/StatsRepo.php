<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

class StatsRepo
{
    public function getOwnerStatsData(int $ownerId, string $today, string $thisMonthStart, string $nextMonthStart, string $lastMonthStart): array
    {
        $pdo = Database::pdo();

        $totalStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM bookings b
             INNER JOIN facilities f ON f.id = b.facility_id
             WHERE f.owner_id = ? AND b.status IN ('Confirmed', 'Cancelled')"
        );
        $totalStmt->execute([$ownerId]);
        $totalBookings = (int) $totalStmt->fetchColumn();

        $cancelStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM bookings b
             INNER JOIN facilities f ON f.id = b.facility_id
             WHERE f.owner_id = ? AND b.status = 'Cancelled' AND b.booking_date >= ? AND b.booking_date < ?"
        );
        $cancelStmt->execute([$ownerId, $thisMonthStart, $nextMonthStart]);
        $cancelledThisMonth = (int) $cancelStmt->fetchColumn();

        $upStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM bookings b
             INNER JOIN facilities f ON f.id = b.facility_id
             WHERE f.owner_id = ? AND b.status = 'Confirmed' AND b.booking_date >= ?"
        );
        $upStmt->execute([$ownerId, $today]);
        $upcoming = (int) $upStmt->fetchColumn();

        $thisStmt = $pdo->prepare(
            "SELECT COUNT(*) AS cnt, COALESCE(SUM(b.total_price), 0) AS rev, COALESCE(SUM(b.hours), 0) AS hrs
             FROM bookings b
             INNER JOIN facilities f ON f.id = b.facility_id
             WHERE f.owner_id = ? AND b.status = 'Confirmed' AND b.booking_date >= ? AND b.booking_date < ?"
        );
        $thisStmt->execute([$ownerId, $thisMonthStart, $nextMonthStart]);
        $thisRow = $thisStmt->fetch();

        $lastStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM bookings b
             INNER JOIN facilities f ON f.id = b.facility_id
             WHERE f.owner_id = ? AND b.status = 'Confirmed' AND b.booking_date >= ? AND b.booking_date < ?"
        );
        $lastStmt->execute([$ownerId, $lastMonthStart, $thisMonthStart]);
        $bookingsLastMonth = (int) $lastStmt->fetchColumn();

        $facStmt = $pdo->prepare('SELECT COUNT(*) FROM facilities WHERE owner_id = ? AND is_active = 1');
        $facStmt->execute([$ownerId]);
        $activeFacilities = (int) $facStmt->fetchColumn();

        $blockedStmt = $pdo->prepare(
            'SELECT COUNT(*) FROM blocked_slots bl
             INNER JOIN facilities f ON f.id = bl.facility_id
             WHERE f.owner_id = ? AND f.is_active = 1 AND bl.slot_date >= ? AND bl.slot_date < ?'
        );
        $blockedStmt->execute([$ownerId, $thisMonthStart, $nextMonthStart]);
        $blockedHoursThisMonth = (int) $blockedStmt->fetchColumn();

        $sportStmt = $pdo->prepare(
            "SELECT f.sport, COUNT(*) AS cnt
             FROM bookings b
             INNER JOIN facilities f ON f.id = b.facility_id
             WHERE f.owner_id = ? AND b.status = 'Confirmed' AND b.booking_date >= ? AND b.booking_date < ?
             GROUP BY f.sport
             ORDER BY cnt DESC, f.sport ASC"
        );
        $sportStmt->execute([$ownerId, $thisMonthStart, $nextMonthStart]);
        $bySportRows = $sportStmt->fetchAll();

        return [
            'totalBookings'         => $totalBookings,
            'cancelledThisMonth'    => $cancelledThisMonth,
            'upcoming'              => $upcoming,
            'bookingsThisMonth'     => (int) $thisRow['cnt'],
            'revenueThisMonth'      => (float) $thisRow['rev'],
            'bookedHoursThisMonth'  => (int) $thisRow['hrs'],
            'bookingsLastMonth'     => $bookingsLastMonth,
            'activeFacilities'      => $activeFacilities,
            'blockedHoursThisMonth' => $blockedHoursThisMonth,
            'bySportRows'           => $bySportRows,
        ];
    }
}
