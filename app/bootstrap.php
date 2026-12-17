<?php
declare(strict_types=1);

use App\Core\ErrorHandler;
use App\Core\Router;
use App\Core\Session;
use Dotenv\Dotenv;

$root = dirname(__DIR__);
require_once $root . '/vendor/autoload.php';

$appEnv = $_ENV['APP_ENV'] ?? getenv('APP_ENV') ?: 'development';
$envFile = $appEnv === 'test' ? '.env.test' : '.env';
if (file_exists($root . '/' . $envFile)) {
    Dotenv::createImmutable($root, $envFile)->safeLoad();
} elseif (file_exists($root . '/.env.example')) {
    Dotenv::createImmutable($root, '.env.example')->safeLoad();
}

$env = $_ENV['APP_ENV'] ?? $appEnv;
date_default_timezone_set($_ENV['APP_TIMEZONE'] ?? 'Africa/Cairo');

if ($env === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}

if (PHP_SAPI !== 'cli') {
    set_exception_handler([ErrorHandler::class, 'handle']);
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

Session::start();

$router = new Router();

// Route load order matters: auth, menu, facilityDetail, facility, reservation, booking, owner
require $root . '/app/Routes/auth.php';
require $root . '/app/Routes/menu.php';
require $root . '/app/Routes/facilityDetail.php';
require $root . '/app/Routes/facility.php';
require $root . '/app/Routes/reservation.php';
require $root . '/app/Routes/booking.php';
require $root . '/app/Routes/owner.php';

return $router;
