<?php
declare(strict_types=1);

namespace App\Models;

class ReusableBlock extends BaseModel
{
    protected static string $table = 'reusable_blocks';

    public static function allOrdered(): array
    {
        $stmt = static::db()->query(
            "SELECT b.*, m.file_path AS media_file_path
             FROM `reusable_blocks` b
             LEFT JOIN `media` m ON m.id = b.media_id
             ORDER BY b.title ASC, b.id ASC"
        );
        return $stmt->fetchAll() ?: [];
    }

    public static function activeAll(): array
    {
        $stmt = static::db()->query(
            "SELECT b.*, m.file_path AS media_file_path
             FROM `reusable_blocks` b
             LEFT JOIN `media` m ON m.id = b.media_id
             WHERE b.is_active = 1
             ORDER BY b.title ASC"
        );
        return $stmt->fetchAll() ?: [];
    }

    public static function findByKey(string $key): ?array
    {
        $stmt = static::db()->prepare(
            "SELECT * FROM `reusable_blocks` WHERE `block_key` = :key LIMIT 1"
        );
        $stmt->execute([':key' => $key]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function createBlock(array $data): int
    {
        $sql = "INSERT INTO `reusable_blocks` (`block_key`, `title`, `block_type`, `content_markdown`, `config_json`, `media_id`, `is_active`)
                VALUES (:block_key, :title, :block_type, :content_markdown, :config_json, :media_id, :is_active)";
        $stmt = static::db()->prepare($sql);
        $stmt->execute([
            ':block_key' => slugify((string)($data['block_key'] ?: $data['title'])),
            ':title' => trim((string)$data['title']),
            ':block_type' => trim((string)($data['block_type'] ?? 'rich_text')) ?: 'rich_text',
            ':content_markdown' => (string)($data['content_markdown'] ?? ''),
            ':config_json' => is_array($data['config'] ?? null) ? json_encode($data['config']) : ($data['config_json'] ?? null),
            ':media_id' => !empty($data['media_id']) ? (int)$data['media_id'] : null,
            ':is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1,
        ]);
        return (int)static::db()->lastInsertId();
    }

    public static function updateBlock(int $id, array $data): bool
    {
        $sql = "UPDATE `reusable_blocks` SET
                    `block_key` = :block_key,
                    `title` = :title,
                    `block_type` = :block_type,
                    `content_markdown` = :content_markdown,
                    `config_json` = :config_json,
                    `media_id` = :media_id,
                    `is_active` = :is_active
                WHERE `id` = :id";
        $stmt = static::db()->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':block_key' => slugify((string)($data['block_key'] ?: $data['title'])),
            ':title' => trim((string)$data['title']),
            ':block_type' => trim((string)($data['block_type'] ?? 'rich_text')) ?: 'rich_text',
            ':content_markdown' => (string)($data['content_markdown'] ?? ''),
            ':config_json' => is_array($data['config'] ?? null) ? json_encode($data['config']) : ($data['config_json'] ?? null),
            ':media_id' => !empty($data['media_id']) ? (int)$data['media_id'] : null,
            ':is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 0,
        ]);
    }
}
