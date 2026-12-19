<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

class UserRepo
{
    public function findByEmail(string $email): ?array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT id, name, email, password_hash, role, created_at FROM users WHERE email = ?'
        );
        $stmt->execute([strtolower(trim($email))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT id, name, email, role, created_at FROM users WHERE id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['id'] = (int) $row['id'];
        return $row;
    }

    public function create(string $name, string $email, string $passwordHash, string $role): array
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$name, strtolower(trim($email)), $passwordHash, $role]);
        $id = (int) $pdo->lastInsertId();

        return [
            'id'    => $id,
            'name'  => $name,
            'email' => strtolower(trim($email)),
            'role'  => $role,
        ];
    }
}
