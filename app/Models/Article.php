<?php
declare(strict_types=1);

namespace App\Models;

use Database\Database;
use PDO;

class Article extends BaseModel
{
    protected static string $table = 'articles';

    public const PUB_JOURNAL = 'journal';
    public const PUB_TECHNOJOURNAL = 'technojournal';

    public static function getPublishedByPublication(
        string $publication,
        int $limit = 12,
        int $offset = 0,
        ?string $archiveYm = null
    ): array {
        $pdo = Database::getConnection();
        $sql = "SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.username AS author_name
                FROM `articles` a
                LEFT JOIN `article_categories` c ON c.id = a.category_id
                LEFT JOIN `users` u ON u.id = a.author_id
                WHERE a.publication = :pub
                  AND a.status = 'published'
                  AND a.visibility = 'public'
                  AND (a.published_at IS NULL OR a.published_at <= NOW())";

        if ($archiveYm !== null && preg_match('/^\d{4}-\d{2}$/', $archiveYm) === 1) {
            $sql .= " AND DATE_FORMAT(COALESCE(a.published_at, a.created_at), '%Y-%m') = :ym";
        }

        $sql .= " ORDER BY COALESCE(a.published_at, a.created_at) DESC, a.id DESC
                  LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':pub', $publication, PDO::PARAM_STR);
        if ($archiveYm !== null && preg_match('/^\d{4}-\d{2}$/', $archiveYm) === 1) {
            $stmt->bindValue(':ym', $archiveYm, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return self::attachTags($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);
    }

    public static function countPublishedByPublication(string $publication, ?string $archiveYm = null): int
    {
        $pdo = Database::getConnection();
        $sql = "SELECT COUNT(*)
                FROM `articles`
                WHERE `publication` = :pub
                  AND `status` = 'published'
                  AND `visibility` = 'public'
                  AND (`published_at` IS NULL OR `published_at` <= NOW())";
        if ($archiveYm !== null && preg_match('/^\d{4}-\d{2}$/', $archiveYm) === 1) {
            $sql .= " AND DATE_FORMAT(COALESCE(`published_at`, `created_at`), '%Y-%m') = :ym";
        }
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':pub', $publication, PDO::PARAM_STR);
        if ($archiveYm !== null && preg_match('/^\d{4}-\d{2}$/', $archiveYm) === 1) {
            $stmt->bindValue(':ym', $archiveYm, PDO::PARAM_STR);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public static function getFeaturedByPublication(string $publication, int $limit = 1): array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.username AS author_name
                FROM `articles` a
                LEFT JOIN `article_categories` c ON c.id = a.category_id
                LEFT JOIN `users` u ON u.id = a.author_id
                WHERE a.publication = :pub
                  AND a.status = 'published'
                  AND a.visibility = 'public'
                  AND a.is_featured = 1
                  AND (a.published_at IS NULL OR a.published_at <= NOW())
                ORDER BY COALESCE(a.published_at, a.created_at) DESC, a.id DESC
                LIMIT :limit";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':pub', $publication, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return self::attachTags($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);
    }

    public static function findBySlugAndPublication(
        string $publication,
        string $slug,
        bool $allowNonPublic = false
    ): ?array {
        $pdo = Database::getConnection();
        $sql = "SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.username AS author_name
                FROM `articles` a
                LEFT JOIN `article_categories` c ON c.id = a.category_id
                LEFT JOIN `users` u ON u.id = a.author_id
                WHERE a.publication = :pub AND a.slug = :slug";
        if (!$allowNonPublic) {
            $sql .= " AND a.status = 'published'
                      AND a.visibility = 'public'
                      AND (a.published_at IS NULL OR a.published_at <= NOW())";
        }
        $sql .= " LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':pub' => $publication, ':slug' => $slug]);
        $art = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$art) {
            return null;
        }
        $art['tags'] = self::getTagsForArticle((int)$art['id']);
        return $art;
    }

    public static function findWithMeta(int $id): ?array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.username AS author_name
                FROM `articles` a
                LEFT JOIN `article_categories` c ON c.id = a.category_id
                LEFT JOIN `users` u ON u.id = a.author_id
                WHERE a.id = :id LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $art = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$art) {
            return null;
        }
        $art['tags'] = self::getTagsForArticle((int)$art['id']);
        return $art;
    }

    public static function getByCategoryForPublication(
        string $publication,
        int $categoryId,
        int $limit = 12,
        int $offset = 0
    ): array {
        $pdo = Database::getConnection();
        $sql = "SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.username AS author_name
                FROM `articles` a
                LEFT JOIN `article_categories` c ON c.id = a.category_id
                LEFT JOIN `users` u ON u.id = a.author_id
                WHERE a.publication = :pub
                  AND a.category_id = :cat_id
                  AND a.status = 'published'
                  AND a.visibility = 'public'
                  AND (a.published_at IS NULL OR a.published_at <= NOW())
                ORDER BY COALESCE(a.published_at, a.created_at) DESC, a.id DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':pub', $publication, PDO::PARAM_STR);
        $stmt->bindValue(':cat_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return self::attachTags($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);
    }

    public static function countByCategoryForPublication(string $publication, int $categoryId): int
    {
        $stmt = Database::getConnection()->prepare(
            "SELECT COUNT(*) FROM `articles`
             WHERE `publication` = :pub AND `category_id` = :cat_id
               AND `status` = 'published' AND `visibility` = 'public'
               AND (`published_at` IS NULL OR `published_at` <= NOW())"
        );
        $stmt->execute([':pub' => $publication, ':cat_id' => $categoryId]);
        return (int)$stmt->fetchColumn();
    }

    public static function getByTagForPublication(
        string $publication,
        int $tagId,
        int $limit = 12,
        int $offset = 0
    ): array {
        $pdo = Database::getConnection();
        $sql = "SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.username AS author_name
                FROM `articles` a
                JOIN `article_tag_pivot` p ON p.article_id = a.id
                LEFT JOIN `article_categories` c ON c.id = a.category_id
                LEFT JOIN `users` u ON u.id = a.author_id
                WHERE a.publication = :pub
                  AND p.tag_id = :tag_id
                  AND a.status = 'published'
                  AND a.visibility = 'public'
                  AND (a.published_at IS NULL OR a.published_at <= NOW())
                ORDER BY COALESCE(a.published_at, a.created_at) DESC, a.id DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':pub', $publication, PDO::PARAM_STR);
        $stmt->bindValue(':tag_id', $tagId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return self::attachTags($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);
    }

    public static function searchByPublication(string $publication, string $query, int $limit = 20): array
    {
        $pdo = Database::getConnection();
        $term = '%' . $query . '%';
        $sql = "SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.username AS author_name
                FROM `articles` a
                LEFT JOIN `article_categories` c ON c.id = a.category_id
                LEFT JOIN `users` u ON u.id = a.author_id
                WHERE a.publication = :pub
                  AND a.status = 'published'
                  AND a.visibility = 'public'
                  AND (a.published_at IS NULL OR a.published_at <= NOW())
                  AND (a.title LIKE :q1 OR a.excerpt LIKE :q2 OR a.content LIKE :q3)
                ORDER BY COALESCE(a.published_at, a.created_at) DESC, a.id DESC
                LIMIT :limit";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':pub', $publication, PDO::PARAM_STR);
        $stmt->bindValue(':q1', $term, PDO::PARAM_STR);
        $stmt->bindValue(':q2', $term, PDO::PARAM_STR);
        $stmt->bindValue(':q3', $term, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return self::attachTags($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);
    }

    public static function getArchiveMonths(string $publication): array
    {
        $stmt = Database::getConnection()->prepare(
            "SELECT DATE_FORMAT(COALESCE(`published_at`, `created_at`), '%Y-%m') AS ym,
                    DATE_FORMAT(COALESCE(`published_at`, `created_at`), '%M %Y') AS label,
                    COUNT(*) AS article_count
             FROM `articles`
             WHERE `publication` = :pub
               AND `status` = 'published'
               AND `visibility` = 'public'
               AND (`published_at` IS NULL OR `published_at` <= NOW())
             GROUP BY ym, label
             ORDER BY ym DESC"
        );
        $stmt->execute([':pub' => $publication]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function getRelated(string $publication, int $excludeId, ?int $categoryId, int $limit = 3): array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT a.*, c.name AS category_name, c.slug AS category_slug
                FROM `articles` a
                LEFT JOIN `article_categories` c ON c.id = a.category_id
                WHERE a.publication = :pub
                  AND a.id <> :exclude_id
                  AND a.status = 'published'
                  AND a.visibility = 'public'
                  AND (a.published_at IS NULL OR a.published_at <= NOW())
                ORDER BY (a.category_id = :cat_id) DESC, COALESCE(a.published_at, a.created_at) DESC
                LIMIT :limit";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':pub', $publication, PDO::PARAM_STR);
        $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
        $stmt->bindValue(':cat_id', $categoryId ?? 0, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function allForAdmin(?string $publication = null, ?string $status = null, string $search = ''): array
    {
        $pdo = Database::getConnection();
        $where = [];
        $params = [];

        if ($publication !== null && in_array($publication, [self::PUB_JOURNAL, self::PUB_TECHNOJOURNAL], true)) {
            $where[] = 'a.publication = :pub';
            $params[':pub'] = $publication;
        }
        if ($status !== null && in_array($status, ['draft', 'scheduled', 'published', 'archived'], true)) {
            $where[] = 'a.status = :status';
            $params[':status'] = $status;
        }
        if (trim($search) !== '') {
            $where[] = '(a.title LIKE :q1 OR a.slug LIKE :q2)';
            $params[':q1'] = '%' . trim($search) . '%';
            $params[':q2'] = '%' . trim($search) . '%';
        }

        $sql = "SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.username AS author_name
                FROM `articles` a
                LEFT JOIN `article_categories` c ON c.id = a.category_id
                LEFT JOIN `users` u ON u.id = a.author_id";
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY a.updated_at DESC, a.id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return self::attachTags($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);
    }

    public static function countsByPublication(string $publication): array
    {
        $stmt = Database::getConnection()->prepare(
            "SELECT `status`, COUNT(*) AS cnt FROM `articles` WHERE `publication` = :pub GROUP BY `status`"
        );
        $stmt->execute([':pub' => $publication]);
        $map = ['all' => 0, 'published' => 0, 'draft' => 0, 'scheduled' => 0, 'archived' => 0];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $st = (string)$row['status'];
            $cnt = (int)$row['cnt'];
            if (isset($map[$st])) {
                $map[$st] = $cnt;
            }
            $map['all'] += $cnt;
        }
        return $map;
    }

    public static function slugExists(string $slug, string $publication, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM `articles` WHERE `slug` = :slug";
        $params = [':slug' => $slug];
        if ($excludeId !== null) {
            $sql .= " AND `id` <> :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    // Backwards-compatible helpers scoped cleanly to Journal
    public static function getPublished(int $limit = 20, int $offset = 0): array
    {
        return self::getPublishedByPublication(self::PUB_JOURNAL, $limit, $offset);
    }

    public static function countPublished(): int
    {
        return self::countPublishedByPublication(self::PUB_JOURNAL);
    }

    public static function getFeatured(int $limit = 3): array
    {
        return self::getFeaturedByPublication(self::PUB_JOURNAL, $limit);
    }

    public static function findBySlug(string $slug): ?array
    {
        return self::findBySlugAndPublication(self::PUB_JOURNAL, $slug, true);
    }

    private static function attachTags(array $articles): array
    {
        if (empty($articles)) {
            return [];
        }
        $ids = array_values(array_unique(array_map(static fn(array $a): int => (int)$a['id'], $articles)));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $sql = "SELECT p.article_id, t.*
                FROM `article_tags` t
                JOIN `article_tag_pivot` p ON p.tag_id = t.id
                WHERE p.article_id IN ({$placeholders})
                ORDER BY t.name ASC";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($ids);

        $tagsByArticle = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) ?: [] as $row) {
            $artId = (int)$row['article_id'];
            unset($row['article_id']);
            $tagsByArticle[$artId][] = $row;
        }

        foreach ($articles as &$art) {
            $art['tags'] = $tagsByArticle[(int)$art['id']] ?? [];
        }
        return $articles;
    }

    public static function getTagsForArticle(int $articleId): array
    {
        $sql = "SELECT t.*
                FROM `article_tags` t
                JOIN `article_tag_pivot` p ON p.tag_id = t.id
                WHERE p.article_id = :art_id
                ORDER BY t.name ASC";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([':art_id' => $articleId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function syncTags(int $articleId, array $tagIds): void
    {
        $pdo = Database::getConnection();
        $pdo->prepare("DELETE FROM `article_tag_pivot` WHERE `article_id` = :art_id")
            ->execute([':art_id' => $articleId]);

        if (empty($tagIds)) {
            return;
        }
        $ins = $pdo->prepare("INSERT IGNORE INTO `article_tag_pivot` (`article_id`, `tag_id`) VALUES (:art_id, :tag_id)");
        foreach (array_unique(array_map('intval', $tagIds)) as $tid) {
            if ($tid > 0) {
                $ins->execute([':art_id' => $articleId, ':tag_id' => $tid]);
            }
        }
    }
}
