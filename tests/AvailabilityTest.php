<?php
declare(strict_types=1);

namespace Tests;

use Tests\Helpers\TestCase;

final class AvailabilityTest extends TestCase
{
    public function testReturns14SlotsAndReflectsBlockedAndBooked(): void
    {
        $date = $this->tomorrow();
        $this->pdo()->prepare('INSERT INTO blocked_slots (facility_id, slot_date, slot_hour) VALUES (1, ?, 10)')->execute([$date]);
        $this->pdo()->prepare(
            "INSERT INTO bookings (reference, user_id, facility_id, booking_date, start_time, hours, total_price, status, payment_method, payment_status)
             VALUES ('CR-900001', 2, 1, ?, '12:00:00', 1, 450, 'Confirmed', 'Card', 'Paid')"
        )->execute([$date]);
        $bid = (int) $this->pdo()->lastInsertId();
        $this->pdo()->prepare('INSERT INTO booking_slots (booking_id, facility_id, slot_date, slot_hour) VALUES (?, 1, ?, 12)')->execute([$bid, $date]);

        $res = $this->call('GET', '/api/facilities/1/availability', [], ['date' => $date]);
        $this->assertSame(200, $res['status']);
        $this->assertCount(14, $res['body']['slots']);

        $byTime = [];
        foreach ($res['body']['slots'] as $s) {
            $byTime[$s['time']] = $s;
        }
        $this->assertSame('blocked', $byTime['10:00']['status']);
        $this->assertFalse($byTime['10:00']['available']);
        $this->assertSame('booked', $byTime['12:00']['status']);
        $this->assertFalse($byTime['12:00']['available']);
        $this->assertSame('available', $byTime['15:00']['status']);
        $this->assertTrue($byTime['15:00']['available']);
    }

    public function testRejectsPastDate(): void
    {
        $res = $this->call('GET', '/api/facilities/1/availability', [], ['date' => '2020-01-01']);
        $this->assertSame(400, $res['status']);
    }
}
