<?php
declare(strict_types=1);

namespace App\Models;

use Database\Database;
use PDO;

class ArticleCategory extends BaseModel
{
    protected static string $table = 'article_categories';

    public static function allByPublication(string $publication): array
    {
        $stmt = Database::getConnection()->prepare(
            "SELECT * FROM `article_categories` WHERE `publication` = :pub ORDER BY `display_order` ASC, `name` ASC"
        );
        $stmt->execute([':pub' => $publication]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function findBySlugAndPublication(string $publication, string $slug): ?array
    {
        $stmt = Database::getConnection()->prepare(
            "SELECT * FROM `article_categories` WHERE `publication` = :pub AND `slug` = :slug LIMIT 1"
        );
        $stmt->execute([':pub' => $publication, ':slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function withPublishedCount(string $publication): array
    {
        $sql = "SELECT c.*, COUNT(a.id) AS article_count
                FROM `article_categories` c
                LEFT JOIN `articles` a
                    ON a.category_id = c.id
                   AND a.publication = :pub1
                   AND a.status = 'published'
                   AND a.visibility = 'public'
                   AND (a.published_at IS NULL OR a.published_at <= NOW())
                WHERE c.publication = :pub2
                GROUP BY c.id
                ORDER BY c.display_order ASC, c.name ASC";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':pub1' => $publication, ':pub2' => $publication]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function createCategory(
        string $publication,
        string $name,
        string $description = '',
        int $order = 0
    ): int {
        $name = trim($name);
        $slug = slugify($name);
        $sql = "INSERT INTO `article_categories` (`publication`, `name`, `slug`, `description`, `display_order`)
                VALUES (:pub, :name, :slug, :desc, :ord)";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([
            ':pub' => in_array($publication, ['journal', 'technojournal'], true) ? $publication : 'journal',
            ':name' => $name,
            ':slug' => $slug,
            ':desc' => trim($description) ?: null,
            ':ord' => $order,
        ]);
        return (int)Database::getConnection()->lastInsertId();
    }

    // Backwards-compatible aliases
    public static function allOrdered(): array
    {
        return self::allByPublication('journal');
    }

    public static function findBySlug(string $slug): ?array
    {
        return self::findBySlugAndPublication('journal', $slug);
    }

    public static function withArticleCount(): array
    {
        return self::withPublishedCount('journal');
    }
}
