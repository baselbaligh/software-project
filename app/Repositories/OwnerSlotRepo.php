<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

class OwnerSlotRepo
{
    public function getBookedDetails(int $facilityId, string $date): array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT bs.slot_hour, b.reference, u.name AS customer_name
             FROM booking_slots bs
             INNER JOIN bookings b ON b.id = bs.booking_id
             INNER JOIN users u ON u.id = b.user_id
             WHERE bs.facility_id = ? AND bs.slot_date = ? AND b.status = 'Confirmed'"
        );
        $stmt->execute([$facilityId, $date]);
        $map = [];
        foreach ($stmt->fetchAll() as $r) {
            $map[(int) $r['slot_hour']] = [
                'bookingReference' => $r['reference'],
                'customerName'     => $r['customer_name'],
            ];
        }
        return $map;
    }

    public function isBooked(int $facilityId, string $date, int $hour): bool
    {
        $stmt = Database::pdo()->prepare(
            "SELECT 1 FROM booking_slots bs
             INNER JOIN bookings b ON b.id = bs.booking_id
             WHERE bs.facility_id = ? AND bs.slot_date = ? AND bs.slot_hour = ? AND b.status = 'Confirmed'
             LIMIT 1"
        );
        $stmt->execute([$facilityId, $date, $hour]);
        return (bool) $stmt->fetchColumn();
    }

    public function isBlocked(int $facilityId, string $date, int $hour): bool
    {
        $stmt = Database::pdo()->prepare(
            'SELECT 1 FROM blocked_slots WHERE facility_id = ? AND slot_date = ? AND slot_hour = ? LIMIT 1'
        );
        $stmt->execute([$facilityId, $date, $hour]);
        return (bool) $stmt->fetchColumn();
    }

    public function block(int $facilityId, string $date, int $hour): void
    {
        $stmt = Database::pdo()->prepare(
            'INSERT IGNORE INTO blocked_slots (facility_id, slot_date, slot_hour) VALUES (?, ?, ?)'
        );
        $stmt->execute([$facilityId, $date, $hour]);
    }

    public function unblock(int $facilityId, string $date, int $hour): void
    {
        $stmt = Database::pdo()->prepare(
            'DELETE FROM blocked_slots WHERE facility_id = ? AND slot_date = ? AND slot_hour = ?'
        );
        $stmt->execute([$facilityId, $date, $hour]);
    }
}
