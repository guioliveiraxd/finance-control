<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Services\AuthService;

final class AuthController
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    public function login(array $input): array
    {
        if (!Csrf::verify($input['csrf_token'] ?? null)) {
            return ['ok' => false, 'message' => 'Sessão inválida, recarregue a página.'];
        }

        return $this->auth->login((string) ($input['email'] ?? ''), (string) ($input['password'] ?? ''));
    }

    public function register(array $input): array
    {
        if (!Csrf::verify($input['csrf_token'] ?? null)) {
            return ['ok' => false, 'message' => 'Sessão inválida, recarregue a página.'];
        }

        return $this->auth->register(
            (string) ($input['name'] ?? ''),
            (string) ($input['email'] ?? ''),
            (string) ($input['password'] ?? '')
        );
    }
}
