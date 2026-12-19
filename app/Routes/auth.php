<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Middleware\RequireLogin;

$router->post('/api/register', [AuthController::class, 'register']);
$router->post('/api/login', [AuthController::class, 'login']);
$router->post('/api/logout', [AuthController::class, 'logout'], [new RequireLogin()]);
$router->get('/api/me', [AuthController::class, 'me']);
