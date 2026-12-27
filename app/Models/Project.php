<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class Project extends BaseModel
{
    protected static string $table = 'projects';

    public const CATEGORIES = [
        'software-development' => 'Software Development',
        'academic' => 'Academic Projects',
        'technical-experiments' => 'Technical Experiments',
        'systems-infrastructure' => 'Systems & Infrastructure',
        'research-documentation' => 'Research & Documentation',
        'leadership-organizational' => 'Leadership & Organizational',
    ];

    public const STATUSES = [
        'Active',
        'In Development',
        'Completed',
        'Experimental',
        'Archived',
    ];

    public static function getPublished(string $filter = 'all'): array
    {
        $sql = "SELECT p.*, m.file_path AS media_file_path
                FROM `projects` p
                LEFT JOIN `media` m ON m.id = p.media_id
                WHERE p.is_published = 1";
        $params = [];

        if ($filter !== 'all' && $filter !== '') {
            $sql .= " AND (p.filter_tag = :filter OR p.category = :filter2)";
            $params[':filter'] = $filter;
            $params[':filter2'] = $filter;
        }

        $sql .= " ORDER BY p.display_order ASC, p.id DESC";
        $stmt = static::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll() ?: [];
    }

    public static function getFeaturedPublished(int $limit = 6): array
    {
        $stmt = static::db()->prepare(
            "SELECT p.*, m.file_path AS media_file_path
             FROM `projects` p
             LEFT JOIN `media` m ON m.id = p.media_id
             WHERE p.is_published = 1 AND p.is_featured = 1
             ORDER BY p.display_order ASC, p.id DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    public static function getPublishedByIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn(int $id): bool => $id > 0)));
        if (empty($ids)) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT p.*, m.file_path AS media_file_path
                FROM `projects` p
                LEFT JOIN `media` m ON m.id = p.media_id
                WHERE p.is_published = 1 AND p.id IN ({$placeholders})";
        $stmt = static::db()->prepare($sql);
        $stmt->execute($ids);
        $rows = $stmt->fetchAll() ?: [];

        // Preserve requested order
        $byId = [];
        foreach ($rows as $r) {
            $byId[(int)$r['id']] = $r;
        }
        $ordered = [];
        foreach ($ids as $id) {
            if (isset($byId[$id])) {
                $ordered[] = $byId[$id];
            }
        }
        return $ordered;
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = static::db()->prepare(
            "SELECT p.*, m.file_path AS media_file_path
             FROM `projects` p
             LEFT JOIN `media` m ON m.id = p.media_id
             WHERE p.slug = :slug LIMIT 1"
        );
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $sql = "INSERT INTO `projects`
            (`slug`, `code_id`, `category`, `filter_tag`, `title`, `tagline`, `environment`, `performance_metric`,
             `operational_status`, `description`, `features_json`, `code_filename`, `code_snippet`,
             `technologies_json`, `github_url`, `demo_url`, `external_url`, `seo_title`, `seo_description`,
             `featured_image`, `media_id`, `display_order`, `is_featured`, `is_published`)
            VALUES
            (:slug, :code_id, :category, :filter_tag, :title, :tagline, :environment, :performance_metric,
             :operational_status, :description, :features_json, :code_filename, :code_snippet,
             :technologies_json, :github_url, :demo_url, :external_url, :seo_title, :seo_description,
             :featured_image, :media_id, :display_order, :is_featured, :is_published)";

        $stmt = static::db()->prepare($sql);
        $stmt->execute([
            ':slug' => $data['slug'],
            ':code_id' => $data['code_id'] ?? ('PRJ-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4))),
            ':category' => $data['category'] ?? 'software-development',
            ':filter_tag' => $data['filter_tag'] ?? slugify((string)($data['category'] ?? 'software-development')),
            ':title' => $data['title'],
            ':tagline' => $data['tagline'] ?? '',
            ':environment' => $data['environment'] ?? '',
            ':performance_metric' => $data['performance_metric'] ?? '',
            ':operational_status' => $data['operational_status'] ?? 'Active',
            ':description' => $data['description'] ?? '',
            ':features_json' => is_array($data['features_json'] ?? null) ? json_encode($data['features_json']) : ($data['features_json'] ?? '[]'),
            ':code_filename' => $data['code_filename'] ?? '',
            ':code_snippet' => $data['code_snippet'] ?? '',
            ':technologies_json' => is_array($data['technologies_json'] ?? null) ? json_encode($data['technologies_json']) : ($data['technologies_json'] ?? '[]'),
            ':github_url' => $data['github_url'] ?? '',
            ':demo_url' => $data['demo_url'] ?? '',
            ':external_url' => $data['external_url'] ?? null,
            ':seo_title' => !empty($data['seo_title']) ? $data['seo_title'] : null,
            ':seo_description' => !empty($data['seo_description']) ? $data['seo_description'] : null,
            ':featured_image' => $data['featured_image'] ?? '',
            ':media_id' => !empty($data['media_id']) ? (int)$data['media_id'] : null,
            ':display_order' => (int)($data['display_order'] ?? 0),
            ':is_featured' => (int)($data['is_featured'] ?? 0),
            ':is_published' => (int)($data['is_published'] ?? 1),
        ]);

        return (int)static::db()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $sql = "UPDATE `projects` SET
            `slug` = :slug,
            `code_id` = :code_id,
            `category` = :category,
            `filter_tag` = :filter_tag,
            `title` = :title,
            `tagline` = :tagline,
            `environment` = :environment,
            `performance_metric` = :performance_metric,
            `operational_status` = :operational_status,
            `description` = :description,
            `features_json` = :features_json,
            `code_filename` = :code_filename,
            `code_snippet` = :code_snippet,
            `technologies_json` = :technologies_json,
            `github_url` = :github_url,
            `demo_url` = :demo_url,
            `external_url` = :external_url,
            `seo_title` = :seo_title,
            `seo_description` = :seo_description,
            `featured_image` = :featured_image,
            `media_id` = :media_id,
            `display_order` = :display_order,
            `is_featured` = :is_featured,
            `is_published` = :is_published
            WHERE `id` = :id";

        $stmt = static::db()->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':slug' => $data['slug'],
            ':code_id' => $data['code_id'] ?? '',
            ':category' => $data['category'] ?? 'software-development',
            ':filter_tag' => $data['filter_tag'] ?? slugify((string)($data['category'] ?? 'software-development')),
            ':title' => $data['title'],
            ':tagline' => $data['tagline'] ?? '',
            ':environment' => $data['environment'] ?? '',
            ':performance_metric' => $data['performance_metric'] ?? '',
            ':operational_status' => $data['operational_status'] ?? 'Active',
            ':description' => $data['description'] ?? '',
            ':features_json' => is_array($data['features_json'] ?? null) ? json_encode($data['features_json']) : ($data['features_json'] ?? '[]'),
            ':code_filename' => $data['code_filename'] ?? '',
            ':code_snippet' => $data['code_snippet'] ?? '',
            ':technologies_json' => is_array($data['technologies_json'] ?? null) ? json_encode($data['technologies_json']) : ($data['technologies_json'] ?? '[]'),
            ':github_url' => $data['github_url'] ?? '',
            ':demo_url' => $data['demo_url'] ?? '',
            ':external_url' => $data['external_url'] ?? null,
            ':seo_title' => !empty($data['seo_title']) ? $data['seo_title'] : null,
            ':seo_description' => !empty($data['seo_description']) ? $data['seo_description'] : null,
            ':featured_image' => $data['featured_image'] ?? '',
            ':media_id' => !empty($data['media_id']) ? (int)$data['media_id'] : null,
            ':display_order' => (int)($data['display_order'] ?? 0),
            ':is_featured' => (int)($data['is_featured'] ?? 0),
            ':is_published' => (int)($data['is_published'] ?? 1),
        ]);
    }
}
