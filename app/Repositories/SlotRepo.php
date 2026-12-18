<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

class SlotRepo
{
    /** @return int[] */
    public function getBlockedHours(int $facilityId, string $date): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT slot_hour FROM blocked_slots WHERE facility_id = ? AND slot_date = ?'
        );
        $stmt->execute([$facilityId, $date]);
        return array_map(fn($r) => (int) $r['slot_hour'], $stmt->fetchAll());
    }

    /** @return int[] */
    public function getBookedHours(int $facilityId, string $date): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT slot_hour FROM booking_slots WHERE facility_id = ? AND slot_date = ?'
        );
        $stmt->execute([$facilityId, $date]);
        return array_map(fn($r) => (int) $r['slot_hour'], $stmt->fetchAll());
    }
}
