<?php
declare(strict_types=1);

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
$runner = new MigrationRunner($pdo);
$mig = $runner->run();
echo 'MIGRATION: ' . json_encode($mig) . PHP_EOL;

$seeder = new CleanFoundationSeeder($pdo);
$inserted = $seeder->seedTechStack();
echo "SEEDED_TECH_STACK_ROWS={$inserted}" . PHP_EOL;
echo 'TOTAL_TECH_STACK_ROWS=' . $pdo->query('SELECT COUNT(*) FROM `tech_stack_items`')->fetchColumn() . PHP_EOL;
