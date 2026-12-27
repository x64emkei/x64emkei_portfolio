<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Article;
use App\Models\ArticleTag;
use App\Models\Notification;
use App\Models\Media;
use App\Models\ActivityLog;
use Database\Database;
use InvalidArgumentException;

/**
 * Unified Publishing Service
 *
 * Single source of truth for creating, editing, previewing, publishing,
 * scheduling, featuring, and deleting articles across BOTH:
 *   - Central Admin Dashboard (/admin/publishing/*)
 *   - TechnoJournal Integrated Management Interface (/technojournal/manage/*)
 *
 * Automatically manages linked publication notifications without ever
 * exposing drafts, scheduled-future, archived, or private articles.
 */
final class PublishingService
{
    public static function saveArticle(
        array $input,
        string $publication,
        int $authorId,
        ?int $articleId = null,
        ?array $uploadedFile = null
    ): array {
        if (!in_array($publication, [Article::PUB_JOURNAL, Article::PUB_TECHNOJOURNAL], true)) {
            throw new InvalidArgumentException('Invalid publication target.');
        }

        $title = trim((string)($input['title'] ?? ''));
        $content = trim((string)($input['content'] ?? ''));
        if ($title === '' || $content === '') {
            throw new InvalidArgumentException('Article title and content are required.');
        }

        $rawSlug = trim((string)($input['slug'] ?? ''));
        $baseSlug = slugify($rawSlug !== '' ? $rawSlug : $title);
        $slug = self::ensureUniqueSlug($baseSlug, $publication, $articleId);

        $excerpt = trim((string)($input['excerpt'] ?? ''));
        if ($excerpt === '') {
            $plain = trim(strip_tags(MarkdownRenderer::render($content)));
            $excerpt = mb_substr($plain, 0, 180);
        }

        $status = (string)($input['status'] ?? 'draft');
        if (!in_array($status, ['draft', 'scheduled', 'published', 'archived'], true)) {
            $status = 'draft';
        }

        $visibility = (string)($input['visibility'] ?? 'public');
        if (!in_array($visibility, ['public', 'private'], true)) {
            $visibility = 'public';
        }

        // Allow action button override (save_draft | save_preview | publish)
        $intent = (string)($input['publish_intent'] ?? '');
        if ($intent === 'draft') {
            $status = 'draft';
        } elseif ($intent === 'publish') {
            $status = 'published';
        }

        $rawDate = trim((string)($input['published_at'] ?? ''));
        $publishedAt = null;
        if ($rawDate !== '') {
            $ts = strtotime($rawDate);
            if ($ts !== false) {
                $publishedAt = date('Y-m-d H:i:s', $ts);
            }
        }
        if ($status === 'published' && $publishedAt === null) {
            $publishedAt = date('Y-m-d H:i:s');
        }
        if ($status === 'scheduled' && $publishedAt === null) {
            $status = 'draft';
        }

        // Resolve featured image (optional direct upload or Media Library selection / path)
        $featuredImage = trim((string)($input['featured_image'] ?? ''));
        $featuredMediaId = !empty($input['featured_media_id']) ? (int)$input['featured_media_id'] : null;

        if ($uploadedFile !== null && !empty($uploadedFile['name']) && ($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $uploader = new UploadService();
            $stored = $uploader->handleImageUpload($uploadedFile);
            $featuredMediaId = Media::create([
                'filename' => $stored['filename'],
                'original_name' => $stored['original_name'],
                'mime_type' => $stored['mime_type'],
                'file_size' => $stored['file_size'],
                'file_path' => $stored['file_path'],
                'alt_text' => $title,
                'caption' => trim((string)($input['featured_image_caption'] ?? '')),
                'category' => 'article',
            ]);
            $featuredImage = $stored['file_path'];
        } elseif ($featuredMediaId !== null && $featuredImage === '') {
            $media = Media::find($featuredMediaId);
            if ($media) {
                $featuredImage = (string)$media['file_path'];
            }
        }

        $readingTime = MarkdownRenderer::readingTimeMinutes($content);
        $categoryId = !empty($input['category_id']) ? (int)$input['category_id'] : null;
        $isFeatured = !empty($input['is_featured']) ? 1 : 0;
        $notifyOnPublish = isset($input['notify_on_publish']) ? (!empty($input['notify_on_publish']) ? 1 : 0) : 1;

        $payload = [
            ':publication' => $publication,
            ':category_id' => $categoryId,
            ':title' => $title,
            ':slug' => $slug,
            ':excerpt' => $excerpt,
            ':content' => $content,
            ':featured_image' => $featuredImage !== '' ? $featuredImage : null,
            ':featured_media_id' => $featuredMediaId,
            ':featured_image_caption' => trim((string)($input['featured_image_caption'] ?? '')) ?: null,
            ':reading_time_minutes' => $readingTime,
            ':seo_title' => trim((string)($input['seo_title'] ?? '')) ?: null,
            ':seo_description' => trim((string)($input['seo_description'] ?? '')) ?: null,
            ':is_featured' => $isFeatured,
            ':notify_on_publish' => $notifyOnPublish,
            ':status' => $status,
            ':visibility' => $visibility,
            ':published_at' => $publishedAt,
        ];

        $pdo = Database::getConnection();
        if ($articleId === null) {
            $payload[':author_id'] = $authorId;
            $sql = "INSERT INTO `articles`
                        (`author_id`, `publication`, `category_id`, `title`, `slug`, `excerpt`, `content`,
                         `featured_image`, `featured_media_id`, `featured_image_caption`, `reading_time_minutes`,
                         `seo_title`, `seo_description`, `is_featured`, `notify_on_publish`, `status`, `visibility`, `published_at`)
                    VALUES
                        (:author_id, :publication, :category_id, :title, :slug, :excerpt, :content,
                         :featured_image, :featured_media_id, :featured_image_caption, :reading_time_minutes,
                         :seo_title, :seo_description, :is_featured, :notify_on_publish, :status, :visibility, :published_at)";
            $pdo->prepare($sql)->execute($payload);
            $savedId = (int)$pdo->lastInsertId();
            $action = strtoupper($publication) . '_CREATE';
        } else {
            $payload[':id'] = $articleId;
            $sql = "UPDATE `articles` SET
                        `publication` = :publication,
                        `category_id` = :category_id,
                        `title` = :title,
                        `slug` = :slug,
                        `excerpt` = :excerpt,
                        `content` = :content,
                        `featured_image` = :featured_image,
                        `featured_media_id` = :featured_media_id,
                        `featured_image_caption` = :featured_image_caption,
                        `reading_time_minutes` = :reading_time_minutes,
                        `seo_title` = :seo_title,
                        `seo_description` = :seo_description,
                        `is_featured` = :is_featured,
                        `notify_on_publish` = :notify_on_publish,
                        `status` = :status,
                        `visibility` = :visibility,
                        `published_at` = :published_at
                    WHERE `id` = :id";
            $pdo->prepare($sql)->execute($payload);
            $savedId = $articleId;
            $action = strtoupper($publication) . '_UPDATE';
        }

        // Sync tags
        if (array_key_exists('tags_input', $input)) {
            $tagIds = [];
            foreach (explode(',', (string)$input['tags_input']) as $rawTag) {
                $clean = trim($rawTag);
                if ($clean !== '') {
                    $tagIds[] = ArticleTag::findOrCreate($clean);
                }
            }
            Article::syncTags($savedId, $tagIds);
        }

        $article = Article::findWithMeta($savedId);
        if ($article) {
            self::syncArticleNotification($article, $authorId);
        }

        ActivityLog::record($authorId, $action, "Saved {$publication} article: {$title} [{$status}]");
        return $article ?: ['id' => $savedId, 'slug' => $slug, 'status' => $status, 'title' => $title];
    }

    public static function setStatus(int $articleId, string $publication, string $status, int $userId): array
    {
        if (!in_array($status, ['draft', 'scheduled', 'published', 'archived'], true)) {
            throw new InvalidArgumentException('Invalid status.');
        }
        $article = Article::findWithMeta($articleId);
        if (!$article || $article['publication'] !== $publication) {
            throw new HttpException(404, 'Article not found.');
        }

        $publishedAt = $article['published_at'];
        if ($status === 'published' && empty($publishedAt)) {
            $publishedAt = date('Y-m-d H:i:s');
        }

        Article::update($articleId, [
            'status' => $status,
            'published_at' => $publishedAt,
        ]);

        $updated = Article::findWithMeta($articleId);
        if ($updated) {
            self::syncArticleNotification($updated, $userId);
        }

        ActivityLog::record($userId, strtoupper($publication) . '_STATUS', "Changed article #{$articleId} status to {$status}.");
        return $updated ?: $article;
    }

    public static function toggleFeatured(int $articleId, string $publication, int $userId): array
    {
        $article = Article::findWithMeta($articleId);
        if (!$article || $article['publication'] !== $publication) {
            throw new HttpException(404, 'Article not found.');
        }
        $next = empty($article['is_featured']) ? 1 : 0;
        Article::update($articleId, ['is_featured' => $next]);
        ActivityLog::record($userId, strtoupper($publication) . '_FEATURE', "Set article #{$articleId} featured={$next}.");
        return Article::findWithMeta($articleId) ?: $article;
    }

    public static function deleteArticle(int $articleId, string $publication, int $userId): void
    {
        $article = Article::findWithMeta($articleId);
        if (!$article || $article['publication'] !== $publication) {
            return;
        }
        Article::delete($articleId);
        ActivityLog::record($userId, strtoupper($publication) . '_DELETE', "Deleted {$publication} article: {$article['title']}");
    }

    public static function syncArticleNotification(array $article, int $userId): void
    {
        $articleId = (int)$article['id'];
        $existing = Notification::findByArticleId($articleId);
        $publication = (string)($article['publication'] ?? Article::PUB_JOURNAL);
        $isPublicLive = ($article['status'] ?? '') === 'published'
            && ($article['visibility'] ?? 'public') === 'public'
            && !empty($article['notify_on_publish']);

        if (!$isPublicLive) {
            if ($existing && !empty($existing['is_active'])) {
                Notification::update((int)$existing['id'], ['is_active' => 0]);
            }
            return;
        }

        $pubName = $publication === Article::PUB_TECHNOJOURNAL ? 'TechnoJournal' : 'Journal';
        $linkUrl = ($publication === Article::PUB_TECHNOJOURNAL ? '/technojournal/' : '/journal/') . $article['slug'];
        $message = $publication === Article::PUB_TECHNOJOURNAL
            ? "A new technical article is now available on {$pubName}."
            : "A new personal entry is now available on {$pubName}.";

        if ($existing) {
            Notification::updateNotification((int)$existing['id'], [
                'label' => 'NEW PUBLICATION',
                'title' => (string)$article['title'],
                'message' => $message,
                'link_url' => $linkUrl,
                'link_label' => 'Read article',
                'is_active' => 1,
                'published_at' => $article['published_at'] ?: date('Y-m-d H:i:s'),
                'expires_at' => $existing['expires_at'] ?? null,
            ]);
        } else {
            Notification::createNotification([
                'type' => 'publication',
                'source_publication' => $publication,
                'article_id' => $articleId,
                'label' => 'NEW PUBLICATION',
                'title' => (string)$article['title'],
                'message' => $message,
                'link_url' => $linkUrl,
                'link_label' => 'Read article',
                'is_active' => 1,
                'published_at' => $article['published_at'] ?: date('Y-m-d H:i:s'),
                'created_by' => $userId,
            ]);
        }
    }

    private static function ensureUniqueSlug(string $baseSlug, string $publication, ?int $excludeId): string
    {
        $slug = $baseSlug;
        $counter = 2;
        while (Article::slugExists($slug, $publication, $excludeId)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        return $slug;
    }
}
