<?php

class Auth
{
    public static function start(): void
    {
        session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function requireRole(string ...$roles): void
    {
        if (!self::user()) {
            header('Location: index.php?action=login');
            exit;
        }
        if (!in_array(self::user()['role'], $roles, true)) {
            http_response_code(403);
            exit('403 - Akses ditolak.');
        }
    }

    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf" value="' . self::token() . '">';
    }

    public static function checkCsrf(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(self::token(), (string) ($_POST['csrf'] ?? ''))) {
            http_response_code(403);
            exit('403 - Token tidak valid.');
        }
    }
}