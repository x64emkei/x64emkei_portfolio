<?php
declare(strict_types=1);

/**
 * CLI Script: Run pending migrations and initialize clean content foundation.
 * Usage: php database/reset_clean.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only.');
}

require_once dirname(__DIR__) . '/bootstrap/autoload.php';
require_once dirname(__DIR__) . '/bootstrap/app.php';

use Database\Database;
use Database\MigrationRunner;
use Database\Seeders\CleanFoundationSeeder;

$pdo = Database::getConnection();

echo "[1/2] Running pending migrations...\n";
$runner = new MigrationRunner($pdo);
$migResult = $runner->run();
echo "  Status: {$migResult['status']}\n";
if (!empty($migResult['applied'])) {
    foreach ($migResult['applied'] as $m) {
        echo "  Applied: {$m}\n";
    }
}

echo "[2/2] Resetting old sample content & seeding clean foundation...\n";
$seeder = new CleanFoundationSeeder($pdo);
$summary = $seeder->run(true);
echo "  Cleared tables: " . implode(', ', $summary['cleared_tables']) . "\n";
echo "  Preserved users: {$summary['preserved_users']}\n";
echo "  Preserved media: {$summary['preserved_media']}\n";
echo "  Seeded pages: {$summary['pages']}\n";
echo "  Seeded starter sections: {$summary['sections']}\n";
echo "  Seeded Journal categories: {$summary['journal_categories']}\n";
echo "  Seeded TechnoJournal categories: {$summary['technojournal_categories']}\n";
echo "[DONE] Clean foundation ready.\n";
