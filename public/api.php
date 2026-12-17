<?php
declare(strict_types=1);

use App\Core\ErrorHandler;
use App\Core\Request;

$router = require dirname(__DIR__) . '/app/bootstrap.php';

try {
    $request = Request::fromGlobals();
    $response = $router->dispatch($request);
    $response->send();
} catch (Throwable $e) {
    ErrorHandler::handle($e);
}
