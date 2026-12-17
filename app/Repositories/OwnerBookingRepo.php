<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

class OwnerBookingRepo
{
    public function findForOwner(int $ownerId, string $status = '', ?int $facilityId = null): array
    {
        $sql = "SELECT b.id, b.reference, b.facility_id, f.name AS facility, f.sport,
                       b.booking_date, TIME_FORMAT(b.start_time, '%H:%i') AS start_time,
                       b.hours, b.total_price, b.status, b.payment_method, b.payment_status,
                       b.created_at, u.name AS customer_name, u.email AS customer_email
                FROM bookings b
                INNER JOIN facilities f ON f.id = b.facility_id
                INNER JOIN users u ON u.id = b.user_id
                WHERE f.owner_id = ?";
        $params = [$ownerId];

        if ($status !== '' && $status !== 'All') {
            $sql .= ' AND b.status = ?';
            $params[] = $status;
        }
        if ($facilityId !== null && $facilityId > 0) {
            $sql .= ' AND b.facility_id = ?';
            $params[] = $facilityId;
        }

        $sql .= ' ORDER BY b.created_at DESC, b.id DESC';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);

        return array_map(fn($r) => [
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
            'customerName'  => $r['customer_name'],
            'customerEmail' => $r['customer_email'],
        ], $stmt->fetchAll());
    }
}
