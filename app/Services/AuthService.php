<?php

namespace App\Services;

use App\Core\Session;
use App\Core\Validator;
use App\Repositories\UserRepository;

final class AuthService
{
    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    public function register(string $name, string $email, string $password): array
    {
        $name = trim($name);
        $email = trim(mb_strtolower($email));

        if (!Validator::required($name) || !Validator::minLength($name, 2)) {
            return ['ok' => false, 'message' => 'Nome inválido.'];
        }

        if (!Validator::email($email)) {
            return ['ok' => false, 'message' => 'Email inválido.'];
        }

        if (!Validator::minLength($password, 6)) {
            return ['ok' => false, 'message' => 'A senha deve ter pelo menos 6 caracteres.'];
        }

        if ($this->users->findByEmail($email)) {
            return ['ok' => false, 'message' => 'Este email já está cadastrado.'];
        }

        $hash = password_hash($password, PASSWORD_ARGON2ID);
        $userId = $this->users->create($name, $email, $hash);

        Session::regenerate();
        Session::put('auth_user_id', $userId);

        return ['ok' => true, 'message' => 'Conta criada com sucesso.'];
    }

    public function login(string $email, string $password): array
    {
        $email = trim(mb_strtolower($email));

        if (!Validator::email($email) || !Validator::required($password)) {
            return ['ok' => false, 'message' => 'Credenciais inválidas.'];
        }

        $user = $this->users->findByEmail($email);
        if (!$user || !password_verify($password, (string) $user['password'])) {
            return ['ok' => false, 'message' => 'Email ou senha incorretos.'];
        }

        Session::regenerate();
        Session::put('auth_user_id', (int) $user['id']);

        return ['ok' => true, 'message' => 'Login realizado com sucesso.'];
    }

    public function logout(): void
    {
        Session::destroy();
    }

    public function currentUser(): ?array
    {
        $userId = (int) Session::get('auth_user_id', 0);
        if ($userId <= 0) {
            return null;
        }

        return $this->users->findById($userId);
    }

    public function userId(): ?int
    {
        $userId = (int) Session::get('auth_user_id', 0);

        return $userId > 0 ? $userId : null;
    }
}
