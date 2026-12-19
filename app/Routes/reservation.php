<?php
declare(strict_types=1);

use App\Controllers\ReservationController;
use App\Middleware\RequireLogin;
use App\Middleware\RequireRole;

$router->get('/api/bookings/mine', [ReservationController::class, 'mine'], [new RequireLogin(), new RequireRole('customer')]);
$router->post('/api/bookings/{id}/cancel', [ReservationController::class, 'cancel'], [new RequireLogin(), new RequireRole('customer')]);
