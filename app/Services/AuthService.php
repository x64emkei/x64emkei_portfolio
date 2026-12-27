<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\ActivityLog;

class AuthService
{
    private const SESSION_USER_KEY = 'admin_user_id';
    private const SESSION_USER_DATA = 'admin_user_data';
    private const SESSION_LAST_ACTIVITY = 'admin_last_activity';
    private const SESSION_AUTH_TIME = 'admin_authenticated_at';
    private const IDLE_TIMEOUT_SECONDS = 7200; // 2 hours
    private const MAX_LIFETIME_SECONDS = 86400; // 24 hours absolute session

    public static function attempt(string $usernameOrEmail, string $password): bool
    {
        $user = User::findByUsernameOrEmail($usernameOrEmail);
        if (!$user || empty($user['is_active'])) {
            return false;
        }

        // Enforce single owner/administrator role
        if (!in_array((string)($user['role'] ?? ''), ['superadmin', 'admin'], true)) {
            return false;
        }

        // Check account temporary lockout
        if (!empty($user['locked_until']) && strtotime((string)$user['locked_until']) > time()) {
            return false;
        }

        if (!password_verify($password, (string)$user['password_hash'])) {
            User::incrementFailedLogins((int)$user['id']);
            return false;
        }

        // Transparently rehash password if cost/algorithm upgraded
        if (password_needs_rehash((string)$user['password_hash'], PASSWORD_DEFAULT)) {
            User::updatePassword((int)$user['id'], $password);
        }

        User::recordSuccessfulLogin((int)$user['id'], client_ip());

        // Session fixation defense
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $now = time();
        $_SESSION[self::SESSION_USER_KEY] = (int)$user['id'];
        $_SESSION[self::SESSION_USER_DATA] = [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        $_SESSION[self::SESSION_LAST_ACTIVITY] = $now;
        $_SESSION[self::SESSION_AUTH_TIME] = $now;

        ActivityLog::record(
            (int)$user['id'],
            'AUTH_LOGIN',
            "Administrator {$user['username']} signed in."
        );

        return true;
    }

    public static function check(): bool
    {
        $userId = $_SESSION[self::SESSION_USER_KEY] ?? null;
        if (!is_int($userId) && !ctype_digit((string)$userId)) {
            return false;
        }

        // Server-side idle & absolute session expiration
        $now = time();
        $lastActivity = (int)($_SESSION[self::SESSION_LAST_ACTIVITY] ?? 0);
        $authTime = (int)($_SESSION[self::SESSION_AUTH_TIME] ?? 0);

        if ($lastActivity > 0 && ($now - $lastActivity) > self::IDLE_TIMEOUT_SECONDS) {
            self::forgetSession();
            return false;
        }
        if ($authTime > 0 && ($now - $authTime) > self::MAX_LIFETIME_SECONDS) {
            self::forgetSession();
            return false;
        }

        try {
            $user = User::find((int)$userId);
        } catch (\Throwable) {
            self::forgetSession();
            return false;
        }

        if ($user === null || empty($user['is_active'])) {
            self::forgetSession();
            return false;
        }

        if (!in_array((string)($user['role'] ?? ''), ['superadmin', 'admin'], true)) {
            self::forgetSession();
            return false;
        }

        $_SESSION[self::SESSION_USER_KEY] = (int)$user['id'];
        $_SESSION[self::SESSION_USER_DATA] = [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        $_SESSION[self::SESSION_LAST_ACTIVITY] = $now;
        if ($authTime === 0) {
            $_SESSION[self::SESSION_AUTH_TIME] = $now;
        }

        return true;
    }

    public static function user(): ?array
    {
        return $_SESSION[self::SESSION_USER_DATA] ?? null;
    }

    public static function id(): ?int
    {
        $id = $_SESSION[self::SESSION_USER_KEY] ?? null;
        return $id !== null ? (int)$id : null;
    }

    public static function isAdmin(): bool
    {
        return self::check();
    }

    public static function logout(): void
    {
        $userId = self::id();
        if ($userId) {
            try {
                ActivityLog::record($userId, 'AUTH_LOGOUT', 'Administrator signed out.');
            } catch (\Throwable) {
                // ignore logging failures on logout
            }
        }

        self::forgetSession();

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function safeRedirectTarget(?string $target, string $fallback = 'admin/dashboard'): string
    {
        if ($target === null) {
            return $fallback;
        }
        $target = trim($target);
        if ($target === '' || !str_starts_with($target, '/') || str_starts_with($target, '//')) {
            return $fallback;
        }
        if (str_contains($target, "\r") || str_contains($target, "\n") || str_contains($target, '\\')) {
            return $fallback;
        }
        return ltrim($target, '/');
    }

    private static function forgetSession(): void
    {
        unset(
            $_SESSION[self::SESSION_USER_KEY],
            $_SESSION[self::SESSION_USER_DATA],
            $_SESSION[self::SESSION_LAST_ACTIVITY],
            $_SESSION[self::SESSION_AUTH_TIME]
        );
    }
}
