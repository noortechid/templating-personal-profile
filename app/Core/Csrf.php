<?php

namespace App\Core;

class Csrf
{
    /**
     * Generate atau ambil CSRF token.
     */
    public static function token(): string
    {
        if (empty($_SESSION['_token'])) {
            $_SESSION['_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_token'];
    }

    /**
     * Verifikasi CSRF token.
     */
    public static function verify(?string $token): bool
    {
        if (
            !is_string($token) ||
            empty($_SESSION['_token'])
        ) {
            return false;
        }

        return hash_equals($_SESSION['_token'], $token);
    }

    /**
     * Generate token baru.
     */
    public static function regenerate(): void
    {
        $_SESSION['_token'] = bin2hex(random_bytes(32));
    }
}
