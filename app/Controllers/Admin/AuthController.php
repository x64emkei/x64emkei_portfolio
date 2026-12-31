<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Services\AuthService;
use App\Services\DatabaseHealthService;
use App\Services\MetadataService;
use App\Services\RateLimiter;
use App\Services\ViewRenderer;

class AuthController
{
    public function login(): void
    {
        $next = AuthService::safeRedirectTarget($_GET['next'] ?? null, 'admin/dashboard');
        $dbHealth = DatabaseHealthService::checkAuthReadiness();

        if ($dbHealth['accepting_users'] && AuthService::check()) {
            redirect($next);
        }

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.login', [
            'next' => $next,
            'dbHealth' => $dbHealth,
            'meta' => MetadataService::forAdmin(),
        ]);
    }

    public function authenticate(): void
    {
        $next = AuthService::safeRedirectTarget($_POST['next'] ?? ($_GET['next'] ?? null), 'admin/dashboard');
        $loginUrl = 'admin/login' . ($next !== 'admin/dashboard' ? '?next=' . rawurlencode('/' . $next) : '');

        $dbHealth = DatabaseHealthService::checkAuthReadiness();
        if (!$dbHealth['accepting_users']) {
            flash('error', $dbHealth['notice'] ?: 'Sign-in is currently unavailable.');
            redirect($loginUrl);
        }

        $limiter = new RateLimiter();
        $ip = client_ip();
        $rateKey = 'login_attempt_' . $ip;

        if ($limiter->tooManyAttempts($rateKey, 5, 900)) {
            $wait = $limiter->availableIn($rateKey);
            flash('error', 'Too many failed attempts. Try again in ' . ceil($wait / 60) . ' minute(s).');
            redirect($loginUrl);
        }

        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            flash('error', 'Enter your administrator username and password.');
            redirect($loginUrl);
        }

        if (!AuthService::attempt($username, $password)) {
            $attempts = $limiter->hit($rateKey, 900);
            $remaining = max(0, 5 - $attempts);
            flash('error', "Invalid credentials. Remaining attempts: {$remaining}.");
            redirect($loginUrl);
        }

        $limiter->clear($rateKey);
        flash('success', "Signed in as {$username}.");
        redirect($next);
    }

    public function logout(): void
    {
        AuthService::logout();
        flash('info', 'Signed out successfully.');
        redirect('/');
    }
}
