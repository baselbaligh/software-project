<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Utils\TimeHelper;
use PDO;

class ReservationRepo
{
    public function findByUser(int $userId, string $status = 'All'): array
    {
        $sql = "SELECT b.id, b.reference, b.facility_id, f.name AS facility, f.sport,
                       b.booking_date, TIME_FORMAT(b.start_time, '%H:%i') AS start_time,
                       b.hours, b.total_price, b.status, b.payment_method, b.payment_status, b.created_at
                FROM bookings b
                INNER JOIN facilities f ON f.id = b.facility_id
                WHERE b.user_id = ?";
        $params = [$userId];

        if ($status === 'Upcoming') {
            $sql .= " AND b.status = 'Confirmed' AND b.booking_date >= ?";
            $params[] = TimeHelper::todayString();
        } elseif ($status === 'Cancelled') {
            $sql .= " AND b.status = 'Cancelled'";
        }

        $sql .= ' ORDER BY b.created_at DESC, b.id DESC';

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return array_map([$this, 'format'], $stmt->fetchAll());
    }

    public function findByIdAndUser(int $id, int $userId): ?array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT b.id, b.reference, b.facility_id, f.name AS facility, f.sport,
                    b.booking_date, TIME_FORMAT(b.start_time, '%H:%i') AS start_time,
                    b.hours, b.total_price, b.status, b.payment_method, b.payment_status, b.created_at
             FROM bookings b
             INNER JOIN facilities f ON f.id = b.facility_id
             WHERE b.id = ? AND b.user_id = ?"
        );
        $stmt->execute([$id, $userId]);
        $row = $stmt->fetch();
        return $row ? $this->format($row) : null;
    }

    public function cancelBooking(PDO $pdo, int $bookingId, string $newPaymentStatus): void
    {
        $stmt = $pdo->prepare(
            "UPDATE bookings SET status = 'Cancelled', payment_status = ? WHERE id = ?"
        );
        $stmt->execute([$newPaymentStatus, $bookingId]);

        $del = $pdo->prepare('DELETE FROM booking_slots WHERE booking_id = ?');
        $del->execute([$bookingId]);
    }

    private function format(array $r): array
    {
        return [
            'id'            => (int) $r['id'],
            'reference'     => $r['reference'],
            'facilityId'    => (int) $r['facility_id'],
            'facility'      => $r['facility'],
            'sport'         => $r['sport'],
            'date'          => $r['booking_date'],
            'time'          => $r['start_time'],
            'hours'         => (int) $r['hours'],
            'price'         => (float) $r['total_price'],
            'status'        => $r['status'],
            'method'        => $r['payment_method'],
            'paymentStatus' => $r['payment_status'],
            'createdAt'     => $r['created_at'],
        ];
    }
}
