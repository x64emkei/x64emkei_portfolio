<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ArticleTag;
use App\Models\Download;
use App\Models\Media;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\PublishingService;
use App\Services\ViewRenderer;
use App\Services\HttpException;

/**
 * Unified Journal Publishing Controller inside the Central Admin Dashboard.
 */
class PublishingController
{
    private function normalizePub(string $publication, bool $redirectLegacy = false): string
    {
        if (!in_array($publication, [Article::PUB_JOURNAL, Article::PUB_TECHNOJOURNAL], true)) {
            throw new HttpException(404, 'Unknown publication.');
        }
        if ($redirectLegacy && $publication === Article::PUB_TECHNOJOURNAL) {
            redirect('admin/publishing/journal');
        }
        return Article::PUB_JOURNAL;
    }

    public function index(string $publication): void
    {
        $pub = $this->normalizePub($publication, true);
        $status = trim((string)($_GET['status'] ?? ''));
        $statusFilter = in_array($status, ['draft', 'scheduled', 'published', 'archived'], true) ? $status : null;
        $search = trim((string)($_GET['q'] ?? ''));

        $articles = Article::allForAdmin($pub, $statusFilter, $search);
        $counts = Article::countsByPublication($pub);

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.publishing.index', [
            'publication' => $pub,
            'pubLabel' => 'Journal',
            'articles' => $articles,
            'counts' => $counts,
            'statusFilter' => $statusFilter ?? 'all',
            'search' => $search,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function create(string $publication): void
    {
        if ($publication === Article::PUB_TECHNOJOURNAL) {
            redirect('admin/publishing/journal/create');
        }
        $pub = $this->normalizePub($publication);
        $renderer = new ViewRenderer();
        echo $renderer->render('admin.publishing.form', [
            'publication' => $pub,
            'pubLabel' => 'Journal',
            'article' => null,
            'formAction' => url("admin/publishing/{$pub}/store"),
            'backUrl' => url("admin/publishing/{$pub}"),
            'allCategories' => ArticleCategory::allByPublication($pub),
            'allTags' => ArticleTag::allOrdered(),
            'articleTagNames' => '',
            'mediaItems' => Media::byCategory('article'),
            'uploadJsonUrl' => url('admin/media/upload-json'),
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function store(string $publication): void
    {
        $pub = $this->normalizePub($publication);
        $uploaded = !empty($_FILES['featured_image_file']['name']) ? $_FILES['featured_image_file'] : null;

        try {
            $saved = PublishingService::saveArticle($_POST, $pub, (int)AuthService::id(), null, $uploaded);
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
            redirect("admin/publishing/{$pub}/create");
        }

        if (($_POST['publish_intent'] ?? '') === 'preview') {
            redirect('journal/' . $saved['slug']);
        }

        flash('success', "Saved '{$saved['title']}' [{$saved['status']}].");
        redirect("admin/publishing/{$pub}");
    }

    public function edit(string $publication, int|string $id): void
    {
        if ($publication === Article::PUB_TECHNOJOURNAL) {
            redirect('admin/publishing/journal/edit/' . (int)$id);
        }
        $pub = $this->normalizePub($publication);
        $article = Article::findWithMeta((int)$id);
        if (!$article || $article['publication'] !== $pub) {
            throw new HttpException(404, 'Article not found.');
        }

        $previewUrl = url('journal/' . $article['slug']);

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.publishing.form', [
            'publication' => $pub,
            'pubLabel' => 'Journal',
            'article' => $article,
            'formAction' => url("admin/publishing/{$pub}/update/" . (int)$article['id']),
            'backUrl' => url("admin/publishing/{$pub}"),
            'previewUrl' => $previewUrl,
            'allCategories' => ArticleCategory::allByPublication($pub),
            'allTags' => ArticleTag::allOrdered(),
            'articleTagNames' => implode(', ', array_column($article['tags'] ?? [], 'name')),
            'articleDownloads' => Download::forArticle((int)$article['id'], false),
            'mediaItems' => Media::byCategory('article'),
            'uploadJsonUrl' => url('admin/media/upload-json'),
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function update(string $publication, int|string $id): void
    {
        $pub = $this->normalizePub($publication);
        $id = (int)$id;
        $existing = Article::findWithMeta($id);
        if (!$existing || $existing['publication'] !== $pub) {
            throw new HttpException(404, 'Article not found.');
        }

        $uploaded = !empty($_FILES['featured_image_file']['name']) ? $_FILES['featured_image_file'] : null;

        try {
            $saved = PublishingService::saveArticle($_POST, $pub, (int)AuthService::id(), $id, $uploaded);
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
            redirect("admin/publishing/{$pub}/edit/{$id}");
        }

        if (($_POST['publish_intent'] ?? '') === 'preview') {
            redirect("journal/{$saved['slug']}");
        }

        flash('success', "Updated '{$saved['title']}' [{$saved['status']}].");
        redirect("admin/publishing/{$pub}");
    }

    public function togglePublish(string $publication, int|string $id): void
    {
        $pub = $this->normalizePub($publication);
        $article = Article::findWithMeta((int)$id);
        if ($article && $article['publication'] === $pub) {
            $next = $article['status'] === 'published' ? 'draft' : 'published';
            PublishingService::setStatus((int)$id, $pub, $next, (int)AuthService::id());
            flash('success', "Article status changed to {$next}.");
        }
        redirect("admin/publishing/{$pub}");
    }

    public function toggleFeature(string $publication, int|string $id): void
    {
        $pub = $this->normalizePub($publication);
        PublishingService::toggleFeatured((int)$id, $pub, (int)AuthService::id());
        flash('success', 'Featured status updated.');
        redirect("admin/publishing/{$pub}");
    }

    public function delete(string $publication, int|string $id): void
    {
        $pub = $this->normalizePub($publication);
        PublishingService::deleteArticle((int)$id, $pub, (int)AuthService::id());
        flash('success', 'Article deleted.');
        redirect("admin/publishing/{$pub}");
    }

    public function taxonomies(): void
    {
        $renderer = new ViewRenderer();
        echo $renderer->render('admin.publishing.taxonomies', [
            'journalCategories' => ArticleCategory::allByPublication(Article::PUB_JOURNAL),
            'allTags' => ArticleTag::allWithUsageCount(),
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function storeCategory(): void
    {
        $name = trim((string)($_POST['name'] ?? ''));
        $desc = trim((string)($_POST['description'] ?? ''));
        $ord = (int)($_POST['display_order'] ?? 0);
        if ($name === '') {
            flash('error', 'Category name is required.');
            redirect('admin/publishing/taxonomies');
        }
        try {
            ArticleCategory::createCategory(Article::PUB_JOURNAL, $name, $desc, $ord);
            ActivityLog::record(AuthService::id(), 'CATEGORY_CREATE', "Created journal category: {$name}");
            flash('success', "Category '{$name}' created.");
        } catch (\Throwable) {
            flash('error', 'Could not create category (duplicate name or slug).');
        }
        redirect('admin/publishing/taxonomies');
    }

    public function deleteCategory(int|string $id): void
    {
        $cat = ArticleCategory::find((int)$id);
        if ($cat) {
            ArticleCategory::delete((int)$id);
            flash('success', "Category '{$cat['name']}' deleted.");
        }
        redirect('admin/publishing/taxonomies');
    }

    public function storeTag(): void
    {
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name !== '') {
            ArticleTag::findOrCreate($name);
            flash('success', "Tag '{$name}' added.");
        }
        redirect('admin/publishing/taxonomies');
    }

    public function deleteTag(int|string $id): void
    {
        ArticleTag::delete((int)$id);
        flash('success', 'Tag deleted.');
        redirect('admin/publishing/taxonomies');
    }

    public function legacyRedirect(): void
    {
        redirect('admin/publishing/journal');
    }
}
