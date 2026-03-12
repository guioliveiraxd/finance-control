<?php

namespace App\Middleware;

use App\Core\Session;

final class AuthMiddleware
{
    public static function requireAuth(): void
    {
        $userId = (int) Session::get('auth_user_id', 0);

        if ($userId <= 0) {
            redirect('login.php?error=Faça+login+para+continuar');
        }
    }
}
