<?php
declare(strict_types=1);

namespace Tests;

use Tests\Helpers\TestCase;

final class ReservationTest extends TestCase
{
    public function testCustomerSeesOnlyOwnBookingsAndCancelReleasesSlots(): void
    {
        $this->loginAs(2, 'customer', 'Omar Khaled', 'omar@courtly.test');
        $mine = $this->call('GET', '/api/bookings/mine');
        $this->assertSame(200, $mine['status']);
        $this->assertCount(1, $mine['body']['bookings']);
        $bookingId = $mine['body']['bookings'][0]['id'];
        $this->assertSame('Paid', $mine['body']['bookings'][0]['paymentStatus']);

        // Cannot cancel Mariam's booking (id 2)
        $forbidden = $this->call('POST', '/api/bookings/2/cancel');
        $this->assertSame(404, $forbidden['status']);

        // Cancel Omar's paid booking -> Refunded + slots deleted
        $cancelled = $this->call('POST', "/api/bookings/{$bookingId}/cancel");
        $this->assertSame(200, $cancelled['status']);
        $this->assertSame('Cancelled', $cancelled['body']['booking']['status']);
        $this->assertSame('Refunded', $cancelled['body']['booking']['paymentStatus']);

        $slotCount = (int) $this->pdo()->query("SELECT COUNT(*) FROM booking_slots WHERE booking_id = {$bookingId}")->fetchColumn();
        $this->assertSame(0, $slotCount);

        // Second cancel returns 409
        $twice = $this->call('POST', "/api/bookings/{$bookingId}/cancel");
        $this->assertSame(409, $twice['status']);
    }
}
