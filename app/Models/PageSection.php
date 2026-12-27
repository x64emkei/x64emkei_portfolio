<?php
declare(strict_types=1);

namespace App\Models;

class PageSection extends BaseModel
{
    protected static string $table = 'page_sections';

    public static function forPage(int $pageId, bool $publicOnly = false, bool $isAuthenticated = false): array
    {
        $sql = "SELECT s.*, m.file_path AS media_file_path, m.alt_text AS media_alt_text,
                       b.title AS block_title, b.content_markdown AS block_markdown, b.block_type AS block_type
                FROM `page_sections` s
                LEFT JOIN `media` m ON m.id = s.media_id
                LEFT JOIN `reusable_blocks` b ON b.id = s.reusable_block_id AND b.is_active = 1
                WHERE s.page_id = :page_id";

        if ($publicOnly) {
            $sql .= " AND s.is_enabled = 1";
            if ($isAuthenticated) {
                $sql .= " AND s.visibility IN ('public', 'authenticated')";
            } else {
                $sql .= " AND s.visibility = 'public'";
            }
        }

        $sql .= " ORDER BY s.display_order ASC, s.id ASC";
        $stmt = static::db()->prepare($sql);
        $stmt->execute([':page_id' => $pageId]);
        $rows = $stmt->fetchAll() ?: [];

        foreach ($rows as &$row) {
            $decoded = json_decode((string)($row['config_json'] ?? '{}'), true);
            $row['config'] = is_array($decoded) ? $decoded : [];
        }
        return $rows;
    }

    public static function createSection(array $data): int
    {
        $pageId = (int)$data['page_id'];
        $displayOrder = isset($data['display_order'])
            ? (int)$data['display_order']
            : self::nextOrder($pageId);

        $sql = "INSERT INTO `page_sections`
                    (`page_id`, `template_type`, `title`, `subtitle`, `body_markdown`, `media_id`, `image_url`,
                     `reusable_block_id`, `layout_variant`, `config_json`, `display_order`, `is_enabled`, `visibility`)
                VALUES
                    (:page_id, :template_type, :title, :subtitle, :body_markdown, :media_id, :image_url,
                     :reusable_block_id, :layout_variant, :config_json, :display_order, :is_enabled, :visibility)";
        $stmt = static::db()->prepare($sql);
        $configJson = is_array($data['config'] ?? null)
            ? json_encode($data['config'], JSON_UNESCAPED_SLASHES)
            : ($data['config_json'] ?? '{}');

        $stmt->execute([
            ':page_id' => $pageId,
            ':template_type' => (string)$data['template_type'],
            ':title' => trim((string)($data['title'] ?? '')) ?: null,
            ':subtitle' => trim((string)($data['subtitle'] ?? '')) ?: null,
            ':body_markdown' => (string)($data['body_markdown'] ?? ''),
            ':media_id' => !empty($data['media_id']) ? (int)$data['media_id'] : null,
            ':image_url' => trim((string)($data['image_url'] ?? '')) ?: null,
            ':reusable_block_id' => !empty($data['reusable_block_id']) ? (int)$data['reusable_block_id'] : null,
            ':layout_variant' => trim((string)($data['layout_variant'] ?? 'default')) ?: 'default',
            ':config_json' => $configJson,
            ':display_order' => $displayOrder,
            ':is_enabled' => isset($data['is_enabled']) ? (int)$data['is_enabled'] : 1,
            ':visibility' => in_array($data['visibility'] ?? 'public', ['public', 'authenticated', 'hidden'], true)
                ? $data['visibility']
                : 'public',
        ]);

        return (int)static::db()->lastInsertId();
    }

    public static function updateSection(int $id, array $data): bool
    {
        $sql = "UPDATE `page_sections` SET
                    `title` = :title,
                    `subtitle` = :subtitle,
                    `body_markdown` = :body_markdown,
                    `media_id` = :media_id,
                    `image_url` = :image_url,
                    `reusable_block_id` = :reusable_block_id,
                    `layout_variant` = :layout_variant,
                    `config_json` = :config_json,
                    `display_order` = :display_order,
                    `is_enabled` = :is_enabled,
                    `visibility` = :visibility
                WHERE `id` = :id";

        $configJson = is_array($data['config'] ?? null)
            ? json_encode($data['config'], JSON_UNESCAPED_SLASHES)
            : ($data['config_json'] ?? '{}');

        $stmt = static::db()->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':title' => trim((string)($data['title'] ?? '')) ?: null,
            ':subtitle' => trim((string)($data['subtitle'] ?? '')) ?: null,
            ':body_markdown' => (string)($data['body_markdown'] ?? ''),
            ':media_id' => !empty($data['media_id']) ? (int)$data['media_id'] : null,
            ':image_url' => trim((string)($data['image_url'] ?? '')) ?: null,
            ':reusable_block_id' => !empty($data['reusable_block_id']) ? (int)$data['reusable_block_id'] : null,
            ':layout_variant' => trim((string)($data['layout_variant'] ?? 'default')) ?: 'default',
            ':config_json' => $configJson,
            ':display_order' => (int)($data['display_order'] ?? 0),
            ':is_enabled' => isset($data['is_enabled']) ? (int)$data['is_enabled'] : 0,
            ':visibility' => in_array($data['visibility'] ?? 'public', ['public', 'authenticated', 'hidden'], true)
                ? $data['visibility']
                : 'public',
        ]);
    }

    public static function toggleEnabled(int $id): bool
    {
        $stmt = static::db()->prepare(
            "UPDATE `page_sections` SET `is_enabled` = IF(`is_enabled` = 1, 0, 1) WHERE `id` = :id"
        );
        return $stmt->execute([':id' => $id]);
    }

    public static function move(int $id, string $direction): bool
    {
        $current = self::find($id);
        if (!$current) {
            return false;
        }
        $pageId = (int)$current['page_id'];
        $siblings = self::forPage($pageId, false);
        $ids = array_map(static fn(array $r): int => (int)$r['id'], $siblings);
        $index = array_search($id, $ids, true);
        if ($index === false) {
            return false;
        }

        $swapIndex = ($direction === 'up') ? $index - 1 : $index + 1;
        if ($swapIndex < 0 || $swapIndex >= count($ids)) {
            return false;
        }

        [$ids[$index], $ids[$swapIndex]] = [$ids[$swapIndex], $ids[$index]];
        return self::reorder($pageId, $ids);
    }

    public static function reorder(int $pageId, array $orderedIds): bool
    {
        $pdo = static::db();
        $stmt = $pdo->prepare(
            "UPDATE `page_sections` SET `display_order` = :ord WHERE `id` = :id AND `page_id` = :page_id"
        );
        $pdo->beginTransaction();
        try {
            $order = 1;
            foreach ($orderedIds as $secId) {
                $stmt->execute([
                    ':ord' => $order++,
                    ':id' => (int)$secId,
                    ':page_id' => $pageId,
                ]);
            }
            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function nextOrder(int $pageId): int
    {
        $stmt = static::db()->prepare(
            "SELECT COALESCE(MAX(`display_order`), 0) + 1 FROM `page_sections` WHERE `page_id` = :page_id"
        );
        $stmt->execute([':page_id' => $pageId]);
        return (int)$stmt->fetchColumn();
    }
}
