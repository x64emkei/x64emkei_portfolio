<?php
declare(strict_types=1);

namespace App\Models;

class Page extends BaseModel
{
    protected static string $table = 'pages';

    public static function allOrdered(): array
    {
        $stmt = static::db()->query(
            "SELECT p.*,
                    (SELECT COUNT(*) FROM `page_sections` s WHERE s.page_id = p.id) AS section_count,
                    (SELECT COUNT(*) FROM `page_sections` s WHERE s.page_id = p.id AND s.is_enabled = 1) AS active_section_count
             FROM `pages` p
             ORDER BY FIELD(p.slug, 'home', 'about', 'work', 'journal', 'contact', 'technojournal'), p.id ASC"
        );
        return $stmt->fetchAll() ?: [];
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = static::db()->prepare("SELECT * FROM `pages` WHERE `slug` = :slug LIMIT 1");
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function updatePage(int $id, array $data): bool
    {
        $sql = "UPDATE `pages` SET
                    `title` = :title,
                    `subtitle` = :subtitle,
                    `seo_title` = :seo_title,
                    `seo_description` = :seo_description,
                    `og_image` = :og_image,
                    `is_published` = :is_published
                WHERE `id` = :id";
        $stmt = static::db()->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':title' => $data['title'] ?? '',
            ':subtitle' => $data['subtitle'] ?? null,
            ':seo_title' => $data['seo_title'] ?: null,
            ':seo_description' => $data['seo_description'] ?: null,
            ':og_image' => $data['og_image'] ?: null,
            ':is_published' => isset($data['is_published']) ? (int)$data['is_published'] : 1,
        ]);
    }
}
