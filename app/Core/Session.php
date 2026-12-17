<?php
declare(strict_types=1);

namespace App\Core;

class Session
{
    private static array $testStore = [];

    public static function start(): void
    {
        if (($_ENV['APP_ENV'] ?? 'development') === 'test') {
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            $isProd = ($_ENV['APP_ENV'] ?? 'development') === 'production';
            session_set_cookie_params([
                'lifetime' => 86400,
                'path'     => '/',
                'domain'   => '',
                'secure'   => $isProd,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    public static function login(array $user): void
    {
        $safeUser = [
            'id'    => (int) $user['id'],
            'name'  => (string) $user['name'],
            'email' => (string) $user['email'],
            'role'  => (string) $user['role'],
        ];

        if (($_ENV['APP_ENV'] ?? 'development') === 'test') {
            self::$testStore['user'] = $safeUser;
            return;
        }

        self::start();
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['user'] = $safeUser;
    }

    public static function user(): ?array
    {
        if (($_ENV['APP_ENV'] ?? 'development') === 'test') {
            return self::$testStore['user'] ?? null;
        }

        self::start();
        return $_SESSION['user'] ?? null;
    }

    public static function destroy(): void
    {
        if (($_ENV['APP_ENV'] ?? 'development') === 'test') {
            self::$testStore = [];
            return;
        }

        self::start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
