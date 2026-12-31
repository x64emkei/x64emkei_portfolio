<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;
use App\Models\HardwareNode;
use App\Models\Notification;
use App\Models\Article;
use App\Models\Profile;
use App\Models\Setting;
use App\Services\AuthService;
use App\Services\MarkdownRenderer;
use App\Services\NewsletterEditionService;

class ApiController
{
    public function projects(): void
    {
        $filter = (string)($_GET['filter'] ?? 'all');
        $projects = Project::getPublished($filter);
        json_response(['status' => 'success', 'count' => count($projects), 'data' => $projects]);
    }

    public function project(string $slug): void
    {
        $project = Project::findBySlug($slug);
        if (!$project || empty($project['is_published'])) {
            json_response(['status' => 'error', 'message' => 'Project not found.'], 404);
        }

        $project['features'] = json_decode((string)($project['features_json'] ?: '[]'), true);
        $project['technologies'] = json_decode((string)($project['technologies_json'] ?: '[]'), true);

        json_response(['status' => 'success', 'data' => $project]);
    }

    public function hardware(int|string $id): void
    {
        $node = HardwareNode::find((int)$id);
        if (!$node || (array_key_exists('is_published', $node) && empty($node['is_published']))) {
            json_response(['status' => 'error', 'message' => 'Hardware node not found.'], 404);
        }

        $node['specs'] = json_decode((string)($node['specs_json'] ?: '{}'), true);
        json_response(['status' => 'success', 'data' => $node]);
    }

    public function notifications(): void
    {
        try {
            $items = Notification::getPublicActive(10);
        } catch (\Throwable) {
            $items = [];
        }

        $data = array_map(static function (array $n): array {
            $href = (string)($n['link_url'] ?? '');
            if ($href !== '' && !preg_match('#^https?://#i', $href)) {
                $href = url(ltrim($href, '/'));
            }
            return [
                'id' => (int)$n['id'],
                'updated_at' => (string)($n['updated_at'] ?? ''),
                'type' => (string)($n['type'] ?? 'announcement'),
                'source_publication' => (string)($n['source_publication'] ?? 'manual'),
                'label' => (string)($n['label'] ?? 'ANNOUNCEMENT'),
                'title' => (string)($n['title'] ?? ''),
                'message' => (string)($n['message'] ?? ''),
                'link_url' => $href,
                'link_label' => (string)($n['link_label'] ?? 'Read article'),
                'date' => !empty($n['published_at']) ? date('M j, Y', strtotime((string)$n['published_at'])) : '',
            ];
        }, $items);

        json_response(['status' => 'success', 'count' => count($data), 'data' => $data]);
    }

    public function journalNewsletter(string $slug): void
    {
        $isAdmin = AuthService::check();
        $article = Article::findBySlugAndPublication(Article::PUB_JOURNAL, $slug, $isAdmin);
        if (!$article) {
            json_response(['status' => 'error', 'message' => 'Journal article not found.'], 404);
        }

        $isPreview = ($article['status'] ?? '') !== 'published'
            || ($article['visibility'] ?? 'public') !== 'public'
            || (!empty($article['published_at']) && strtotime((string)$article['published_at']) > time());

        if ($isPreview && !$isAdmin) {
            json_response(['status' => 'error', 'message' => 'Journal article not found.'], 404);
        }

        $settings = [];
        $profile = [];
        try { $settings = Setting::getAll(); } catch (\Throwable) {}
        try { $profile = Profile::get() ?: []; } catch (\Throwable) {}

        $articleHtml = MarkdownRenderer::render((string)($article['content'] ?? ''));
        $format = strtolower(trim((string)($_GET['format'] ?? 'html')));

        if ($format === 'json') {
            json_response(NewsletterEditionService::buildJsonPayload($article, $articleHtml, $settings, $profile));
        }

        $download = isset($_GET['download']) && (string)$_GET['download'] === '1';
        $autoPrint = !$download && isset($_GET['print']) && (string)$_GET['print'] === '1';
        $html = NewsletterEditionService::renderHtml($article, $articleHtml, $settings, $profile, $autoPrint);

        $safeSlug = preg_replace('/[^a-z0-9\-]+/i', '-', (string)$article['slug']) ?: 'article';
        header('Content-Type: text/html; charset=UTF-8');
        header('X-Robots-Tag: noindex, noarchive');
        if ($download) {
            header('Content-Disposition: attachment; filename="x64emkei-journal-' . $safeSlug . '-edition.html"');
        }
        echo $html;
        exit;
    }

    public function health(): void
    {
        $readiness = \App\Services\DatabaseHealthService::checkAuthReadiness();
        $healthy = $readiness['db_active'] && $readiness['schema_valid'];

        json_response([
            'status' => $healthy ? 'healthy' : 'degraded',
            'database' => $readiness['db_state'],
            'accepting_users' => $readiness['accepting_users'],
            'timestamp' => date('c'),
        ], $healthy ? 200 : 503);
    }
}
