<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\AppException;
use App\Core\Session;
use App\Core\Validator;
use App\Repositories\UserRepo;
use PDOException;

class AuthService
{
    private UserRepo $users;

    public function __construct(?UserRepo $users = null)
    {
        $this->users = $users ?? new UserRepo();
    }

    public function register(array $input): array
    {
        $clean = Validator::validate($input, [
            'name'     => 'trim|required|string|min:2|max:100',
            'email'    => 'trim|lowercase|required|email',
            'password' => 'required|string|min:6',
            'role'     => 'optional|in:customer,owner',
        ]);

        $role = $clean['role'] ?? 'customer';
        if ($this->users->findByEmail($clean['email']) !== null) {
            throw new AppException(409, 'Email is already registered');
        }

        $hash = password_hash($clean['password'], PASSWORD_BCRYPT, ['cost' => 10]);

        try {
            $user = $this->users->create($clean['name'], $clean['email'], $hash, $role);
        } catch (PDOException $e) {
            if (($e->errorInfo[0] ?? '') === '23000' && (int) ($e->errorInfo[1] ?? 0) === 1062) {
                throw new AppException(409, 'Email is already registered');
            }
            throw $e;
        }

        Session::login($user);
        return $user;
    }

    public function login(array $input): array
    {
        $clean = Validator::validate($input, [
            'email'    => 'trim|lowercase|required|email',
            'password' => 'required|string',
        ]);

        $row = $this->users->findByEmail($clean['email']);
        if (!$row || !password_verify($clean['password'], $row['password_hash'])) {
            throw new AppException(401, 'Invalid email or password');
        }

        $user = [
            'id'    => (int) $row['id'],
            'name'  => $row['name'],
            'email' => $row['email'],
            'role'  => $row['role'],
        ];

        Session::login($user);
        return $user;
    }

    public function logout(): void
    {
        Session::destroy();
    }
}
