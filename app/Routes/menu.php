<?php
declare(strict_types=1);

use App\Controllers\MenuController;

$router->get('/api/menu', [MenuController::class, 'index']);
