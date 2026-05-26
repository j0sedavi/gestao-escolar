<?php

declare(strict_types=1);

namespace App\Helpers;

final class Auth
{
    public static function login(array $user): void
    {
        Session::put('auth_user', [
            'id' => (int) $user['id'],
            'nome' => $user['nome'],
            'usuario' => $user['usuario'],
            'nivel_acesso' => $user['nivel_acesso'],
        ]);
    }

    public static function user(): ?array
    {
        $user = Session::get('auth_user');
        return is_array($user) ? $user : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function logout(): void
    {
        Session::destroy();
    }
}
