<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\TechStackItem;
use App\Models\Media;
use App\Models\SiteSetting;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\TechIconRegistry;
use App\Services\UploadService;
use App\Services\ViewRenderer;

class TechStackController
{
    public function index(): void
    {
        $items = TechStackItem::allOrdered();
        $renderer = new ViewRenderer();
        echo $renderer->render('admin.tech_stack.index', [
            'items' => $items,
            'categories' => TechStackItem::CATEGORIES,
            'iconLabels' => TechIconRegistry::labels(),
            'stackHeading' => (string)(SiteSetting::get('tech_stack_heading') ?? 'Built With'),
            'stackIntro' => (string)(SiteSetting::get('tech_stack_intro') ?? 'Built with a combination of technologies, tools, and open-source software.'),
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function updateSettings(): void
    {
        $heading = trim((string)($_POST['tech_stack_heading'] ?? 'Built With')) ?: 'Built With';
        $intro = trim((string)($_POST['tech_stack_intro'] ?? ''));
        SiteSetting::set('tech_stack_heading', $heading, 'general', 'Heading for Website Technology Stack & Credits');
        SiteSetting::set('tech_stack_intro', $intro, 'general', 'Short introduction for Website Technology Stack & Credits');
        ActivityLog::record(AuthService::id(), 'TECH_STACK_SETTINGS', 'Updated Technology Stack heading and intro.');
        flash('success', 'Technology Stack heading and introduction saved.');
        redirect('admin/tech-stack');
    }

    public function store(): void
    {
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') {
            flash('error', 'Technology name is required.');
            redirect('admin/tech-stack');
        }

        [$iconUrl, $mediaId] = $this->resolveIcon($name);

        TechStackItem::createItem([
            'name' => $name,
            'category' => (string)($_POST['category'] ?? 'Backend'),
            'description' => (string)($_POST['description'] ?? ''),
            'official_url' => (string)($_POST['official_url'] ?? ''),
            'icon_key' => (string)($_POST['icon_key'] ?? 'generic'),
            'media_id' => $mediaId,
            'icon_url' => $iconUrl,
            'is_highlighted' => !empty($_POST['is_highlighted']),
            'is_enabled' => isset($_POST['is_enabled']) ? 1 : 0,
            'display_order' => (string)($_POST['display_order'] ?? ''),
        ]);

        ActivityLog::record(AuthService::id(), 'TECH_STACK_CREATE', "Added technology: {$name}");
        flash('success', "Added '{$name}' to Technology Stack.");
        redirect('admin/tech-stack');
    }

    public function update(int|string $id): void
    {
        $id = (int)$id;
        $existing = TechStackItem::find($id);
        if (!$existing) {
            flash('error', 'Technology entry not found.');
            redirect('admin/tech-stack');
        }

        $name = trim((string)($_POST['name'] ?? $existing['name']));
        if ($name === '') {
            flash('error', 'Technology name cannot be empty.');
            redirect('admin/tech-stack');
        }

        [$iconUrl, $mediaId] = $this->resolveIcon(
            $name,
            (string)($existing['icon_url'] ?? ''),
            !empty($existing['media_id']) ? (int)$existing['media_id'] : null
        );

        TechStackItem::updateItem($id, [
            'name' => $name,
            'category' => (string)($_POST['category'] ?? $existing['category']),
            'description' => (string)($_POST['description'] ?? ''),
            'official_url' => (string)($_POST['official_url'] ?? ''),
            'icon_key' => (string)($_POST['icon_key'] ?? $existing['icon_key']),
            'media_id' => $mediaId,
            'icon_url' => $iconUrl,
            'is_highlighted' => !empty($_POST['is_highlighted']),
            'is_enabled' => isset($_POST['is_enabled']) ? 1 : 0,
            'display_order' => (int)($_POST['display_order'] ?? $existing['display_order']),
        ]);

        ActivityLog::record(AuthService::id(), 'TECH_STACK_UPDATE', "Updated technology: {$name}");
        flash('success', "Updated '{$name}'.");
        redirect('admin/tech-stack');
    }

    public function toggle(int|string $id): void
    {
        if (TechStackItem::toggleEnabled((int)$id)) {
            flash('success', 'Technology visibility updated.');
        }
        redirect('admin/tech-stack');
    }

    public function highlight(int|string $id): void
    {
        if (TechStackItem::toggleHighlighted((int)$id)) {
            flash('success', 'Technology highlight status updated.');
        }
        redirect('admin/tech-stack');
    }

    public function move(int|string $id): void
    {
        $dir = (string)($_POST['direction'] ?? 'down');
        if (!in_array($dir, ['up', 'down'], true)) {
            $dir = 'down';
        }
        TechStackItem::move((int)$id, $dir);
        flash('success', 'Technology order updated.');
        redirect('admin/tech-stack');
    }

    public function delete(int|string $id): void
    {
        $item = TechStackItem::find((int)$id);
        if ($item) {
            TechStackItem::delete((int)$id);
            ActivityLog::record(AuthService::id(), 'TECH_STACK_DELETE', "Removed technology: {$item['name']}");
            flash('success', "Removed '{$item['name']}'.");
        }
        redirect('admin/tech-stack');
    }

    private function resolveIcon(string $name, string $defaultUrl = '', ?int $defaultMediaId = null): array
    {
        $iconUrl = array_key_exists('icon_url', $_POST) ? trim((string)$_POST['icon_url']) : $defaultUrl;
        $mediaId = array_key_exists('media_id', $_POST)
            ? ($_POST['media_id'] !== '' ? (int)$_POST['media_id'] : null)
            : $defaultMediaId;

        if (!empty($_FILES['icon_file']['name']) && ($_FILES['icon_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            try {
                $uploader = new UploadService();
                $stored = $uploader->handleImageUpload($_FILES['icon_file']);
                $mediaId = Media::create([
                    'filename' => $stored['filename'],
                    'original_name' => $stored['original_name'],
                    'mime_type' => $stored['mime_type'],
                    'file_size' => $stored['file_size'],
                    'file_path' => $stored['file_path'],
                    'alt_text' => $name . ' logo',
                    'caption' => '',
                    'category' => 'general',
                ]);
                $iconUrl = $stored['file_path'];
            } catch (\Throwable $e) {
                flash('error', 'Icon upload failed: ' . $e->getMessage());
            }
        }

        return [$iconUrl, $mediaId];
    }
}
