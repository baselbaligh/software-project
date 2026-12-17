<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\AppException;
use App\Core\Request;

class RequireLogin
{
    public function handle(Request $request): void
    {
        if ($request->user() === null) {
            throw new AppException(401, 'Please log in');
        }
    }
}
