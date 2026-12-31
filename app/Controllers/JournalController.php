<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ArticleTag;
use App\Models\Download;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Renderers\PageSectionRenderer;
use App\Services\AuthService;
use App\Services\MarkdownRenderer;
use App\Services\MetadataService;
use App\Services\UploadService;
use App\Services\ViewRenderer;
use App\Services\HttpException;

class JournalController
{
    private function common(): array
    {
        try { $profile = Profile::get() ?: []; } catch (\Throwable) { $profile = []; }
        try { $settings = SiteSetting::getAllKeyed(); } catch (\Throwable) { $settings = []; }
        try { $page = Page::findBySlug('journal') ?: ['title' => 'Journal', 'subtitle' => 'Personal reflections, software engineering, systems architecture, AI, networking, and technical writing.']; } catch (\Throwable) {
            $page = ['title' => 'Journal', 'subtitle' => 'Personal reflections, software engineering, systems architecture, AI, networking, and technical writing.'];
        }
        try { $categories = ArticleCategory::withPublishedCount(Article::PUB_JOURNAL); } catch (\Throwable) { $categories = []; }
        try { $tags = ArticleTag::allWithPublishedCount(Article::PUB_JOURNAL); } catch (\Throwable) { $tags = []; }
        try { $archiveMonths = Article::getArchiveMonths(Article::PUB_JOURNAL); } catch (\Throwable) { $archiveMonths = []; }

        return [
            'profile' => $profile,
            'settings' => $settings,
            'journalPage' => $page,
            'categories' => $categories,
            'tags' => $tags,
            'archiveMonths' => $archiveMonths,
            'activeNav' => 'journal',
        ];
    }

    public function index(): void
    {
        $ctx = $this->common();
        $pageNum = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 8;
        $offset = ($pageNum - 1) * $perPage;
        $search = trim((string)($_GET['q'] ?? ''));

        $articles = [];
        $featured = null;
        $total = 0;
        $renderedSectionsHtml = '';

        try {
            if ($search !== '') {
                $articles = Article::searchByPublication(Article::PUB_JOURNAL, $search, 30);
                $total = count($articles);
            } else {
                if (!empty($ctx['journalPage']['id'])) {
                    $journalSections = PageSection::forPage((int)$ctx['journalPage']['id'], true, AuthService::check());
                    if (!empty($journalSections)) {
                        $renderedSectionsHtml = (new PageSectionRenderer($ctx['profile'], $ctx['settings']))->renderAll($journalSections);
                    }
                }
                $featuredList = Article::getFeaturedByPublication(Article::PUB_JOURNAL, 1);
                $featured = $featuredList[0] ?? null;
                $articles = Article::getPublishedByPublication(Article::PUB_JOURNAL, $perPage, $offset);
                $total = Article::countPublishedByPublication(Article::PUB_JOURNAL);
            }
        } catch (\Throwable) {
            $articles = [];
        }

        $totalPages = max(1, (int)ceil($total / $perPage));
        $meta = MetadataService::forPage($ctx['journalPage'], $ctx['settings'], $ctx['profile']);

        $renderer = new ViewRenderer();
        echo $renderer->render('public.journal.index', array_merge($ctx, [
            'featured' => $featured,
            'articles' => $articles,
            'renderedSectionsHtml' => $renderedSectionsHtml,
            'search' => $search,
            'currentPage' => $pageNum,
            'totalPages' => $totalPages,
            'totalArticles' => $total,
            'journalNav' => 'latest',
            'meta' => $meta,
        ]), 'public.journal.layout');
    }

    public function archive(): void
    {
        $ctx = $this->common();
        $ym = trim((string)($_GET['month'] ?? ''));
        $ymFilter = preg_match('/^\d{4}-\d{2}$/', $ym) === 1 ? $ym : null;

        $articles = [];
        try {
            $articles = Article::getPublishedByPublication(Article::PUB_JOURNAL, 100, 0, $ymFilter);
        } catch (\Throwable) {
            $articles = [];
        }

        $meta = MetadataService::build('Journal Archive', [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
            'description' => 'Chronological archive of personal writing and editorial entries on x64emkei Journal.',
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('public.journal.archive', array_merge($ctx, [
            'articles' => $articles,
            'selectedMonth' => $ymFilter,
            'journalNav' => 'archive',
            'meta' => $meta,
        ]), 'public.journal.layout');
    }

    public function category(string $slug): void
    {
        $ctx = $this->common();
        $category = ArticleCategory::findBySlugAndPublication(Article::PUB_JOURNAL, $slug);
        if (!$category) {
            throw new HttpException(404, "Journal category '{$slug}' was not found.");
        }

        $pageNum = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;
        $offset = ($pageNum - 1) * $perPage;
        $articles = Article::getByCategoryForPublication(Article::PUB_JOURNAL, (int)$category['id'], $perPage, $offset);
        $total = Article::countByCategoryForPublication(Article::PUB_JOURNAL, (int)$category['id']);
        $totalPages = max(1, (int)ceil($total / $perPage));

        $meta = MetadataService::build('Journal — ' . $category['name'], [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
            'description' => (string)($category['description'] ?: "Entries filed under {$category['name']} on x64emkei Journal."),
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('public.journal.category', array_merge($ctx, [
            'category' => $category,
            'articles' => $articles,
            'currentPage' => $pageNum,
            'totalPages' => $totalPages,
            'journalNav' => 'categories',
            'meta' => $meta,
        ]), 'public.journal.layout');
    }

    public function tag(string $slug): void
    {
        $ctx = $this->common();
        $tag = ArticleTag::findBySlug($slug);
        if (!$tag) {
            throw new HttpException(404, "Journal tag '{$slug}' was not found.");
        }

        $articles = Article::getByTagForPublication(Article::PUB_JOURNAL, (int)$tag['id'], 30, 0);
        $meta = MetadataService::build('Journal Tag: ' . $tag['name'], [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
            'description' => "Journal entries tagged {$tag['name']}.",
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('public.journal.tag', array_merge($ctx, [
            'tag' => $tag,
            'articles' => $articles,
            'journalNav' => 'latest',
            'meta' => $meta,
        ]), 'public.journal.layout');
    }

    public function show(string $slug): void
    {
        $ctx = $this->common();
        $isAdmin = AuthService::check();
        $article = Article::findBySlugAndPublication(Article::PUB_JOURNAL, $slug, $isAdmin);

        if (!$article) {
            throw new HttpException(404, "Journal entry '{$slug}' could not be found.");
        }

        $isPreview = ($article['status'] ?? '') !== 'published'
            || ($article['visibility'] ?? 'public') !== 'public'
            || (!empty($article['published_at']) && strtotime((string)$article['published_at']) > time());

        if ($isPreview && !$isAdmin) {
            throw new HttpException(404, "Journal entry '{$slug}' could not be found.");
        }

        $related = [];
        try {
            $related = Article::getRelated(Article::PUB_JOURNAL, (int)$article['id'], !empty($article['category_id']) ? (int)$article['category_id'] : null, 4);
            if (empty($related)) {
                $recentFallback = Article::getPublishedByPublication(Article::PUB_JOURNAL, 5, 0);
                $related = array_values(array_filter($recentFallback, static fn(array $r): bool => (int)($r['id'] ?? 0) !== (int)$article['id']));
                $related = array_slice($related, 0, 4);
            }
        } catch (\Throwable) {
            $related = [];
        }

        $articleDownloads = [];
        try {
            $articleDownloads = Download::forArticle((int)$article['id'], !$isPreview);
        } catch (\Throwable) {
            $articleDownloads = [];
        }

        $meta = MetadataService::forArticle($article, $ctx['settings'], $ctx['profile']);
        if ($isPreview) {
            $meta['robots'] = 'noindex, nofollow';
        }

        $renderer = new ViewRenderer();
        echo $renderer->render('public.journal.show', array_merge($ctx, [
            'article' => $article,
            'articleContentHtml' => MarkdownRenderer::render((string)($article['content'] ?? '')),
            'articleDownloads' => $articleDownloads,
            'related' => $related,
            'isPreview' => $isPreview,
            'journalNav' => 'latest',
            'meta' => $meta,
        ]), 'public.journal.layout');
    }

    public function downloads(): void
    {
        $ctx = $this->common();
        $category = trim((string)($_GET['category'] ?? ''));
        $catFilter = $category !== '' ? $category : null;
        $search = trim((string)($_GET['q'] ?? ''));

        $downloads = [];
        $downloadCategories = [];
        try {
            $downloads = Download::getPublicByPublication(Article::PUB_JOURNAL, $catFilter, $search);
            $downloadCategories = Download::categoriesForPublic(Article::PUB_JOURNAL);
        } catch (\Throwable) {
            $downloads = [];
            $downloadCategories = [];
        }

        $meta = MetadataService::build('Journal Downloads', [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
            'description' => 'Downloadable guides, checklists, templates, documents, and attachments associated with x64emkei Journal articles.',
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('public.journal.downloads', array_merge($ctx, [
            'downloads' => $downloads,
            'downloadCategories' => $downloadCategories,
            'selectedCategory' => $catFilter ?? '',
            'dlSearch' => $search,
            'journalNav' => 'downloads',
            'meta' => $meta,
        ]), 'public.journal.layout');
    }

    public function downloadFile(int|string $id): void
    {
        $dl = Download::findPublicAccessible((int)$id, Article::PUB_JOURNAL, AuthService::check());
        if (!$dl) {
            throw new HttpException(404, 'The requested download could not be found.');
        }

        Download::incrementCount((int)$dl['id']);

        if (($dl['source_type'] ?? 'upload') === 'external') {
            $target = trim((string)($dl['external_url'] ?? ''));
            if ($target === '' || preg_match('#^https?://#i', $target) !== 1) {
                throw new HttpException(404, 'External download link is invalid.');
            }
            header('Location: ' . $target, true, 302);
            exit;
        }

        $uploader = new UploadService();
        $baseDir = realpath($uploader->getDownloadsDir());
        $filename = basename((string)($dl['filename'] ?? ''));
        $fullPath = ($baseDir !== false && $filename !== '') ? realpath($baseDir . DIRECTORY_SEPARATOR . $filename) : false;

        if ($baseDir === false || $fullPath === false || !is_file($fullPath) || !str_starts_with($fullPath, $baseDir)) {
            throw new HttpException(404, 'File is no longer available on disk.');
        }

        $downloadName = basename((string)($dl['original_name'] ?: $filename));
        $downloadName = preg_replace('/[^\w.\- ]+/u', '_', $downloadName) ?: 'download';
        $mime = (string)($dl['mime_type'] ?: 'application/octet-stream');

        header('Content-Type: ' . $mime);
        header('X-Content-Type-Options: nosniff');
        header('Content-Disposition: attachment; filename="' . $downloadName . '"');
        header('Content-Length: ' . filesize($fullPath));
        header('Cache-Control: private, must-revalidate');
        readfile($fullPath);
        exit;
    }

    public function redirectLegacy(): void
    {
        header('Location: ' . url('journal'), true, 301);
        exit;
    }

    public function redirectLegacyArchive(): void
    {
        $qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
        header('Location: ' . url('journal/archive') . $qs, true, 301);
        exit;
    }

    public function redirectLegacyCategory(string $slug): void
    {
        header('Location: ' . url('journal/category/' . rawurlencode($slug)), true, 301);
        exit;
    }

    public function redirectLegacyTag(string $slug): void
    {
        header('Location: ' . url('journal/tag/' . rawurlencode($slug)), true, 301);
        exit;
    }

    public function redirectLegacyArticle(string $slug): void
    {
        header('Location: ' . url('journal/' . rawurlencode($slug)), true, 301);
        exit;
    }
}
