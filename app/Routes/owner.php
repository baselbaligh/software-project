<?php
declare(strict_types=1);

use App\Controllers\OwnerBookingController;
use App\Controllers\OwnerFacilityController;
use App\Controllers\OwnerSlotController;
use App\Controllers\OwnerStatsController;
use App\Middleware\RequireLogin;
use App\Middleware\RequireRole;

$ownerMw = [new RequireLogin(), new RequireRole('owner')];

$router->get('/api/owner/facilities', [OwnerFacilityController::class, 'index'], $ownerMw);
$router->post('/api/owner/facilities', [OwnerFacilityController::class, 'store'], $ownerMw);
$router->put('/api/owner/facilities/{id}', [OwnerFacilityController::class, 'update'], $ownerMw);
$router->delete('/api/owner/facilities/{id}', [OwnerFacilityController::class, 'destroy'], $ownerMw);

$router->get('/api/owner/facilities/{id}/slots', [OwnerSlotController::class, 'index'], $ownerMw);
$router->post('/api/owner/slots/toggle', [OwnerSlotController::class, 'toggle'], $ownerMw);

$router->get('/api/owner/bookings', [OwnerBookingController::class, 'index'], $ownerMw);
$router->get('/api/owner/stats', [OwnerStatsController::class, 'index'], $ownerMw);
