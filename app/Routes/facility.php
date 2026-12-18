<?php
declare(strict_types=1);

use App\Controllers\FacilityController;

$router->get('/api/facilities', [FacilityController::class, 'index']);
