<?php
declare(strict_types=1);

use App\Controllers\FacilityDetailController;

$router->get('/api/facilities/{id}', [FacilityDetailController::class, 'show']);
$router->get('/api/facilities/{id}/availability', [FacilityDetailController::class, 'availability']);
