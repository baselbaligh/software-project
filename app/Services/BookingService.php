<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\AppException;
use App\Core\Database;
use App\Core\Validator;
use App\Repositories\BookingRepo;
use App\Repositories\FacilityRepo;
use App\Utils\Reference;
use PDOException;
use Throwable;

class BookingService
{
    private AvailabilityService $availability;
    private FacilityRepo $facilities;
    private BookingRepo $bookings;
    private PaymentService $payments;

    public function __construct(
        ?AvailabilityService $availability = null,
        ?FacilityRepo $facilities = null,
        ?BookingRepo $bookings = null,
        ?PaymentService $payments = null
    ) {
        $this->availability = $availability ?? new AvailabilityService();
        $this->facilities   = $facilities ?? new FacilityRepo();
        $this->bookings     = $bookings ?? new BookingRepo();
        $this->payments     = $payments ?? new PaymentService();
    }

    public function create(int $userId, array $input): array
    {
        $clean = Validator::validate($input, [
            'facilityId'    => 'required|int|min:1',
            'date'          => 'required|date',
            'startTime'     => 'required|string',
            'hours'         => 'required|int|between:1,4',
            'paymentMethod' => 'required|in:Card,Pay at venue',
        ]);

        $hoursList = $this->availability->validateSelection(
            $clean['facilityId'],
            $clean['date'],
            $clean['startTime'],
            $clean['hours']
        );

        $facility = $this->facilities->findById($clean['facilityId']);
        if (!$facility || !$facility['isActive']) {
            throw new AppException(404, 'Facility not found');
        }

        $totalPrice = (float) $facility['price'] * $clean['hours'];
        $initialPaymentStatus = 'Unpaid';

        $reference = Database::transaction(function ($pdo) use ($userId, $clean, $hoursList, $totalPrice, $initialPaymentStatus) {
            $bookingId = null;
            $ref = '';
            for ($attempt = 0; $attempt < 5; $attempt++) {
                $ref = Reference::generate();
                try {
                    $bookingId = $this->bookings->insertBooking($pdo, [
                        'reference'     => $ref,
                        'userId'        => $userId,
                        'facilityId'    => $clean['facilityId'],
                        'date'          => $clean['date'],
                        'startTime'     => $clean['startTime'],
                        'hours'         => $clean['hours'],
                        'totalPrice'    => $totalPrice,
                        'paymentMethod' => $clean['paymentMethod'],
                        'paymentStatus' => $initialPaymentStatus,
                    ]);
                    break;
                } catch (PDOException $e) {
                    $msg = $e->getMessage();
                    if ((int) ($e->errorInfo[1] ?? 0) === 1062 && str_contains($msg, 'uq_booking_reference')) {
                        continue;
                    }
                    throw $e;
                }
            }

            if ($bookingId === null) {
                throw new AppException(500, 'Could not generate a unique booking reference');
            }

            try {
                $this->bookings->insertSlots($pdo, $bookingId, $clean['facilityId'], $clean['date'], $hoursList);
            } catch (PDOException $e) {
                if ((int) ($e->errorInfo[1] ?? 0) === 1062 && str_contains($e->getMessage(), 'uq_slot')) {
                    throw new AppException(409, 'Those hours are no longer available. Please choose another time.');
                }
                throw $e;
            }

            try {
                $paymentResult = $this->payments->pay($clean['paymentMethod'], $totalPrice);
            } catch (Throwable $e) {
                throw new AppException(402, 'Payment failed');
            }

            $this->bookings->updatePaymentStatus($pdo, $bookingId, $paymentResult['status']);
            return $ref;
        });

        $created = $this->bookings->findByReferenceAndUser($reference, $userId);
        if (!$created) {
            throw new AppException(500, 'Booking could not be loaded');
        }
        return $created;
    }

    public function getByReference(string $reference, int $userId): array
    {
        $booking = $this->bookings->findByReferenceAndUser($reference, $userId);
        if (!$booking) {
            throw new AppException(404, 'Booking not found');
        }
        return $booking;
    }
}
