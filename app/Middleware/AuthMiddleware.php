<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Services\AuthService;

class AuthMiddleware
{
    public static function handle(): void
    {
        if (AuthService::check()) {
            return;
        }

        $expectsJson = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (isset($_SERVER['HTTP_ACCEPT']) && str_contains((string)$_SERVER['HTTP_ACCEPT'], 'application/json'));

        if ($expectsJson) {
            json_response(['success' => false, 'error' => 'Authentication required.'], 401);
        }

        $requestUri = (string)($_SERVER['REQUEST_URI'] ?? '/admin/dashboard');
        $path = parse_url($requestUri, PHP_URL_PATH) ?: '/admin/dashboard';
        $baseDir = rtrim(dirname((string)($_SERVER['SCRIPT_NAME'] ?? '')), '/\\');
        if ($baseDir !== '' && $baseDir !== '.' && str_starts_with($path, $baseDir)) {
            $path = substr($path, strlen($baseDir)) ?: '/';
        }
        $next = '/' . ltrim($path, '/');

        flash('error', 'Please sign in as the site administrator to continue.');
        redirect('admin/login?next=' . rawurlencode($next));
    }
}
