<?php
declare(strict_types=1);

namespace App\Models;

class TechStackItem extends BaseModel
{
    protected static string $table = 'tech_stack_items';

    public const CATEGORIES = [
        'Backend',
        'Frontend',
        'Database',
        'Infrastructure',
        'Development Tools',
        'Other',
    ];

    public static function getEnabled(bool $highlightedOnly = false): array
    {
        $sql = "SELECT t.*, m.file_path AS media_file_path
                FROM `tech_stack_items` t
                LEFT JOIN `media` m ON m.id = t.media_id
                WHERE t.is_enabled = 1";
        if ($highlightedOnly) {
            $sql .= " AND t.is_highlighted = 1";
        }
        $sql .= " ORDER BY t.display_order ASC, t.id ASC";
        return static::db()->query($sql)->fetchAll() ?: [];
    }

    public static function getEnabledGrouped(bool $highlightedOnly = false): array
    {
        $grouped = [];
        foreach (self::getEnabled($highlightedOnly) as $item) {
            $cat = (string)($item['category'] ?? 'Other');
            $grouped[$cat][] = $item;
        }
        return $grouped;
    }

    public static function allOrdered(): array
    {
        $sql = "SELECT t.*, m.file_path AS media_file_path
                FROM `tech_stack_items` t
                LEFT JOIN `media` m ON m.id = t.media_id
                ORDER BY t.display_order ASC, t.id ASC";
        return static::db()->query($sql)->fetchAll() ?: [];
    }

    public static function createItem(array $data): int
    {
        $name = trim((string)$data['name']);
        $baseSlug = slugify((string)($data['slug'] ?? '') ?: $name);
        $slug = self::uniqueSlug($baseSlug);
        $category = in_array($data['category'] ?? 'Backend', self::CATEGORIES, true)
            ? (string)$data['category']
            : 'Other';
        $order = isset($data['display_order']) && $data['display_order'] !== ''
            ? (int)$data['display_order']
            : self::nextOrder();

        $sql = "INSERT INTO `tech_stack_items`
                    (`name`, `slug`, `category`, `description`, `official_url`, `icon_key`, `media_id`, `icon_url`, `is_highlighted`, `is_enabled`, `display_order`)
                VALUES
                    (:name, :slug, :category, :description, :official_url, :icon_key, :media_id, :icon_url, :is_highlighted, :is_enabled, :display_order)";
        $stmt = static::db()->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':slug' => $slug,
            ':category' => $category,
            ':description' => trim((string)($data['description'] ?? '')) ?: null,
            ':official_url' => self::cleanUrl((string)($data['official_url'] ?? '')),
            ':icon_key' => trim((string)($data['icon_key'] ?? 'generic')) ?: 'generic',
            ':media_id' => !empty($data['media_id']) ? (int)$data['media_id'] : null,
            ':icon_url' => trim((string)($data['icon_url'] ?? '')) ?: null,
            ':is_highlighted' => !empty($data['is_highlighted']) ? 1 : 0,
            ':is_enabled' => isset($data['is_enabled']) ? (int)(bool)$data['is_enabled'] : 1,
            ':display_order' => $order,
        ]);

        return (int)static::db()->lastInsertId();
    }

    public static function updateItem(int $id, array $data): bool
    {
        $existing = self::find($id);
        if (!$existing) {
            return false;
        }
        $name = trim((string)($data['name'] ?? $existing['name']));
        $category = in_array($data['category'] ?? $existing['category'], self::CATEGORIES, true)
            ? (string)($data['category'] ?? $existing['category'])
            : 'Other';

        $sql = "UPDATE `tech_stack_items` SET
                    `name` = :name,
                    `category` = :category,
                    `description` = :description,
                    `official_url` = :official_url,
                    `icon_key` = :icon_key,
                    `media_id` = :media_id,
                    `icon_url` = :icon_url,
                    `is_highlighted` = :is_highlighted,
                    `is_enabled` = :is_enabled,
                    `display_order` = :display_order
                WHERE `id` = :id";
        $stmt = static::db()->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':category' => $category,
            ':description' => trim((string)($data['description'] ?? '')) ?: null,
            ':official_url' => self::cleanUrl((string)($data['official_url'] ?? '')),
            ':icon_key' => trim((string)($data['icon_key'] ?? 'generic')) ?: 'generic',
            ':media_id' => !empty($data['media_id']) ? (int)$data['media_id'] : null,
            ':icon_url' => trim((string)($data['icon_url'] ?? '')) ?: null,
            ':is_highlighted' => !empty($data['is_highlighted']) ? 1 : 0,
            ':is_enabled' => isset($data['is_enabled']) ? (int)(bool)$data['is_enabled'] : 0,
            ':display_order' => (int)($data['display_order'] ?? $existing['display_order']),
        ]);
    }

    public static function toggleEnabled(int $id): bool
    {
        $stmt = static::db()->prepare(
            "UPDATE `tech_stack_items` SET `is_enabled` = IF(`is_enabled` = 1, 0, 1) WHERE `id` = :id"
        );
        return $stmt->execute([':id' => $id]);
    }

    public static function toggleHighlighted(int $id): bool
    {
        $stmt = static::db()->prepare(
            "UPDATE `tech_stack_items` SET `is_highlighted` = IF(`is_highlighted` = 1, 0, 1) WHERE `id` = :id"
        );
        return $stmt->execute([':id' => $id]);
    }

    public static function move(int $id, string $direction): bool
    {
        $items = self::allOrdered();
        $ids = array_map(static fn(array $r): int => (int)$r['id'], $items);
        $index = array_search($id, $ids, true);
        if ($index === false) {
            return false;
        }
        $swapIndex = ($direction === 'up') ? $index - 1 : $index + 1;
        if ($swapIndex < 0 || $swapIndex >= count($ids)) {
            return false;
        }
        [$ids[$index], $ids[$swapIndex]] = [$ids[$swapIndex], $ids[$index]];
        return self::reorder($ids);
    }

    public static function reorder(array $orderedIds): bool
    {
        $pdo = static::db();
        $stmt = $pdo->prepare("UPDATE `tech_stack_items` SET `display_order` = :ord WHERE `id` = :id");
        $pdo->beginTransaction();
        try {
            $ord = 1;
            foreach ($orderedIds as $itemId) {
                $stmt->execute([':ord' => $ord++, ':id' => (int)$itemId]);
            }
            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function nextOrder(): int
    {
        return (int)static::db()->query("SELECT COALESCE(MAX(`display_order`), 0) + 1 FROM `tech_stack_items`")->fetchColumn();
    }

    private static function uniqueSlug(string $base): string
    {
        $slug = $base;
        $i = 2;
        $stmt = static::db()->prepare("SELECT COUNT(*) FROM `tech_stack_items` WHERE `slug` = :s");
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
        if ($url === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $url) !== 1) {
            return null;
        }
        return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
    }
}
