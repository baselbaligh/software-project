<?php
declare(strict_types=1);

use App\Controllers\BookingController;
use App\Middleware\RequireLogin;
use App\Middleware\RequireRole;

$router->post('/api/bookings', [BookingController::class, 'store'], [new RequireLogin(), new RequireRole('customer')]);
$router->get('/api/bookings/{reference}', [BookingController::class, 'show'], [new RequireLogin(), new RequireRole('customer')]);
