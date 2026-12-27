<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Article;
use App\Renderers\PageSectionRenderer;
use App\Services\AuthService;
use App\Services\MetadataService;
use App\Services\ViewRenderer;
use App\Services\HttpException;

class HomeController
{
    private function baseContext(): array
    {
        $defaultProfile = [
            'full_name' => 'Michael Benedict Ordenes',
            'title' => 'Software Developer & Systems Builder',
            'tagline' => 'Personal portfolio, engineering notes, and technology publications.',
            'bio_short' => '',
            'bio_full' => '',
            'avatar_url' => 'images/me_2.png',
            'cover_url' => '',
            'location' => 'Philippines',
            'availability_status' => 'Open to collaboration',
            'resume_url' => '',
            'email' => 'mordenes@acm.org',
        ];

        try { $profile = Profile::get() ?: $defaultProfile; } catch (\Throwable) { $profile = $defaultProfile; }
        try { $settings = SiteSetting::getAllKeyed(); } catch (\Throwable) { $settings = []; }

        return [
            'profile' => $profile,
            'settings' => $settings,
        ];
    }

    private function renderDynamicPage(string $slug, string $fallbackLabel, string $activeNav): void
    {
        $ctx = $this->baseContext();
        $page = null;
        $sections = [];

        try {
            $page = Page::findBySlug($slug);
            if ($page) {
                $sections = PageSection::forPage((int)$page['id'], true, AuthService::check());
            }
        } catch (\Throwable) {
            $page = null;
            $sections = [];
        }

        if (!$page) {
            $page = [
                'id' => 0,
                'slug' => $slug,
                'title' => $fallbackLabel,
                'subtitle' => '',
                'seo_title' => '',
                'seo_description' => '',
            ];
        }

        $sectionRenderer = new PageSectionRenderer($ctx['profile'], $ctx['settings']);
        $renderedSectionsHtml = $sectionRenderer->renderAll($sections);
        $meta = MetadataService::forPage($page, $ctx['settings'], $ctx['profile']);

        $renderer = new ViewRenderer();
        echo $renderer->render('public.page', array_merge($ctx, [
            'page' => $page,
            'sections' => $sections,
            'renderedSectionsHtml' => $renderedSectionsHtml,
            'activeNav' => $activeNav,
            'meta' => $meta,
        ]), 'public.shell');
    }

    public function index(): void
    {
        $this->renderDynamicPage('home', 'Home', 'home');
    }

    public function about(?string $sub = null): void
    {
        $this->renderDynamicPage('about', 'About', 'about');
    }

    public function work(?string $sub = null): void
    {
        $this->renderDynamicPage('work', 'Work', 'work');
    }

    public function workOrProject(string $slug): void
    {
        $reserved = ['projects', 'services', 'laboratory', 'hardware', 'interests'];
        if (in_array(strtolower($slug), $reserved, true)) {
            $this->work();
            return;
        }
        $this->project($slug);
    }

    public function contact(?string $sub = null): void
    {
        $this->renderDynamicPage('contact', 'Contact', 'contact');
    }

    public function project(string $slug): void
    {
        $ctx = $this->baseContext();
        $project = Project::findBySlug($slug);
        if (!$project || empty($project['is_published'])) {
            throw new HttpException(404, "The requested project '{$slug}' could not be found.");
        }

        $meta = MetadataService::forProject($project, $ctx['settings'], $ctx['profile']);
        $renderer = new ViewRenderer();
        echo $renderer->render('public.project_detail', array_merge($ctx, [
            'project' => $project,
            'activeNav' => 'work',
            'meta' => $meta,
        ]), 'public.shell');
    }

    public function privacy(): void
    {
        $this->renderLegal('privacy', 'Privacy Policy');
    }

    public function terms(): void
    {
        $this->renderLegal('terms', 'Terms of Use');
    }

    public function accessibility(): void
    {
        $this->renderLegal('accessibility', 'Accessibility');
    }

    public function sitemap(): void
    {
        $ctx = $this->baseContext();
        $projects = [];
        $journalArticles = [];
        $techArticles = [];
        try {
            $projects = Project::getPublished('all');
            $journalArticles = Article::getPublishedByPublication(Article::PUB_JOURNAL, 100, 0);
            $techArticles = Article::getPublishedByPublication(Article::PUB_TECHNOJOURNAL, 100, 0);
        } catch (\Throwable) {
            // graceful fallback
        }

        $meta = MetadataService::build('Sitemap', [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
            'description' => 'HTML sitemap of all public pages, projects, Journal entries, and TechnoJournal articles on x64emkei.',
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('public.legal', array_merge($ctx, [
            'legalType' => 'sitemap',
            'projects' => $projects,
            'journalArticles' => $journalArticles,
            'techArticles' => $techArticles,
            'activeNav' => '',
            'meta' => $meta,
        ]), 'public.shell');
    }

    private function renderLegal(string $type, string $title): void
    {
        $ctx = $this->baseContext();
        $meta = MetadataService::build($title, [
            'settings' => $ctx['settings'],
            'profile' => $ctx['profile'],
        ]);

        $renderer = new ViewRenderer();
        echo $renderer->render('public.legal', array_merge($ctx, [
            'legalType' => $type,
            'activeNav' => '',
            'meta' => $meta,
        ]), 'public.shell');
    }

    public function sitemapXml(): void
    {
        $appConfig = require dirname(__DIR__, 2) . '/config/app.php';
        $settings = [];
        try { $settings = SiteSetting::getAllKeyed(); } catch (\Throwable) {}
        $base = rtrim((string)($settings['primary_domain'] ?? $appConfig['url'] ?? 'https://welcome.x64emkei.dpdns.org'), '/');

        $urls = [
            url('/'),
            url('about'),
            url('work'),
            url('journal'),
            url('journal/archive'),
            url('journal/downloads'),
            url('technojournal'),
            url('technojournal/archive'),
            url('contact'),
            url('privacy'),
            url('terms'),
            url('accessibility'),
        ];

        try {
            foreach (Project::getPublished('all') as $proj) {
                $urls[] = url('project/' . $proj['slug']);
            }
            foreach (Article::getPublishedByPublication(Article::PUB_JOURNAL, 200, 0) as $art) {
                $urls[] = url('journal/' . $art['slug']);
            }
            foreach (Article::getPublishedByPublication(Article::PUB_TECHNOJOURNAL, 200, 0) as $art) {
                $urls[] = url('technojournal/' . $art['slug']);
            }
        } catch (\Throwable) {
            // graceful fallback
        }

        header('Content-Type: application/xml; charset=utf-8');
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach (array_unique($urls) as $path) {
            echo "  <url><loc>" . e($base . $path) . "</loc></url>\n";
        }
        echo "</urlset>\n";
    }
}
