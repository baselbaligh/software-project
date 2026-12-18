<?php
declare(strict_types=1);

namespace Tests;

use Tests\Helpers\TestCase;

final class BookingTest extends TestCase
{
    public function testRequiresCustomerAuth(): void
    {
        $date = $this->tomorrow();
        $unauth = $this->call('POST', '/api/bookings', [
            'facilityId'    => 1,
            'date'          => $date,
            'startTime'     => '10:00',
            'hours'         => 2,
            'paymentMethod' => 'Card',
        ]);
        $this->assertSame(401, $unauth['status']);

        $this->loginAs(1, 'owner', 'Courtly Owner', 'owner@courtly.test');
        $ownerTry = $this->call('POST', '/api/bookings', [
            'facilityId'    => 1,
            'date'          => $date,
            'startTime'     => '10:00',
            'hours'         => 2,
            'paymentMethod' => 'Card',
        ]);
        $this->assertSame(403, $ownerTry['status']);
    }

    public function testComputesPriceServerSideAndPreventsDoubleBooking(): void
    {
        $date = $this->tomorrow();
        $this->loginAs(2, 'customer', 'Omar Khaled', 'omar@courtly.test');

        $res = $this->call('POST', '/api/bookings', [
            'facilityId'    => 1,
            'date'          => $date,
            'startTime'     => '10:00',
            'hours'         => 2,
            'paymentMethod' => 'Card',
            'totalPrice'    => 1, // ignored server-side
            'price'         => 1, // ignored server-side
        ]);

        $this->assertSame(201, $res['status']);
        $booking = $res['body']['booking'];
        $this->assertSame(900.0, (float) $booking['price']);
        $this->assertSame('Paid', $booking['paymentStatus']);
        $this->assertStringStartsWith('CR-', $booking['reference']);

        $conflict = $this->call('POST', '/api/bookings', [
            'facilityId'    => 1,
            'date'          => $date,
            'startTime'     => '11:00',
            'hours'         => 2,
            'paymentMethod' => 'Pay at venue',
        ]);
        $this->assertSame(409, $conflict['status']);
    }

    public function testPayAtVenueSetsUnpaidAndRejectsAfterClose(): void
    {
        $date = $this->tomorrow();
        $this->loginAs(2, 'customer', 'Omar Khaled', 'omar@courtly.test');

        $res = $this->call('POST', '/api/bookings', [
            'facilityId'    => 2,
            'date'          => $date,
            'startTime'     => '14:00',
            'hours'         => 1,
            'paymentMethod' => 'Pay at venue',
        ]);
        $this->assertSame(201, $res['status']);
        $this->assertSame('Unpaid', $res['body']['booking']['paymentStatus']);

        $late = $this->call('POST', '/api/bookings', [
            'facilityId'    => 2,
            'date'          => $date,
            'startTime'     => '20:00',
            'hours'         => 3,
            'paymentMethod' => 'Card',
        ]);
        $this->assertSame(400, $late['status']);
    }
}
