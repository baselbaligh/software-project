<?php
declare(strict_types=1);

namespace App\Services;

use App\Config\Constants;
use App\Core\AppException;
use App\Repositories\FacilityRepo;
use App\Repositories\SlotRepo;
use App\Utils\TimeHelper;

class AvailabilityService
{
    private FacilityRepo $facilities;
    private SlotRepo $slots;

    public function __construct(?FacilityRepo $facilities = null, ?SlotRepo $slots = null)
    {
        $this->facilities = $facilities ?? new FacilityRepo();
        $this->slots = $slots ?? new SlotRepo();
    }

    public function getAvailability(int $facilityId, string $date): array
    {
        $facility = $this->facilities->findById($facilityId);
        if (!$facility || !$facility['isActive']) {
            throw new AppException(404, 'Facility not found');
        }

        if (!TimeHelper::isValidDate($date)) {
            throw new AppException(400, 'Invalid date format. Expected YYYY-MM-DD.');
        }
        if (TimeHelper::isPastDate($date)) {
            throw new AppException(400, 'Cannot check availability for a past date.');
        }

        $blocked = $this->slots->getBlockedHours($facilityId, $date);
        $booked = $this->slots->getBookedHours($facilityId, $date);

        $result = [];
        for ($hour = Constants::OPEN_HOUR; $hour <= Constants::LAST_START_HOUR; $hour++) {
            if (TimeHelper::isPastHour($date, $hour)) {
                $status = 'past';
            } elseif (in_array($hour, $blocked, true)) {
                $status = 'blocked';
            } elseif (in_array($hour, $booked, true)) {
                $status = 'booked';
            } else {
                $status = 'available';
            }

            $result[] = [
                'time'      => TimeHelper::hourToTime($hour),
                'available' => $status === 'available',
                'status'    => $status,
            ];
        }

        return $result;
    }

    /** @return int[] */
    public function validateSelection(int $facilityId, string $date, string $startTime, int $hours): array
    {
        if ($hours < 1 || $hours > Constants::MAX_HOURS) {
            throw new AppException(400, 'Booking duration must be between 1 and 4 hours.');
        }
        if (!TimeHelper::isValidDate($date) || TimeHelper::isPastDate($date)) {
            throw new AppException(400, 'Booking date must be today or later.');
        }

        $startHour = TimeHelper::timeToHour($startTime);
        if ($startHour + $hours > Constants::CLOSE_HOUR) {
            throw new AppException(400, 'Booking must end by 22:00.');
        }

        $availability = $this->getAvailability($facilityId, $date);
        $byTime = [];
        foreach ($availability as $slot) {
            $byTime[$slot['time']] = $slot;
        }

        $selectedHours = [];
        for ($i = 0; $i < $hours; $i++) {
            $h = $startHour + $i;
            $t = TimeHelper::hourToTime($h);
            if (!isset($byTime[$t]) || !$byTime[$t]['available']) {
                throw new AppException(409, 'Those hours are no longer available. Please choose another time.');
            }
            $selectedHours[] = $h;
        }

        return $selectedHours;
    }
}
