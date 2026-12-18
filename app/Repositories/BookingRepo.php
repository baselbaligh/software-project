<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

class BookingRepo
{
    public function insertBooking(PDO $pdo, array $data): int
    {
        $stmt = $pdo->prepare(
            "INSERT INTO bookings
                (reference, user_id, facility_id, booking_date, start_time, hours, total_price, status, payment_method, payment_status)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'Confirmed', ?, ?)"
        );
        $stmt->execute([
            $data['reference'],
            $data['userId'],
            $data['facilityId'],
            $data['date'],
            $data['startTime'] . ':00',
            $data['hours'],
            $data['totalPrice'],
            $data['paymentMethod'],
            $data['paymentStatus'],
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function insertSlots(PDO $pdo, int $bookingId, int $facilityId, string $date, array $hours): void
    {
        $stmt = $pdo->prepare(
            'INSERT INTO booking_slots (booking_id, facility_id, slot_date, slot_hour) VALUES (?, ?, ?, ?)'
        );
        foreach ($hours as $hour) {
            $stmt->execute([$bookingId, $facilityId, $date, $hour]);
        }
    }

    public function updatePaymentStatus(PDO $pdo, int $bookingId, string $status): void
    {
        $stmt = $pdo->prepare('UPDATE bookings SET payment_status = ? WHERE id = ?');
        $stmt->execute([$status, $bookingId]);
    }

    public function findByReferenceAndUser(string $reference, int $userId): ?array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT b.id, b.reference, b.facility_id, f.name AS facility, f.sport,
                    b.booking_date, TIME_FORMAT(b.start_time, '%H:%i') AS start_time,
                    b.hours, b.total_price, b.status, b.payment_method, b.payment_status, b.created_at
             FROM bookings b
             INNER JOIN facilities f ON f.id = b.facility_id
             WHERE b.reference = ? AND b.user_id = ?"
        );
        $stmt->execute([$reference, $userId]);
        $r = $stmt->fetch();
        if (!$r) {
            return null;
        }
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
