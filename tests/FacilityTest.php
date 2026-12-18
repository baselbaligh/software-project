<?php
declare(strict_types=1);

namespace Tests;

use Tests\Helpers\TestCase;

final class FacilityTest extends TestCase
{
    public function testListsAndFiltersActiveFacilities(): void
    {
        $all = $this->call('GET', '/api/facilities');
        $this->assertSame(200, $all['status']);
        $this->assertCount(4, $all['body']['facilities']);

        $padel = $this->call('GET', '/api/facilities', [], ['sport' => 'Padel']);
        $this->assertCount(1, $padel['body']['facilities']);
        $this->assertSame('Baseline Padel Club', $padel['body']['facilities'][0]['name']);

        $cheap = $this->call('GET', '/api/facilities', [], ['maxPrice' => '300']);
        $this->assertCount(2, $cheap['body']['facilities']);

        $search = $this->call('GET', '/api/facilities', [], ['q' => 'Maadi']);
        $this->assertCount(1, $search['body']['facilities']);
    }

    public function testFacilityDetailReturns404ForInactiveOrMissing(): void
    {
        $detail = $this->call('GET', '/api/facilities/1');
        $this->assertSame(200, $detail['status']);
        $this->assertSame('Greenfield Football Arena', $detail['body']['name']);
        $this->assertNotEmpty($detail['body']['amenities']);

        $missing = $this->call('GET', '/api/facilities/999');
        $this->assertSame(404, $missing['status']);

        $this->pdo()->exec('UPDATE facilities SET is_active = 0 WHERE id = 1');
        $inactive = $this->call('GET', '/api/facilities/1');
        $this->assertSame(404, $inactive['status']);
    }
}
