<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\User;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\ViewRenderer;

/**
 * Single Owner / Administrator Account Management
 * Replaces multi-user RBAC administration. No public registration or extra accounts.
 */
class AccountController
{
    public function index(): void
    {
        $userId = (int)AuthService::id();
        $account = User::find($userId);

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.account.index', [
            'account' => $account,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function updateProfile(): void
    {
        $userId = (int)AuthService::id();
        $username = trim((string)($_POST['username'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));

        if (strlen($username) < 3 || !preg_match('/^[a-zA-Z0-9_-]+$/', $username)) {
            flash('error', 'Username must be at least 3 characters (letters, numbers, dash, underscore).');
            redirect('admin/account');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please provide a valid email address.');
            redirect('admin/account');
        }

        User::update($userId, ['username' => $username, 'email' => $email]);
        ActivityLog::record($userId, 'ACCOUNT_UPDATE', "Updated administrator account details ({$username}).");
        flash('success', 'Administrator account details updated.');
        redirect('admin/account');
    }

    public function updatePassword(): void
    {
        $userId = (int)AuthService::id();
        $account = User::find($userId);
        $current = (string)($_POST['current_password'] ?? '');
        $newPass = (string)($_POST['new_password'] ?? '');
        $confirm = (string)($_POST['new_password_confirmation'] ?? '');

        if (!$account || !password_verify($current, (string)$account['password_hash'])) {
            flash('error', 'Current password is incorrect.');
            redirect('admin/account');
        }
        if (strlen($newPass) < 8) {
            flash('error', 'New password must be at least 8 characters.');
            redirect('admin/account');
        }
        if ($newPass !== $confirm) {
            flash('error', 'New passwords do not match.');
            redirect('admin/account');
        }

        User::updatePassword($userId, $newPass);
        session_regenerate_id(true);
        ActivityLog::record($userId, 'PASSWORD_CHANGE', 'Administrator password updated.');
        flash('success', 'Password changed successfully.');
        redirect('admin/account');
    }
}
