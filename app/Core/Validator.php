<?php

namespace App\Core;

final class Validator
{
    public static function required(?string $value): bool
    {
        return trim((string) $value) !== '';
    }

    public static function email(?string $value): bool
    {
        return filter_var((string) $value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function minLength(?string $value, int $length): bool
    {
        return mb_strlen(trim((string) $value)) >= $length;
    }

    public static function inArray(?string $value, array $allowed): bool
    {
        return in_array((string) $value, $allowed, true);
    }

    public static function positiveNumber($value): bool
    {
        return is_numeric($value) && (float) $value > 0;
    }
}
