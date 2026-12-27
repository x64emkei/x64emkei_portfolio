<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ArticleTag;
use App\Models\Media;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\MarkdownRenderer;
use App\Services\MetadataService;
use App\Services\PublishingService;
use App\Services\UploadService;
use App\Services\ViewRenderer;
use App\Services\HttpException;

/**
 * Integrated Private Management Interface for TechnoJournal
 *
 * Operates directly inside the TechnoJournal experience while sharing the
 * exact same database tables, AuthService, Media Library, and PublishingService
 * as the central Administration Dashboard.
 */
class TechnoJournalManageController
{
    public function index(): void
    {
        $ctx = TechnoJournalController::commonContext();
        $status = trim((string)($_GET['status'] ?? ''));
        $statusFilter = in_array($status, ['draft', 'scheduled', 'published', 'archived'], true) ? $status : null;
        $search = trim((string)($_GET['q'] ?? ''));

        $articles = Article::allForAdmin(Article::PUB_TECHNOJOURNAL, $statusFilter, $search);
        $counts = Article::countsByPublication(Article::PUB_TECHNOJOURNAL);

        $meta = MetadataService::build('TechnoJournal Management', [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
            'robots' => 'noindex, nofollow',
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('technojournal.manage.index', array_merge($ctx, [
            'articles' => $articles,
            'counts' => $counts,
            'statusFilter' => $statusFilter ?? 'all',
            'search' => $search,
            'tjNav' => 'manage',
            'meta' => $meta,
        ]), 'technojournal.layout');
    }

    public function create(): void
    {
        $ctx = TechnoJournalController::commonContext();
        $allCategories = ArticleCategory::allByPublication(Article::PUB_TECHNOJOURNAL);
        $allTags = ArticleTag::allOrdered();
        $mediaItems = Media::byCategory('article');

        $meta = MetadataService::build('New TechnoJournal Article', [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
            'robots' => 'noindex, nofollow',
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('technojournal.manage.form', array_merge($ctx, [
            'article' => null,
            'formAction' => url('technojournal/manage/store'),
            'backUrl' => url('technojournal/manage'),
            'publication' => Article::PUB_TECHNOJOURNAL,
            'allCategories' => $allCategories,
            'allTags' => $allTags,
            'articleTagNames' => '',
            'mediaItems' => $mediaItems,
            'uploadJsonUrl' => url('technojournal/manage/upload'),
            'tjNav' => 'manage',
            'meta' => $meta,
        ]), 'technojournal.layout');
    }

    public function store(): void
    {
        $userId = (int)AuthService::id();
        $uploaded = !empty($_FILES['featured_image_file']['name']) ? $_FILES['featured_image_file'] : null;

        try {
            $saved = PublishingService::saveArticle($_POST, Article::PUB_TECHNOJOURNAL, $userId, null, $uploaded);
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
            set_old_input($_POST);
            redirect('technojournal/manage/create');
        }

        clear_old_input();
        $intent = (string)($_POST['publish_intent'] ?? '');
        if ($intent === 'preview') {
            flash('success', 'Draft saved. Showing preview.');
            redirect('technojournal/manage/preview/' . (int)$saved['id']);
        }
        flash('success', $saved['status'] === 'published'
            ? "Published '{$saved['title']}' to TechnoJournal."
            : "Saved '{$saved['title']}' as {$saved['status']}.");
        redirect('technojournal/manage');
    }

    public function edit(int|string $id): void
    {
        $article = Article::findWithMeta((int)$id);
        if (!$article || $article['publication'] !== Article::PUB_TECHNOJOURNAL) {
            throw new HttpException(404, 'TechnoJournal article not found.');
        }

        $ctx = TechnoJournalController::commonContext();
        $allCategories = ArticleCategory::allByPublication(Article::PUB_TECHNOJOURNAL);
        $allTags = ArticleTag::allOrdered();
        $mediaItems = Media::byCategory('article');
        $articleTagNames = implode(', ', array_column($article['tags'] ?? [], 'name'));

        $meta = MetadataService::build('Edit: ' . $article['title'], [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
            'robots' => 'noindex, nofollow',
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('technojournal.manage.form', array_merge($ctx, [
            'article' => $article,
            'formAction' => url('technojournal/manage/update/' . (int)$article['id']),
            'backUrl' => url('technojournal/manage'),
            'previewUrl' => url('technojournal/manage/preview/' . (int)$article['id']),
            'publication' => Article::PUB_TECHNOJOURNAL,
            'allCategories' => $allCategories,
            'allTags' => $allTags,
            'articleTagNames' => $articleTagNames,
            'mediaItems' => $mediaItems,
            'uploadJsonUrl' => url('technojournal/manage/upload'),
            'tjNav' => 'manage',
            'meta' => $meta,
        ]), 'technojournal.layout');
    }

    public function update(int|string $id): void
    {
        $id = (int)$id;
        $existing = Article::findWithMeta($id);
        if (!$existing || $existing['publication'] !== Article::PUB_TECHNOJOURNAL) {
            throw new HttpException(404, 'TechnoJournal article not found.');
        }

        $userId = (int)AuthService::id();
        $uploaded = !empty($_FILES['featured_image_file']['name']) ? $_FILES['featured_image_file'] : null;

        try {
            $saved = PublishingService::saveArticle($_POST, Article::PUB_TECHNOJOURNAL, $userId, $id, $uploaded);
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
            redirect('technojournal/manage/edit/' . $id);
        }

        $intent = (string)($_POST['publish_intent'] ?? '');
        if ($intent === 'preview') {
            flash('success', 'Changes saved. Showing preview.');
            redirect('technojournal/manage/preview/' . $id);
        }
        flash('success', "Updated '{$saved['title']}' [{$saved['status']}].");
        redirect('technojournal/manage');
    }

    public function preview(int|string $id): void
    {
        $article = Article::findWithMeta((int)$id);
        if (!$article || $article['publication'] !== Article::PUB_TECHNOJOURNAL) {
            throw new HttpException(404, 'TechnoJournal article not found.');
        }

        $ctx = TechnoJournalController::commonContext();
        $meta = MetadataService::forArticle($article, $ctx['settings'], $ctx['profile']);
        $meta['robots'] = 'noindex, nofollow';

        $renderer = new ViewRenderer();
        echo $renderer->render('technojournal.show', array_merge($ctx, [
            'article' => $article,
            'articleContentHtml' => MarkdownRenderer::render((string)($article['content'] ?? '')),
            'related' => [],
            'isPreview' => true,
            'previewMode' => true,
            'tjNav' => 'manage',
            'meta' => $meta,
        ]), 'technojournal.layout');
    }

    public function togglePublish(int|string $id): void
    {
        $id = (int)$id;
        $article = Article::findWithMeta($id);
        if (!$article || $article['publication'] !== Article::PUB_TECHNOJOURNAL) {
            throw new HttpException(404, 'Article not found.');
        }
        $nextStatus = ($article['status'] === 'published') ? 'draft' : 'published';
        PublishingService::setStatus($id, Article::PUB_TECHNOJOURNAL, $nextStatus, (int)AuthService::id());
        flash('success', $nextStatus === 'published' ? "Published '{$article['title']}'." : "Unpublished '{$article['title']}' to draft.");
        redirect('technojournal/manage');
    }

    public function toggleFeature(int|string $id): void
    {
        $id = (int)$id;
        $updated = PublishingService::toggleFeatured($id, Article::PUB_TECHNOJOURNAL, (int)AuthService::id());
        flash('success', !empty($updated['is_featured']) ? 'Article highlighted as featured.' : 'Removed from featured.');
        redirect('technojournal/manage');
    }

    public function delete(int|string $id): void
    {
        PublishingService::deleteArticle((int)$id, Article::PUB_TECHNOJOURNAL, (int)AuthService::id());
        flash('success', 'Article deleted from TechnoJournal.');
        redirect('technojournal/manage');
    }

    public function taxonomies(): void
    {
        $ctx = TechnoJournalController::commonContext();
        $allCategories = ArticleCategory::allByPublication(Article::PUB_TECHNOJOURNAL);
        $allTags = ArticleTag::allWithUsageCount();

        $meta = MetadataService::build('TechnoJournal Categories & Tags', [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
            'robots' => 'noindex, nofollow',
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('technojournal.manage.taxonomies', array_merge($ctx, [
            'allCategories' => $allCategories,
            'allTags' => $allTags,
            'tjNav' => 'taxonomies',
            'meta' => $meta,
        ]), 'technojournal.layout');
    }

    public function storeCategory(): void
    {
        $name = trim((string)($_POST['name'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $order = (int)($_POST['display_order'] ?? 0);
        if ($name === '') {
            flash('error', 'Category name is required.');
            redirect('technojournal/manage/taxonomies');
        }
        try {
            ArticleCategory::createCategory(Article::PUB_TECHNOJOURNAL, $name, $description, $order);
            ActivityLog::record(AuthService::id(), 'TECHNOJOURNAL_CATEGORY_CREATE', "Created category: {$name}");
            flash('success', "Category '{$name}' added to TechnoJournal.");
        } catch (\Throwable $e) {
            flash('error', 'Could not create category (it may already exist).');
        }
        redirect('technojournal/manage/taxonomies');
    }

    public function deleteCategory(int|string $id): void
    {
        $cat = ArticleCategory::find((int)$id);
        if ($cat && $cat['publication'] === Article::PUB_TECHNOJOURNAL) {
            ArticleCategory::delete((int)$id);
            flash('success', "Category '{$cat['name']}' deleted.");
        }
        redirect('technojournal/manage/taxonomies');
    }

    public function storeTag(): void
    {
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') {
            flash('error', 'Tag name is required.');
            redirect('technojournal/manage/taxonomies');
        }
        ArticleTag::findOrCreate($name);
        flash('success', "Tag '{$name}' ready.");
        redirect('technojournal/manage/taxonomies');
    }

    public function deleteTag(int|string $id): void
    {
        ArticleTag::delete((int)$id);
        flash('success', 'Tag deleted.');
        redirect('technojournal/manage/taxonomies');
    }

    public function uploadImage(): void
    {
        if (empty($_FILES['file']['name'])) {
            json_response(['success' => false, 'error' => 'No image selected.'], 400);
        }
        try {
            $uploader = new UploadService();
            $stored = $uploader->handleImageUpload($_FILES['file']);
            $alt = trim((string)($_POST['alt_text'] ?? $stored['original_name']));
            $caption = trim((string)($_POST['caption'] ?? ''));
            $mediaId = Media::create([
                'filename' => $stored['filename'],
                'original_name' => $stored['original_name'],
                'mime_type' => $stored['mime_type'],
                'file_size' => $stored['file_size'],
                'file_path' => $stored['file_path'],
                'alt_text' => $alt,
                'caption' => $caption,
                'category' => 'article',
            ]);
            ActivityLog::record(AuthService::id(), 'MEDIA_UPLOAD', "Uploaded TechnoJournal asset: {$stored['original_name']}");
            json_response([
                'success' => true,
                'id' => $mediaId,
                'file_path' => $stored['file_path'],
                'url' => url($stored['file_path']),
                'alt_text' => $alt,
                'caption' => $caption,
            ]);
        } catch (\Throwable $e) {
            json_response(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }
}
