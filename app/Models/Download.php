<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class Download extends BaseModel
{
    protected static string $table = 'downloads';

    public const CATEGORIES = [
        'Document',
        'Guide',
        'Template',
        'Checklist',
        'Dataset',
        'Archive',
        'Resource',
    ];

    /**
     * Strictly return publicly accessible downloads for a publication.
     * If linked to an article, that article MUST be published, public, and live.
     */
    public static function getPublicByPublication(
        string $publication = Article::PUB_JOURNAL,
        ?string $category = null,
        string $search = ''
    ): array {
        $sql = "SELECT d.*, a.title AS article_title, a.slug AS article_slug, a.publication AS article_publication
                FROM `downloads` d
                LEFT JOIN `articles` a ON a.id = d.article_id
                WHERE d.publication = :pub
                  AND d.is_published = 1
                  AND (
                      d.article_id IS NULL
                      OR (
                          a.id IS NOT NULL
                          AND a.status = 'published'
                          AND a.visibility = 'public'
                          AND (a.published_at IS NULL OR a.published_at <= NOW())
                      )
                  )";
        $params = [':pub' => $publication];

        if ($category !== null && $category !== '') {
            $sql .= ' AND d.category = :cat';
            $params[':cat'] = $category;
        }
        if (trim($search) !== '') {
            $sql .= ' AND (d.title LIKE :q1 OR d.description LIKE :q2 OR d.original_name LIKE :q3)';
            $term = '%' . trim($search) . '%';
            $params[':q1'] = $term;
            $params[':q2'] = $term;
            $params[':q3'] = $term;
        }

        $sql .= ' ORDER BY d.is_featured DESC, d.display_order ASC, d.id DESC';
        $stmt = static::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function forArticle(int $articleId, bool $publicOnly = true): array
    {
        $sql = 'SELECT * FROM `downloads` WHERE `article_id` = :aid';
        if ($publicOnly) {
            $sql .= ' AND `is_published` = 1';
        }
        $sql .= ' ORDER BY `display_order` ASC, `id` ASC';
        $stmt = static::db()->prepare($sql);
        $stmt->execute([':aid' => $articleId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function findPublicAccessible(int $id, string $publication, bool $isAdmin = false): ?array
    {
        $sql = "SELECT d.*, a.status AS article_status, a.visibility AS article_visibility, a.published_at AS article_published_at
                FROM `downloads` d
                LEFT JOIN `articles` a ON a.id = d.article_id
                WHERE d.id = :id AND d.publication = :pub";
        if (!$isAdmin) {
            $sql .= " AND d.is_published = 1
                      AND (
                          d.article_id IS NULL
                          OR (
                              a.id IS NOT NULL
                              AND a.status = 'published'
                              AND a.visibility = 'public'
                              AND (a.published_at IS NULL OR a.published_at <= NOW())
                          )
                      )";
        }
        $sql .= ' LIMIT 1';
        $stmt = static::db()->prepare($sql);
        $stmt->execute([':id' => $id, ':pub' => $publication]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function allForAdmin(?string $publication = null): array
    {
        $sql = "SELECT d.*, a.title AS article_title, a.slug AS article_slug, a.status AS article_status
                FROM `downloads` d
                LEFT JOIN `articles` a ON a.id = d.article_id";
        $params = [];
        if ($publication !== null && in_array($publication, [Article::PUB_JOURNAL, Article::PUB_TECHNOJOURNAL], true)) {
            $sql .= ' WHERE d.publication = :pub';
            $params[':pub'] = $publication;
        }
        $sql .= ' ORDER BY d.display_order ASC, d.id DESC';
        $stmt = static::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function categoriesForPublic(string $publication = Article::PUB_JOURNAL): array
    {
        $sql = "SELECT d.category, COUNT(*) AS cnt
                FROM `downloads` d
                LEFT JOIN `articles` a ON a.id = d.article_id
                WHERE d.publication = :pub
                  AND d.is_published = 1
                  AND (
                      d.article_id IS NULL
                      OR (
                          a.id IS NOT NULL
                          AND a.status = 'published'
                          AND a.visibility = 'public'
                          AND (a.published_at IS NULL OR a.published_at <= NOW())
                      )
                  )
                GROUP BY d.category
                ORDER BY d.category ASC";
        $stmt = static::db()->prepare($sql);
        $stmt->execute([':pub' => $publication]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function createDownload(array $data): int
    {
        $title = trim((string)$data['title']);
        $slug = self::uniqueSlug(slugify((string)($data['slug'] ?? '') ?: $title));

        $sql = "INSERT INTO `downloads`
                    (`publication`, `article_id`, `title`, `slug`, `description`, `category`, `version_label`,
                     `source_type`, `filename`, `original_name`, `mime_type`, `file_size`, `external_url`,
                     `is_featured`, `is_published`, `display_order`, `created_by`)
                VALUES
                    (:publication, :article_id, :title, :slug, :description, :category, :version_label,
                     :source_type, :filename, :original_name, :mime_type, :file_size, :external_url,
                     :is_featured, :is_published, :display_order, :created_by)";
        $stmt = static::db()->prepare($sql);
        $stmt->execute([
            ':publication' => in_array($data['publication'] ?? 'journal', [Article::PUB_JOURNAL, Article::PUB_TECHNOJOURNAL], true)
                ? $data['publication']
                : Article::PUB_JOURNAL,
            ':article_id' => !empty($data['article_id']) ? (int)$data['article_id'] : null,
            ':title' => $title,
            ':slug' => $slug,
            ':description' => trim((string)($data['description'] ?? '')) ?: null,
            ':category' => trim((string)($data['category'] ?? 'Resource')) ?: 'Resource',
            ':version_label' => trim((string)($data['version_label'] ?? '')) ?: null,
            ':source_type' => ($data['source_type'] ?? 'upload') === 'external' ? 'external' : 'upload',
            ':filename' => $data['filename'] ?? null,
            ':original_name' => $data['original_name'] ?? null,
            ':mime_type' => $data['mime_type'] ?? null,
            ':file_size' => (int)($data['file_size'] ?? 0),
            ':external_url' => self::cleanUrl((string)($data['external_url'] ?? '')),
            ':is_featured' => !empty($data['is_featured']) ? 1 : 0,
            ':is_published' => isset($data['is_published']) ? (int)(bool)$data['is_published'] : 1,
            ':display_order' => (int)($data['display_order'] ?? 0),
            ':created_by' => !empty($data['created_by']) ? (int)$data['created_by'] : null,
        ]);
        return (int)static::db()->lastInsertId();
    }

    public static function updateDownload(int $id, array $data): bool
    {
        $existing = self::find($id);
        if (!$existing) {
            return false;
        }

        $sql = "UPDATE `downloads` SET
                    `article_id` = :article_id,
                    `title` = :title,
                    `description` = :description,
                    `category` = :category,
                    `version_label` = :version_label,
                    `source_type` = :source_type,
                    `filename` = :filename,
                    `original_name` = :original_name,
                    `mime_type` = :mime_type,
                    `file_size` = :file_size,
                    `external_url` = :external_url,
                    `is_featured` = :is_featured,
                    `is_published` = :is_published,
                    `display_order` = :display_order
                WHERE `id` = :id";
        $stmt = static::db()->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':article_id' => !empty($data['article_id']) ? (int)$data['article_id'] : null,
            ':title' => trim((string)($data['title'] ?? $existing['title'])),
            ':description' => trim((string)($data['description'] ?? '')) ?: null,
            ':category' => trim((string)($data['category'] ?? $existing['category'])) ?: 'Resource',
            ':version_label' => trim((string)($data['version_label'] ?? '')) ?: null,
            ':source_type' => ($data['source_type'] ?? $existing['source_type']) === 'external' ? 'external' : 'upload',
            ':filename' => $data['filename'] ?? $existing['filename'],
            ':original_name' => $data['original_name'] ?? $existing['original_name'],
            ':mime_type' => $data['mime_type'] ?? $existing['mime_type'],
            ':file_size' => (int)($data['file_size'] ?? $existing['file_size']),
            ':external_url' => self::cleanUrl((string)($data['external_url'] ?? $existing['external_url'] ?? '')),
            ':is_featured' => !empty($data['is_featured']) ? 1 : 0,
            ':is_published' => isset($data['is_published']) ? (int)(bool)$data['is_published'] : 0,
            ':display_order' => (int)($data['display_order'] ?? $existing['display_order']),
        ]);
    }

    public static function togglePublished(int $id): bool
    {
        $stmt = static::db()->prepare(
            'UPDATE `downloads` SET `is_published` = IF(`is_published` = 1, 0, 1) WHERE `id` = :id'
        );
        return $stmt->execute([':id' => $id]);
    }

    public static function incrementCount(int $id): void
    {
        $stmt = static::db()->prepare(
            'UPDATE `downloads` SET `download_count` = `download_count` + 1 WHERE `id` = :id'
        );
        $stmt->execute([':id' => $id]);
    }

    public static function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '—';
        }
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }

    public static function fileExtension(array $item): string
    {
        if (($item['source_type'] ?? 'upload') === 'external') {
            return 'LINK';
        }
        $name = (string)($item['original_name'] ?? $item['filename'] ?? '');
        $ext = strtoupper(pathinfo($name, PATHINFO_EXTENSION));
        return $ext !== '' ? $ext : 'FILE';
    }

    private static function uniqueSlug(string $base): string
    {
        $slug = $base;
        $i = 2;
        $stmt = static::db()->prepare('SELECT COUNT(*) FROM `downloads` WHERE `slug` = :s');
        while (true) {
            $stmt->execute([':s' => $slug]);
            if ((int)$stmt->fetchColumn() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }

    private static function cleanUrl(string $url): ?string
    {
        $url = trim($url);
        if ($url === '' || preg_match('#^https?://#i', $url) !== 1) {
            return null;
        }
        return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
    }
}
