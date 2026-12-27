<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ArticleTag;
use App\Models\Page;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Services\AuthService;
use App\Services\MarkdownRenderer;
use App\Services\MetadataService;
use App\Services\ViewRenderer;
use App\Services\HttpException;

class TechnoJournalController
{
    public static function commonContext(): array
    {
        try { $profile = Profile::get() ?: []; } catch (\Throwable) { $profile = []; }
        try { $settings = SiteSetting::getAllKeyed(); } catch (\Throwable) { $settings = []; }
        try { $page = Page::findBySlug('technojournal') ?: ['title' => 'TechnoJournal', 'subtitle' => 'Software engineering, systems architecture, AI, networking, and technical research.']; } catch (\Throwable) {
            $page = ['title' => 'TechnoJournal', 'subtitle' => 'Software engineering, systems architecture, AI, networking, and technical research.'];
        }
        try { $categories = ArticleCategory::withPublishedCount(Article::PUB_TECHNOJOURNAL); } catch (\Throwable) { $categories = []; }
        try { $tags = ArticleTag::allWithPublishedCount(Article::PUB_TECHNOJOURNAL); } catch (\Throwable) { $tags = []; }
        try { $archiveMonths = Article::getArchiveMonths(Article::PUB_TECHNOJOURNAL); } catch (\Throwable) { $archiveMonths = []; }

        return [
            'profile' => $profile,
            'settings' => $settings,
            'tjPage' => $page,
            'categories' => $categories,
            'tags' => $tags,
            'archiveMonths' => $archiveMonths,
            'isAdmin' => AuthService::check(),
        ];
    }

    public function index(): void
    {
        $ctx = self::commonContext();
        $pageNum = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 9;
        $offset = ($pageNum - 1) * $perPage;
        $search = trim((string)($_GET['q'] ?? ''));

        $articles = [];
        $featured = null;
        $total = 0;

        try {
            if ($search !== '') {
                $articles = Article::searchByPublication(Article::PUB_TECHNOJOURNAL, $search, 30);
                $total = count($articles);
            } else {
                $featuredList = Article::getFeaturedByPublication(Article::PUB_TECHNOJOURNAL, 1);
                $featured = $featuredList[0] ?? null;
                $articles = Article::getPublishedByPublication(Article::PUB_TECHNOJOURNAL, $perPage, $offset);
                $total = Article::countPublishedByPublication(Article::PUB_TECHNOJOURNAL);
            }
        } catch (\Throwable) {
            $articles = [];
        }

        $totalPages = max(1, (int)ceil($total / $perPage));
        $meta = MetadataService::forPage($ctx['tjPage'], $ctx['settings'], $ctx['profile']);

        $renderer = new ViewRenderer();
        echo $renderer->render('technojournal.index', array_merge($ctx, [
            'featured' => $featured,
            'articles' => $articles,
            'search' => $search,
            'currentPage' => $pageNum,
            'totalPages' => $totalPages,
            'totalArticles' => $total,
            'tjNav' => 'home',
            'meta' => $meta,
        ]), 'technojournal.layout');
    }

    public function archive(): void
    {
        $ctx = self::commonContext();
        $ym = trim((string)($_GET['month'] ?? ''));
        $ymFilter = preg_match('/^\d{4}-\d{2}$/', $ym) === 1 ? $ym : null;

        $articles = [];
        try {
            $articles = Article::getPublishedByPublication(Article::PUB_TECHNOJOURNAL, 100, 0, $ymFilter);
        } catch (\Throwable) {
            $articles = [];
        }

        $meta = MetadataService::build('TechnoJournal Archive', [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
            'description' => 'Complete chronological archive of technology publications on TechnoJournal by x64emkei.',
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('technojournal.archive', array_merge($ctx, [
            'articles' => $articles,
            'selectedMonth' => $ymFilter,
            'tjNav' => 'archive',
            'meta' => $meta,
        ]), 'technojournal.layout');
    }

    public function category(string $slug): void
    {
        $ctx = self::commonContext();
        $category = ArticleCategory::findBySlugAndPublication(Article::PUB_TECHNOJOURNAL, $slug);
        if (!$category) {
            throw new HttpException(404, "TechnoJournal category '{$slug}' was not found.");
        }

        $pageNum = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 9;
        $offset = ($pageNum - 1) * $perPage;
        $articles = Article::getByCategoryForPublication(Article::PUB_TECHNOJOURNAL, (int)$category['id'], $perPage, $offset);
        $total = Article::countByCategoryForPublication(Article::PUB_TECHNOJOURNAL, (int)$category['id']);
        $totalPages = max(1, (int)ceil($total / $perPage));

        $meta = MetadataService::build($category['name'] . ' — TechnoJournal', [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
            'description' => (string)($category['description'] ?: "Technical publications under {$category['name']}."),
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('technojournal.category', array_merge($ctx, [
            'category' => $category,
            'articles' => $articles,
            'currentPage' => $pageNum,
            'totalPages' => $totalPages,
            'tjNav' => 'cat-' . $category['slug'],
            'meta' => $meta,
        ]), 'technojournal.layout');
    }

    public function tag(string $slug): void
    {
        $ctx = self::commonContext();
        $tag = ArticleTag::findBySlug($slug);
        if (!$tag) {
            throw new HttpException(404, "TechnoJournal tag '{$slug}' was not found.");
        }

        $articles = Article::getByTagForPublication(Article::PUB_TECHNOJOURNAL, (int)$tag['id'], 30, 0);
        $meta = MetadataService::build('Tag: ' . $tag['name'] . ' — TechnoJournal', [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
            'description' => "TechnoJournal articles tagged #{$tag['name']}.",
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('technojournal.tag', array_merge($ctx, [
            'tag' => $tag,
            'articles' => $articles,
            'tjNav' => 'home',
            'meta' => $meta,
        ]), 'technojournal.layout');
    }

    public function show(string $slug): void
    {
        $ctx = self::commonContext();
        $isAdmin = $ctx['isAdmin'];
        $article = Article::findBySlugAndPublication(Article::PUB_TECHNOJOURNAL, $slug, $isAdmin);

        if (!$article) {
            throw new HttpException(404, "TechnoJournal article '{$slug}' could not be found.");
        }

        $isPreview = ($article['status'] ?? '') !== 'published'
            || ($article['visibility'] ?? 'public') !== 'public'
            || (!empty($article['published_at']) && strtotime((string)$article['published_at']) > time());

        if ($isPreview && !$isAdmin) {
            throw new HttpException(404, "TechnoJournal article '{$slug}' could not be found.");
        }

        $related = [];
        try {
            $related = Article::getRelated(Article::PUB_TECHNOJOURNAL, (int)$article['id'], !empty($article['category_id']) ? (int)$article['category_id'] : null, 3);
        } catch (\Throwable) {
            $related = [];
        }

        $meta = MetadataService::forArticle($article, $ctx['settings'], $ctx['profile']);
        if ($isPreview) {
            $meta['robots'] = 'noindex, nofollow';
        }

        $renderer = new ViewRenderer();
        echo $renderer->render('technojournal.show', array_merge($ctx, [
            'article' => $article,
            'articleContentHtml' => MarkdownRenderer::render((string)($article['content'] ?? '')),
            'related' => $related,
            'isPreview' => $isPreview,
            'tjNav' => 'home',
            'meta' => $meta,
        ]), 'technojournal.layout');
    }
}
