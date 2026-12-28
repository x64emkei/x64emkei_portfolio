<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class Notification extends BaseModel
{
    protected static string $table = 'notifications';

    /**
     * Strictly return public, active, non-expired notifications.
     * Linked publication notifications are joined against `articles` so
     * drafts, scheduled, archived, or private articles can NEVER leak.
     */
    public static function getPublicActive(int $limit = 10): array
    {
        $sql = "SELECT n.id, n.type, n.source_publication, n.article_id, n.label, n.title,
                       n.message, n.link_url, n.link_label, n.published_at, n.expires_at, n.updated_at
                FROM `notifications` n
                LEFT JOIN `articles` a ON a.id = n.article_id
                WHERE n.is_active = 1
                  AND (n.published_at IS NULL OR n.published_at <= NOW())
                  AND (n.expires_at IS NULL OR n.expires_at > NOW())
                  AND (
                      n.article_id IS NULL
                      OR (
                          a.id IS NOT NULL
                          AND a.status = 'published'
                          AND a.visibility = 'public'
                          AND (a.published_at IS NULL OR a.published_at <= NOW())
                      )
                  )
                ORDER BY COALESCE(n.published_at, n.created_at) DESC, n.id DESC
                LIMIT :limit";
        $stmt = static::db()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    public static function allForAdmin(): array
    {
        $sql = "SELECT n.*, a.title AS article_title, a.status AS article_status, a.visibility AS article_visibility,
                       a.slug AS article_slug, a.publication AS article_publication
                FROM `notifications` n
                LEFT JOIN `articles` a ON a.id = n.article_id
                ORDER BY COALESCE(n.published_at, n.created_at) DESC, n.id DESC";
        return static::db()->query($sql)->fetchAll() ?: [];
    }

    public static function findByArticleId(int $articleId): ?array
    {
        $stmt = static::db()->prepare(
            "SELECT * FROM `notifications` WHERE `article_id` = :article_id LIMIT 1"
        );
        $stmt->execute([':article_id' => $articleId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function countActivePublic(): int
    {
        $sql = "SELECT COUNT(*)
                FROM `notifications` n
                LEFT JOIN `articles` a ON a.id = n.article_id
                WHERE n.is_active = 1
                  AND (n.published_at IS NULL OR n.published_at <= NOW())
                  AND (n.expires_at IS NULL OR n.expires_at > NOW())
                  AND (
                      n.article_id IS NULL
                      OR (
                          a.id IS NOT NULL
                          AND a.status = 'published'
                          AND a.visibility = 'public'
                          AND (a.published_at IS NULL OR a.published_at <= NOW())
                      )
                  )";
        return (int)static::db()->query($sql)->fetchColumn();
    }

    public static function createNotification(array $data): int
    {
        $sql = "INSERT INTO `notifications`
                    (`type`, `source_publication`, `article_id`, `label`, `title`, `message`,
                     `link_url`, `link_label`, `is_active`, `published_at`, `expires_at`, `created_by`)
                VALUES
                    (:type, :source_publication, :article_id, :label, :title, :message,
                     :link_url, :link_label, :is_active, :published_at, :expires_at, :created_by)";
        $stmt = static::db()->prepare($sql);
        $stmt->execute([
            ':type' => in_array($data['type'] ?? 'announcement', ['publication', 'announcement'], true)
                ? $data['type']
                : 'announcement',
            ':source_publication' => ($data['source_publication'] ?? 'manual') === 'journal' || ($data['source_publication'] ?? 'manual') === 'technojournal'
                ? 'journal'
                : 'manual',
            ':article_id' => !empty($data['article_id']) ? (int)$data['article_id'] : null,
            ':label' => trim((string)($data['label'] ?? 'ANNOUNCEMENT')) ?: 'ANNOUNCEMENT',
            ':title' => trim((string)$data['title']),
            ':message' => trim((string)$data['message']),
            ':link_url' => trim((string)($data['link_url'] ?? '')) ?: null,
            ':link_label' => trim((string)($data['link_label'] ?? 'Read more')) ?: 'Read more',
            ':is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1,
            ':published_at' => !empty($data['published_at']) ? $data['published_at'] : date('Y-m-d H:i:s'),
            ':expires_at' => !empty($data['expires_at']) ? $data['expires_at'] : null,
            ':created_by' => !empty($data['created_by']) ? (int)$data['created_by'] : null,
        ]);
        return (int)static::db()->lastInsertId();
    }

    public static function updateNotification(int $id, array $data): bool
    {
        $sql = "UPDATE `notifications` SET
                    `label` = :label,
                    `title` = :title,
                    `message` = :message,
                    `link_url` = :link_url,
                    `link_label` = :link_label,
                    `is_active` = :is_active,
                    `published_at` = :published_at,
                    `expires_at` = :expires_at
                WHERE `id` = :id";
        $stmt = static::db()->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':label' => trim((string)($data['label'] ?? 'ANNOUNCEMENT')) ?: 'ANNOUNCEMENT',
            ':title' => trim((string)$data['title']),
            ':message' => trim((string)$data['message']),
            ':link_url' => trim((string)($data['link_url'] ?? '')) ?: null,
            ':link_label' => trim((string)($data['link_label'] ?? 'Read more')) ?: 'Read more',
            ':is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 0,
            ':published_at' => !empty($data['published_at']) ? $data['published_at'] : null,
            ':expires_at' => !empty($data['expires_at']) ? $data['expires_at'] : null,
        ]);
    }
}
