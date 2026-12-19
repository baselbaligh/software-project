<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\AuthService;

class AuthController
{
    public function register(Request $request): Response
    {
        $user = (new AuthService())->register($request->body());
        return Response::json(['user' => $user], 201);
    }

    public function login(Request $request): Response
    {
        $user = (new AuthService())->login($request->body());
        return Response::json(['user' => $user]);
    }

    public function logout(Request $request): Response
    {
        (new AuthService())->logout();
        return Response::json(['ok' => true]);
    }

    public function me(Request $request): Response
    {
        return Response::json(['user' => $request->user()]);
    }
}
