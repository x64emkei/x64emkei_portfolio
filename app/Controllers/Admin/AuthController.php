<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\User;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\MetadataService;
use App\Services\RateLimiter;
use App\Services\ViewRenderer;

class AuthController
{
    public function login(): void
    {
        try {
            if (User::count() === 0) {
                redirect('admin/setup');
            }
        } catch (\Throwable) {
            redirect('admin/setup');
        }

        $next = AuthService::safeRedirectTarget($_GET['next'] ?? null, 'admin/dashboard');
        if (AuthService::check()) {
            redirect($next);
        }

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.login', [
            'next' => $next,
            'meta' => MetadataService::forAdmin(),
        ]);
    }

    public function authenticate(): void
    {
        $limiter = new RateLimiter();
        $ip = client_ip();
        $rateKey = 'login_attempt_' . $ip;
        $next = AuthService::safeRedirectTarget($_POST['next'] ?? ($_GET['next'] ?? null), 'admin/dashboard');

        if ($limiter->tooManyAttempts($rateKey, 5, 900)) {
            $wait = $limiter->availableIn($rateKey);
            flash('error', 'Too many failed attempts. Try again in ' . ceil($wait / 60) . ' minute(s).');
            redirect('admin/login' . ($next !== 'admin/dashboard' ? '?next=' . rawurlencode('/' . $next) : ''));
        }

        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            flash('error', 'Enter your administrator username and password.');
            redirect('admin/login' . ($next !== 'admin/dashboard' ? '?next=' . rawurlencode('/' . $next) : ''));
        }

        if (!AuthService::attempt($username, $password)) {
            $attempts = $limiter->hit($rateKey, 900);
            $remaining = max(0, 5 - $attempts);
            flash('error', "Invalid credentials. Remaining attempts: {$remaining}.");
            redirect('admin/login' . ($next !== 'admin/dashboard' ? '?next=' . rawurlencode('/' . $next) : ''));
        }

        $limiter->clear($rateKey);
        flash('success', "Signed in as {$username}.");
        redirect($next);
    }

    public function setup(): void
    {
        try {
            if (User::count() > 0) {
                flash('error', 'Administrator account is already configured.');
                redirect('admin/login');
            }
        } catch (\Throwable) {
            flash('error', 'Database is unavailable. Please verify database setup.');
        }

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.setup', [
            'meta' => MetadataService::forAdmin(),
        ]);
    }

    public function createFirstAdmin(): void
    {
        if (User::count() > 0) {
            flash('error', 'Administrator account is already configured.');
            redirect('admin/login');
        }

        $username = trim((string)($_POST['username'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $passwordConfirm = (string)($_POST['password_confirmation'] ?? '');

        $errors = [];
        if (strlen($username) < 3 || !preg_match('/^[a-zA-Z0-9_-]+$/', $username)) {
            $errors[] = 'Username must be at least 3 characters (letters, numbers, dash, underscore).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }
        if ($password !== $passwordConfirm) {
            $errors[] = 'Passwords do not match.';
        }

        if (!empty($errors)) {
            flash('error', implode(' ', $errors));
            set_old_input(['username' => $username, 'email' => $email]);
            redirect('admin/setup');
        }

        $userId = User::create([
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
            'is_active' => 1,
        ]);

        ActivityLog::record($userId, 'INITIAL_SETUP', "Owner administrator account {$username} initialized.");
        AuthService::attempt($username, $password);

        flash('success', 'Administrator account created.');
        redirect('admin/dashboard');
    }

    public function logout(): void
    {
        AuthService::logout();
        flash('info', 'Signed out successfully.');
        redirect('/');
    }
}
