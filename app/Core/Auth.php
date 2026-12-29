<?php

namespace App\Core;

use PDO;

class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['admin']);
    }

    public static function user(): ?array
    {
        return $_SESSION['admin'] ?? null;
    }

    public static function attempt(
        string $username,
        string $password
    ): bool {
        $db = Database::connect();

        $sql = "
            SELECT id, username, password_hash
            FROM users
            WHERE username = :username
            LIMIT 1
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            'username' => $username,
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            !$user ||
            !password_verify($password, $user['password_hash'])
        ) {
            return false;
        }

        session_regenerate_id(true);

        $_SESSION['admin'] = [
            'id' => $user['id'],
            'username' => $user['username'],
        ];

        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['admin']);

        session_regenerate_id(true);
    }
}
