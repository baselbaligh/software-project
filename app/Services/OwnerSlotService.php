<?php
declare(strict_types=1);

namespace App\Services;

use App\Config\Constants;
use App\Core\AppException;
use App\Core\Validator;
use App\Repositories\OwnerFacilityRepo;
use App\Repositories\OwnerSlotRepo;
use App\Utils\TimeHelper;

class OwnerSlotService
{
    private OwnerFacilityRepo $facilities;
    private OwnerSlotRepo $slots;

    public function __construct(?OwnerFacilityRepo $facilities = null, ?OwnerSlotRepo $slots = null)
    {
        $this->facilities = $facilities ?? new OwnerFacilityRepo();
        $this->slots = $slots ?? new OwnerSlotRepo();
    }

    public function getGrid(int $ownerId, int $facilityId, string $date): array
    {
        $facility = $this->facilities->findByIdAndOwner($facilityId, $ownerId);
        if (!$facility) {
            throw new AppException(404, 'Facility not found');
        }
        if (!TimeHelper::isValidDate($date) || TimeHelper::isPastDate($date)) {
            throw new AppException(400, 'Date must be today or later.');
        }

        $bookedDetails = $this->slots->getBookedDetails($facilityId, $date);
        $grid = [];

        for ($hour = Constants::OPEN_HOUR; $hour <= Constants::LAST_START_HOUR; $hour++) {
            $time = TimeHelper::hourToTime($hour);
            if (isset($bookedDetails[$hour])) {
                $grid[] = [
                    'time'             => $time,
                    'status'           => 'booked',
                    'bookingReference' => $bookedDetails[$hour]['bookingReference'],
                    'customerName'     => $bookedDetails[$hour]['customerName'],
                ];
            } elseif (TimeHelper::isPastHour($date, $hour)) {
                $grid[] = ['time' => $time, 'status' => 'past'];
            } elseif ($this->slots->isBlocked($facilityId, $date, $hour)) {
                $grid[] = ['time' => $time, 'status' => 'blocked'];
            } else {
                $grid[] = ['time' => $time, 'status' => 'available'];
            }
        }

        return $grid;
    }

    public function toggle(int $ownerId, array $input): array
    {
        $clean = Validator::validate($input, [
            'facilityId' => 'required|int|min:1',
            'date'       => 'required|date',
            'time'       => 'required|string',
        ]);

        $facility = $this->facilities->findByIdAndOwner($clean['facilityId'], $ownerId);
        if (!$facility) {
            throw new AppException(404, 'Facility not found');
        }
        if (TimeHelper::isPastDate($clean['date'])) {
            throw new AppException(400, 'Date must be today or later.');
        }

        $hour = TimeHelper::timeToHour($clean['time']);

        if ($this->slots->isBooked($clean['facilityId'], $clean['date'], $hour)) {
            throw new AppException(409, 'This hour has a confirmed booking.');
        }

        if ($this->slots->isBlocked($clean['facilityId'], $clean['date'], $hour)) {
            $this->slots->unblock($clean['facilityId'], $clean['date'], $hour);
            return ['time' => $clean['time'], 'status' => 'available'];
        }

        $this->slots->block($clean['facilityId'], $clean['date'], $hour);
        return ['time' => $clean['time'], 'status' => 'blocked'];
    }
}
