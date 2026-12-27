<?php
declare(strict_types=1);

/**
 * Local development router for PHP's built-in server:
 *   php -S 127.0.0.1:8088 scripts/dev_router.php
 *
 * Serves static public assets directly, blocks private directories/files,
 * and forwards all clean URLs to index.php.
 */

$root = dirname(__DIR__);
$uriPath = rawurldecode((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'));
$normalized = '/' . ltrim($uriPath, '/');

// Block private application folders and sensitive dotfiles/configs
$blockedPrefixes = [
    '/app/',
    '/bootstrap/',
    '/config/',
    '/database/',
    '/routes/',
    '/scripts/',
    '/tests/',
    '/storage/logs/',
    '/storage/cache/',
    '/storage/backups/',
    '/storage/downloads/',
];
foreach ($blockedPrefixes as $prefix) {
    if (str_starts_with(strtolower($normalized), $prefix)) {
        http_response_code(403);
        echo '403 Forbidden';
        return true;
    }
}

$basename = basename($normalized);
if ($basename !== '' && (str_starts_with($basename, '.') || preg_match('/\.(env|sql|md|lock|log)$/i', $basename) === 1)) {
    http_response_code(403);
    echo '403 Forbidden';
    return true;
}

// Serve existing static files directly (CSS, JS, images, uploaded media, etc.)
$fullPath = realpath($root . $normalized);
if ($fullPath !== false && is_file($fullPath) && str_starts_with($fullPath, realpath($root) ?: $root)) {
    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    if ($ext !== 'php') {
        return false; // Let PHP built-in server serve the static file
    }
}

// Forward everything else to the front controller
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $root . '/index.php';
return true;
