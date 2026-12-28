<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap/autoload.php';
require_once __DIR__ . '/../bootstrap/app.php';

use App\Services\AuthService;
use Database\Database;
use Database\MigrationRunner;

if (!AuthService::check()) {
    http_response_code(403);
    die('ACCESS DENIED // Authenticate via /admin/login first.');
}

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = Database::getConnection();
    $runner = new MigrationRunner($pdo);
    $migResult = $runner->run();

    $counts = [
        'pages' => (int)$pdo->query("SELECT COUNT(*) FROM `pages`")->fetchColumn(),
        'page_sections' => (int)$pdo->query("SELECT COUNT(*) FROM `page_sections`")->fetchColumn(),
        'article_categories' => (int)$pdo->query("SELECT COUNT(*) FROM `article_categories`")->fetchColumn(),
        'articles' => (int)$pdo->query("SELECT COUNT(*) FROM `articles`")->fetchColumn(),
        'downloads' => (int)$pdo->query("SELECT COUNT(*) FROM `downloads`")->fetchColumn(),
        'projects' => (int)$pdo->query("SELECT COUNT(*) FROM `projects`")->fetchColumn(),
        'tech_stack_items' => (int)$pdo->query("SELECT COUNT(*) FROM `tech_stack_items`")->fetchColumn(),
        'notifications' => (int)$pdo->query("SELECT COUNT(*) FROM `notifications`")->fetchColumn(),
        'media' => (int)$pdo->query("SELECT COUNT(*) FROM `media`")->fetchColumn(),
        'users' => (int)$pdo->query("SELECT COUNT(*) FROM `users`")->fetchColumn(),
    ];

    echo json_encode([
        'status' => 'success',
        'message' => 'Database migrations verified and synchronized.',
        'migrations' => $migResult,
        'records' => $counts,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
    ], JSON_PRETTY_PRINT);
}
