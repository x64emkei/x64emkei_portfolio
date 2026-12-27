<?php
declare(strict_types=1);

namespace App\Models;

use Database\Database;
use PDO;

class ArticleTag extends BaseModel
{
    protected static string $table = 'article_tags';

    public static function allOrdered(): array
    {
        $stmt = Database::getConnection()->query("SELECT * FROM `article_tags` ORDER BY `name` ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::getConnection()->prepare("SELECT * FROM `article_tags` WHERE `slug` = :slug LIMIT 1");
        $stmt->execute([':slug' => $slug]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ?: null;
    }

    public static function allWithPublishedCount(string $publication): array
    {
        $sql = "SELECT t.*, COUNT(DISTINCT a.id) AS article_count
                FROM `article_tags` t
                JOIN `article_tag_pivot` p ON p.tag_id = t.id
                JOIN `articles` a ON a.id = p.article_id
                WHERE a.publication = :pub
                  AND a.status = 'published'
                  AND a.visibility = 'public'
                  AND (a.published_at IS NULL OR a.published_at <= NOW())
                GROUP BY t.id
                ORDER BY t.name ASC";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':pub' => $publication]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function allWithUsageCount(): array
    {
        $sql = "SELECT t.*, COUNT(p.article_id) AS usage_count
                FROM `article_tags` t
                LEFT JOIN `article_tag_pivot` p ON p.tag_id = t.id
                GROUP BY t.id
                ORDER BY t.name ASC";
        return Database::getConnection()->query($sql)->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function findOrCreate(string $name): int
    {
        $name = trim($name);
        $slug = slugify($name);
        $existing = self::findBySlug($slug);
        if ($existing) {
            return (int)$existing['id'];
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO `article_tags` (`name`, `slug`) VALUES (:name, :slug)");
        $stmt->execute([':name' => $name, ':slug' => $slug]);
        return (int)$pdo->lastInsertId();
    }
}
