<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Notification;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\ViewRenderer;

class NotificationsController
{
    public function index(): void
    {
        $notifications = Notification::allForAdmin();
        $renderer = new ViewRenderer();
        echo $renderer->render('admin.notifications.index', [
            'notifications' => $notifications,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function store(): void
    {
        $title = trim((string)($_POST['title'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));
        if ($title === '' || $message === '') {
            flash('error', 'Notification title and message are required.');
            redirect('admin/notifications');
        }

        Notification::createNotification([
            'type' => 'announcement',
            'source_publication' => 'manual',
            'label' => trim((string)($_POST['label'] ?? 'ANNOUNCEMENT')) ?: 'ANNOUNCEMENT',
            'title' => $title,
            'message' => $message,
            'link_url' => trim((string)($_POST['link_url'] ?? '')),
            'link_label' => trim((string)($_POST['link_label'] ?? 'Read more')) ?: 'Read more',
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'published_at' => !empty($_POST['published_at']) ? date('Y-m-d H:i:s', strtotime((string)$_POST['published_at'])) : date('Y-m-d H:i:s'),
            'expires_at' => !empty($_POST['expires_at']) ? date('Y-m-d H:i:s', strtotime((string)$_POST['expires_at'])) : null,
            'created_by' => AuthService::id(),
        ]);

        ActivityLog::record(AuthService::id(), 'NOTIFICATION_CREATE', "Created announcement: {$title}");
        flash('success', 'Announcement created.');
        redirect('admin/notifications');
    }

    public function update(int|string $id): void
    {
        $id = (int)$id;
        $existing = Notification::find($id);
        if (!$existing) {
            flash('error', 'Notification not found.');
            redirect('admin/notifications');
        }

        Notification::updateNotification($id, [
            'label' => trim((string)($_POST['label'] ?? $existing['label'])),
            'title' => trim((string)($_POST['title'] ?? $existing['title'])),
            'message' => trim((string)($_POST['message'] ?? $existing['message'])),
            'link_url' => trim((string)($_POST['link_url'] ?? '')),
            'link_label' => trim((string)($_POST['link_label'] ?? 'Read more')),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'published_at' => !empty($_POST['published_at']) ? date('Y-m-d H:i:s', strtotime((string)$_POST['published_at'])) : null,
            'expires_at' => !empty($_POST['expires_at']) ? date('Y-m-d H:i:s', strtotime((string)$_POST['expires_at'])) : null,
        ]);

        ActivityLog::record(AuthService::id(), 'NOTIFICATION_UPDATE', "Updated notification #{$id}.");
        flash('success', 'Notification updated.');
        redirect('admin/notifications');
    }

    public function toggle(int|string $id): void
    {
        $n = Notification::find((int)$id);
        if ($n) {
            Notification::update((int)$id, ['is_active' => empty($n['is_active']) ? 1 : 0]);
            flash('success', 'Notification visibility toggled.');
        }
        redirect('admin/notifications');
    }

    public function delete(int|string $id): void
    {
        Notification::delete((int)$id);
        ActivityLog::record(AuthService::id(), 'NOTIFICATION_DELETE', "Deleted notification #{$id}.");
        flash('success', 'Notification deleted.');
        redirect('admin/notifications');
    }
}
