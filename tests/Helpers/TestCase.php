<?php
declare(strict_types=1);

namespace Tests\Helpers;

use App\Core\Database;
use App\Core\ErrorHandler;
use App\Core\Request;
use App\Core\Router;
use App\Core\Session;
use PDO;
use PHPUnit\Framework\TestCase as BaseTestCase;
use Throwable;

abstract class TestCase extends BaseTestCase
{
    protected static ?Router $router = null;

    protected function setUp(): void
    {
        parent::setUp();
        $_ENV['APP_ENV'] = 'test';
        $_SERVER['APP_ENV'] = 'test';

        if (self::$router === null) {
            self::$router = require __DIR__ . '/../../app/bootstrap.php';
        }

        Session::destroy();
        $this->resetDatabase();
    }

    protected function tearDown(): void
    {
        Session::destroy();
        parent::tearDown();
    }

    protected function resetDatabase(): void
    {
        $pdo = Database::pdo();
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        foreach ([
            'booking_slots',
            'blocked_slots',
            'bookings',
            'facility_amenities',
            'amenities',
            'facilities',
            'menu_items',
            'users',
        ] as $table) {
            $pdo->exec("DROP TABLE IF EXISTS `{$table}`");
        }
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

        $root = dirname(__DIR__, 2);
        $this->execSqlFile($root . '/database/schema.sql');
        $this->execSqlFile($root . '/database/seed.sql');
    }

    protected function execSqlFile(string $path): void
    {
        $sql = file_get_contents($path);
        if ($sql === false) {
            $this->fail("Cannot read SQL file: {$path}");
        }
        Database::pdo()->exec($sql);
    }

    protected function pdo(): PDO
    {
        return Database::pdo();
    }

    protected function loginAs(int $id, string $role, string $name = 'Test User', string $email = 'test@courtly.test'): void
    {
        Session::login([
            'id'    => $id,
            'name'  => $name,
            'email' => $email,
            'role'  => $role,
        ]);
    }

    protected function tomorrow(): string
    {
        return date('Y-m-d', strtotime('+1 day'));
    }

    /**
     * Dispatch a request directly through the Router without emitting PHP headers.
     *
     * @return array{status:int, body:array<string,mixed>}
     */
    protected function call(string $method, string $path, array $body = [], array $query = []): array
    {
        $request = new Request($method, $path, $query, $body);
        try {
            $response = self::$router->dispatch($request);
        } catch (Throwable $e) {
            $response = ErrorHandler::toResponse($e);
        }

        return [
            'status' => $response->status,
            'body'   => is_array($response->data) ? $response->data : ['data' => $response->data],
        ];
    }
}
