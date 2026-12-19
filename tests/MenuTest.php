<?php
declare(strict_types=1);

namespace Tests;

use Tests\Helpers\TestCase;

final class MenuTest extends TestCase
{
    public function testGuestCustomerAndOwnerMenus(): void
    {
        $guest = $this->call('GET', '/api/menu');
        $guestPages = array_column($guest['body']['menu'], 'page');
        $this->assertContains('home', $guestPages);
        $this->assertContains('login', $guestPages);
        $this->assertContains('register', $guestPages);
        $this->assertNotContains('my-bookings', $guestPages);
        $this->assertNotContains('owner-dashboard', $guestPages);

        $this->loginAs(2, 'customer', 'Omar Khaled', 'omar@courtly.test');
        $cust = $this->call('GET', '/api/menu');
        $custPages = array_column($cust['body']['menu'], 'page');
        $this->assertContains('my-bookings', $custPages);
        $this->assertNotContains('owner-dashboard', $custPages);
        $this->assertNotContains('login', $custPages);

        $this->loginAs(1, 'owner', 'Courtly Owner', 'owner@courtly.test');
        $owner = $this->call('GET', '/api/menu');
        $ownerPages = array_column($owner['body']['menu'], 'page');
        $this->assertContains('owner-dashboard', $ownerPages);
        $ownerNode = array_values(array_filter($owner['body']['menu'], fn($i) => $i['page'] === 'owner-dashboard'))[0];
        $this->assertCount(5, $ownerNode['children']);
    }
}
