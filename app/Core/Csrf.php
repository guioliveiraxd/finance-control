<?php

namespace App\Core;

final class Csrf
{
    private const KEY = 'csrf_token';

    public static function token(): string
    {
        if (!Session::has(self::KEY)) {
            Session::put(self::KEY, bin2hex(random_bytes(32)));
        }

        return (string) Session::get(self::KEY);
    }

    public static function verify(?string $submittedToken): bool
    {
        $sessionToken = (string) Session::get(self::KEY, '');

        if ($sessionToken === '' || $submittedToken === null) {
            return false;
        }

        return hash_equals($sessionToken, $submittedToken);
    }
}
