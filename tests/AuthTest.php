<?php
declare(strict_types=1);

namespace Tests;

use Tests\Helpers\TestCase;

final class AuthTest extends TestCase
{
    public function testRegisterAndDuplicateEmail(): void
    {
        $res = $this->call('POST', '/api/register', [
            'name'     => 'New Player',
            'email'    => 'PLAYER@Courtly.test',
            'password' => 'secret123',
            'role'     => 'customer',
        ]);

        $this->assertSame(201, $res['status']);
        $this->assertSame('player@courtly.test', $res['body']['user']['email']);
        $this->assertArrayNotHasKey('password_hash', $res['body']['user']);

        $me = $this->call('GET', '/api/me');
        $this->assertSame(200, $me['status']);
        $this->assertSame('player@courtly.test', $me['body']['user']['email']);

        $dup = $this->call('POST', '/api/register', [
            'name'     => 'Another Player',
            'email'    => 'player@courtly.test',
            'password' => 'secret123',
        ]);
        $this->assertSame(409, $dup['status']);
    }

    public function testLoginWithSeededCredentialsAndLogout(): void
    {
        $bad = $this->call('POST', '/api/login', [
            'email'    => 'omar@courtly.test',
            'password' => 'wrongpass',
        ]);
        $this->assertSame(401, $bad['status']);

        $ok = $this->call('POST', '/api/login', [
            'email'    => 'omar@courtly.test',
            'password' => 'Pass1234',
        ]);
        $this->assertSame(200, $ok['status']);
        $this->assertSame('customer', $ok['body']['user']['role']);

        $logout = $this->call('POST', '/api/logout');
        $this->assertSame(200, $logout['status']);
        $this->assertTrue($logout['body']['ok']);

        $me = $this->call('GET', '/api/me');
        $this->assertNull($me['body']['user']);
    }
}
