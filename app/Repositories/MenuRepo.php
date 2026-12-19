<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

class MenuRepo
{
    public function findForRole(string $role): array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT id, label, page, parent_id, allowed_role, sort_order
             FROM menu_items
             WHERE allowed_role = 'any' OR allowed_role = ?
             ORDER BY sort_order ASC, id ASC"
        );
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }
}
