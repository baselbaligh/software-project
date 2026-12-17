<?php
declare(strict_types=1);

namespace Tests;

use Tests\Helpers\TestCase;

final class OwnerTest extends TestCase
{
    public function testOwnerCrudSlotsBookingsAndStats(): void
    {
        $this->loginAs(2, 'customer', 'Omar Khaled', 'omar@courtly.test');
        $this->assertSame(403, $this->call('GET', '/api/owner/facilities')['status']);

        $this->loginAs(1, 'owner', 'Courtly Owner', 'owner@courtly.test');

        // Create facility
        $created = $this->call('POST', '/api/owner/facilities', [
            'name'        => 'Zayed Padel Box',
            'sport'       => 'Padel',
            'location'    => 'Sheikh Zayed',
            'price'       => 400,
            'description' => 'Covered courts',
            'amenities'   => ['Lighting', 'Parking'],
        ]);
        $this->assertSame(201, $created['status']);
        $fid = $created['body']['facility']['id'];

        // Update facility
        $updated = $this->call('PUT', "/api/owner/facilities/{$fid}", [
            'name'        => 'Zayed Padel Arena',
            'sport'       => 'Padel',
            'location'    => 'Sheikh Zayed',
            'price'       => 420,
            'description' => 'Updated',
        ]);
        $this->assertSame(200, $updated['status']);
        $this->assertSame(420.0, (float) $updated['body']['facility']['price']);

        // Toggle slot block/unblock
        $date = $this->tomorrow();
        $blk = $this->call('POST', '/api/owner/slots/toggle', [
            'facilityId' => $fid,
            'date'       => $date,
            'time'       => '10:00',
        ]);
        $this->assertSame('blocked', $blk['body']['status']);

        $unblk = $this->call('POST', '/api/owner/slots/toggle', [
            'facilityId' => $fid,
            'date'       => $date,
            'time'       => '10:00',
        ]);
        $this->assertSame('available', $unblk['body']['status']);

        // Owner bookings + stats
        $bookings = $this->call('GET', '/api/owner/bookings');
        $this->assertSame(200, $bookings['status']);
        $this->assertCount(2, $bookings['body']['bookings']);

        $stats = $this->call('GET', '/api/owner/stats');
        $this->assertSame(200, $stats['status']);
        $this->assertSame(2, $stats['body']['totalBookings']);
        $this->assertArrayHasKey('occupancyPercent', $stats['body']);
        $this->assertArrayHasKey('bySport', $stats['body']);

        // Soft deactivate
        $del = $this->call('DELETE', "/api/owner/facilities/{$fid}");
        $this->assertSame(200, $del['status']);
        $publicAfter = $this->call('GET', "/api/facilities/{$fid}");
        $this->assertSame(404, $publicAfter['status']);
    }
}
