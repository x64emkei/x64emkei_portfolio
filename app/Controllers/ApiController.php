<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;
use App\Models\HardwareNode;
use App\Models\Notification;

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

    public function health(): void
    {
        $dbStatus = 'disconnected';
        try {
            $pdo = \Database\Database::getConnection();
            $pdo->query('SELECT 1');
            $dbStatus = 'connected';
        } catch (\Throwable) {
            $dbStatus = 'unreachable';
        }

        $healthy = ($dbStatus === 'connected');
        json_response([
            'status' => $healthy ? 'healthy' : 'degraded',
            'timestamp' => date('c'),
        ], $healthy ? 200 : 503);
    }
}
