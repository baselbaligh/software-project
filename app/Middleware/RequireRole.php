<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\AppException;
use App\Core\Request;

class RequireRole
{
    /** @var string[] */
    private array $roles;

    public function __construct(string ...$roles)
    {
        $this->roles = $roles;
    }

    public function handle(Request $request): void
    {
        $user = $request->user();
        if ($user === null) {
            throw new AppException(401, 'Please log in');
        }
        if (!in_array($user['role'] ?? '', $this->roles, true)) {
            throw new AppException(403, 'You do not have access');
        }
    }
}
