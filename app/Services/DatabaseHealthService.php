<?php
declare(strict_types=1);

namespace App\Services;

use Database\Database;
use PDO;

/**
 * Safe Database Readiness & Authentication Availability Checker
 *
 * Returns only non-sensitive boolean/enum status indicators suitable for
 * login telemetry and health checks. Never exposes hostnames, credentials,
 * file paths, table counts, or raw SQL errors to clients.
 */
final class DatabaseHealthService
{
    private const REQUIRED_TABLES = [
        'users',
        'pages',
        'page_sections',
        'articles',
        'site_settings',
    ];

    /**
     * @return array{
     *   db_active: bool,
     *   schema_valid: bool,
     *   accepting_users: bool,
     *   db_state: string,
     *   auth_state: string,
     *   notice: string
     * }
     */
    public static function checkAuthReadiness(): array
    {
        try {
            $pdo = Database::getConnection();
            $pdo->query('SELECT 1');
        } catch (\Throwable) {
            return [
                'db_active' => false,
                'schema_valid' => false,
                'accepting_users' => false,
                'db_state' => 'inactive',
                'auth_state' => 'unavailable',
                'notice' => 'Database service is currently unavailable. Sign-in is temporarily disabled.',
            ];
        }

        try {
            $placeholders = implode(', ', array_fill(0, count(self::REQUIRED_TABLES), '?'));
            $stmt = $pdo->prepare(
                "SELECT COUNT(*) FROM information_schema.TABLES
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ({$placeholders})"
            );
            $stmt->execute(self::REQUIRED_TABLES);
            $foundCount = (int)$stmt->fetchColumn();
            $schemaValid = ($foundCount === count(self::REQUIRED_TABLES));
        } catch (\Throwable) {
            $schemaValid = false;
        }

        if (!$schemaValid) {
            return [
                'db_active' => true,
                'schema_valid' => false,
                'accepting_users' => false,
                'db_state' => 'invalid',
                'auth_state' => 'unavailable',
                'notice' => 'Database is reachable but its schema is incomplete. Sign-in is disabled.',
            ];
        }

        try {
            $stmt = $pdo->query(
                "SELECT COUNT(*) FROM `users`
                 WHERE `is_active` = 1
                   AND `role` IN ('superadmin', 'admin')
                   AND `password_hash` IS NOT NULL
                   AND `password_hash` <> ''"
            );
            $acceptingUsers = ((int)$stmt->fetchColumn()) > 0;
        } catch (\Throwable) {
            $acceptingUsers = false;
        }

        if (!$acceptingUsers) {
            return [
                'db_active' => true,
                'schema_valid' => true,
                'accepting_users' => false,
                'db_state' => 'active',
                'auth_state' => 'closed',
                'notice' => 'Database is active and valid, but no active administrator account is provisioned to accept sign-ins.',
            ];
        }

        return [
            'db_active' => true,
            'schema_valid' => true,
            'accepting_users' => true,
            'db_state' => 'active',
            'auth_state' => 'accepting',
            'notice' => '',
        ];
    }
}
