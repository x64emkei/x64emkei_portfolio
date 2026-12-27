<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Page;
use App\Models\Project;
use App\Models\Article;
use App\Models\Notification;
use App\Models\Media;
use App\Models\Message;
use App\Models\ActivityLog;
use App\Models\ReusableBlock;
use App\Services\ViewRenderer;

class DashboardController
{
    public function index(): void
    {
        $jCounts = Article::countsByPublication(Article::PUB_JOURNAL);
        $tjCounts = Article::countsByPublication(Article::PUB_TECHNOJOURNAL);

        $stats = [
            'pages' => Page::count(),
            'published_projects' => Project::count('`is_published` = 1'),
            'draft_projects' => Project::count('`is_published` = 0'),
            'journal_published' => $jCounts['published'],
            'journal_drafts' => $jCounts['draft'],
            'journal_scheduled' => $jCounts['scheduled'],
            'tj_published' => $tjCounts['published'],
            'tj_drafts' => $tjCounts['draft'],
            'tj_scheduled' => $tjCounts['scheduled'],
            'active_notifications' => Notification::countActivePublic(),
            'media_count' => Media::count(),
            'storage_bytes' => Media::totalStorageBytes(),
            'reusable_blocks' => ReusableBlock::count(),
            'unread_messages' => Message::countUnread(),
            'total_messages' => Message::count(),
            'php_version' => PHP_VERSION,
        ];

        $draftArticles = array_merge(
            Article::allForAdmin(Article::PUB_JOURNAL, 'draft'),
            Article::allForAdmin(Article::PUB_TECHNOJOURNAL, 'draft')
        );
        usort($draftArticles, static fn(array $a, array $b): int =>
            strcmp((string)($b['updated_at'] ?? ''), (string)($a['updated_at'] ?? ''))
        );
        $draftArticles = array_slice($draftArticles, 0, 8);

        $recentActivity = ActivityLog::getRecent(8);
        $recentMessages = Message::getInbox(5);

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.dashboard', [
            'stats' => $stats,
            'draftArticles' => $draftArticles,
            'recentActivity' => $recentActivity,
            'recentMessages' => $recentMessages,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function content(): void
    {
        $counts = [
            'profile' => \App\Models\Profile::get() ? 1 : 0,
            'projects' => Project::count(),
            'education' => \App\Models\Education::count(),
            'skills' => \App\Models\Skill::count(),
            'experience' => \App\Models\Experience::count(),
            'certifications' => \App\Models\Certification::count(),
            'achievements' => \App\Models\Achievement::count(),
            'blocks' => ReusableBlock::count(),
            'tech_stack' => \App\Models\TechStackItem::count(),
            'messages' => Message::count(),
            'social' => \App\Models\SocialLink::count(),
        ];

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.content', [
            'counts' => $counts,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function system(): void
    {
        $dbDetails = [];
        try {
            $pdo = \Database\Database::getConnection();
            $dbName = $pdo->query('SELECT DATABASE()')->fetchColumn();
            $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
            $dbDetails = [
                'status' => 'CONNECTED',
                'database' => $dbName,
                'table_count' => count($tables),
                'tables' => $tables,
            ];
        } catch (\Throwable $e) {
            $dbDetails = ['status' => 'DISCONNECTED', 'message' => $e->getMessage()];
        }

        $extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'openssl', 'session', 'fileinfo'];
        $extStatus = [];
        foreach ($extensions as $ext) {
            $extStatus[$ext] = extension_loaded($ext);
        }

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.system', [
            'systemInfo' => [
                'php_version' => PHP_VERSION,
                'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'PHP Server',
                'database' => $dbDetails,
                'extensions' => $extStatus,
                'memory_limit' => ini_get('memory_limit'),
                'max_execution_time' => ini_get('max_execution_time'),
                'upload_max_filesize' => ini_get('upload_max_filesize'),
                'post_max_size' => ini_get('post_max_size'),
            ],
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function systemHealth(): void
    {
        $dbStatus = 'OK';
        try {
            \Database\Database::getConnection()->query('SELECT 1');
        } catch (\Throwable) {
            $dbStatus = 'DEGRADED';
        }
        json_response([
            'status' => $dbStatus === 'OK' ? 'OPTIMAL' : 'DEGRADED',
            'php_version' => PHP_VERSION,
            'timestamp' => date('c'),
        ], $dbStatus === 'OK' ? 200 : 503);
    }
}
