<?php
declare(strict_types=1);

namespace App\Models;

class Media extends BaseModel
{
    protected static string $table = 'media';

    public const CATEGORIES = [
        'general' => 'General',
        'profile' => 'Profile Images',
        'project' => 'Project Screenshots',
        'article' => 'Article Images',
    ];

    public static function create(array $data): int
    {
        $category = array_key_exists((string)($data['category'] ?? 'general'), self::CATEGORIES)
            ? (string)$data['category']
            : 'general';

        $sql = "INSERT INTO `media` (`filename`, `original_name`, `mime_type`, `file_size`, `file_path`, `alt_text`, `caption`, `category`)
                VALUES (:filename, :original_name, :mime_type, :file_size, :file_path, :alt_text, :caption, :category)";
        $stmt = static::db()->prepare($sql);
        $stmt->execute([
            ':filename' => $data['filename'],
            ':original_name' => $data['original_name'],
            ':mime_type' => $data['mime_type'],
            ':file_size' => (int)$data['file_size'],
            ':file_path' => $data['file_path'],
            ':alt_text' => $data['alt_text'] ?? '',
            ':caption' => $data['caption'] ?? '',
            ':category' => $category,
        ]);
        return (int)static::db()->lastInsertId();
    }

    public static function byCategory(?string $category = null): array
    {
        if ($category !== null && array_key_exists($category, self::CATEGORIES)) {
            $stmt = static::db()->prepare(
                "SELECT * FROM `media` WHERE `category` = :cat ORDER BY `created_at` DESC, `id` DESC"
            );
            $stmt->execute([':cat' => $category]);
            return $stmt->fetchAll() ?: [];
        }
        return static::all('`created_at` DESC, `id` DESC');
    }

    public static function totalStorageBytes(): int
    {
        $stmt = static::db()->query("SELECT COALESCE(SUM(`file_size`), 0) FROM `media`");
        return (int)$stmt->fetchColumn();
    }
}
