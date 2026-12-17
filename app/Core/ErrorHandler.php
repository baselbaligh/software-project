<?php
declare(strict_types=1);

namespace App\Core;

use Throwable;

class ErrorHandler
{
    public static function toResponse(Throwable $e): Response
    {
        if ($e instanceof AppException) {
            $payload = ['error' => $e->getMessage()];
            if (!empty($e->errors)) {
                $payload['errors'] = $e->errors;
            }
            return Response::json($payload, $e->status);
        }

        error_log('[Courtly Error] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        return Response::json(['error' => 'Internal server error'], 500);
    }

    public static function handle(Throwable $e): void
    {
        self::toResponse($e)->send();
    }
}
