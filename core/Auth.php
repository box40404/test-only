<?php

namespace Core;

use App\Models\User;

class Auth
{
    static function login(int $userId, array $userData = []): void
    {
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_data'] = $userData;
    }

    static function logout(): void
    {
        session_destroy();
    }

    static function user(): array
    {
        return $_SESSION['user_data'];
    }

    static function userId(): int
    {
        return $_SESSION['user_id'];
    }

    static function refresh(\PDO $db): void
    {
        $user = new User($db)->find($_SESSION['user_id']);

        $forbidden = ['id', 'password'];
        $userData = array_diff_key($user, array_flip($forbidden));

        self::login($user['id'], $userData);
    }
}