<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\AppException;
use App\Core\Database;
use App\Repositories\ReservationRepo;
use App\Utils\TimeHelper;

class ReservationService
{
    private ReservationRepo $repo;

    public function __construct(?ReservationRepo $repo = null)
    {
        $this->repo = $repo ?? new ReservationRepo();
    }

    public function listMine(int $userId, string $status = 'All'): array
    {
        if ($status === 'Confirmed') {
            $status = 'Upcoming';
        }
        if (!in_array($status, ['All', 'Upcoming', 'Cancelled'], true)) {
            $status = 'All';
        }
        return $this->repo->findByUser($userId, $status);
    }

    public function cancel(int $bookingId, int $userId): array
    {
        $booking = $this->repo->findByIdAndUser($bookingId, $userId);
        if (!$booking) {
            throw new AppException(404, 'Reservation not found');
        }
        if ($booking['status'] !== 'Confirmed') {
            throw new AppException(409, 'Only confirmed reservations can be cancelled');
        }

        $startHour = TimeHelper::timeToHour($booking['time']);
        if (TimeHelper::isPastHour($booking['date'], $startHour)) {
            throw new AppException(400, 'This reservation has already started or passed');
        }

        $newPaymentStatus = $booking['paymentStatus'] === 'Paid' ? 'Refunded' : $booking['paymentStatus'];

        Database::transaction(function ($pdo) use ($bookingId, $newPaymentStatus) {
            $this->repo->cancelBooking($pdo, $bookingId, $newPaymentStatus);
        });

        return $this->repo->findByIdAndUser($bookingId, $userId) ?? $booking;
    }
}
