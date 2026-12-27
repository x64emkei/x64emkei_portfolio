<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Media;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\UploadService;
use App\Services\ViewRenderer;

class MediaController
{
    public function index(): void
    {
        $category = trim((string)($_GET['category'] ?? ''));
        $catFilter = array_key_exists($category, Media::CATEGORIES) ? $category : null;
        $mediaList = Media::byCategory($catFilter);

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.media.index', [
            'mediaList' => $mediaList,
            'categories' => Media::CATEGORIES,
            'activeCategory' => $catFilter ?? 'all',
            'totalStorage' => Media::totalStorageBytes(),
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function upload(): void
    {
        if (empty($_FILES['file']['name'])) {
            flash('error', 'No media file selected.');
            redirect('admin/media');
        }

        try {
            $uploader = new UploadService();
            $uploaded = $uploader->handleImageUpload($_FILES['file']);
            $category = (string)($_POST['category'] ?? 'general');
            if (!array_key_exists($category, Media::CATEGORIES)) {
                $category = 'general';
            }

            Media::create([
                'filename' => $uploaded['filename'],
                'original_name' => $uploaded['original_name'],
                'mime_type' => $uploaded['mime_type'],
                'file_size' => $uploaded['file_size'],
                'file_path' => $uploaded['file_path'],
                'alt_text' => trim((string)($_POST['alt_text'] ?? '')),
                'caption' => trim((string)($_POST['caption'] ?? '')),
                'category' => $category,
            ]);

            ActivityLog::record(AuthService::id(), 'MEDIA_UPLOAD', "Uploaded file: {$uploaded['original_name']} [{$category}]");
            flash('success', "Uploaded '{$uploaded['original_name']}'.");
        } catch (\Throwable $e) {
            flash('error', 'Upload rejected: ' . $e->getMessage());
        }

        redirect('admin/media');
    }

    public function listJson(): void
    {
        $category = trim((string)($_GET['category'] ?? ''));
        $catFilter = array_key_exists($category, Media::CATEGORIES) ? $category : null;
        $rows = Media::byCategory($catFilter);

        $data = array_map(static fn(array $m): array => [
            'id' => (int)$m['id'],
            'filename' => (string)$m['filename'],
            'original_name' => (string)$m['original_name'],
            'file_path' => (string)$m['file_path'],
            'url' => url((string)$m['file_path']),
            'alt_text' => (string)($m['alt_text'] ?? ''),
            'caption' => (string)($m['caption'] ?? ''),
            'category' => (string)($m['category'] ?? 'general'),
        ], $rows);

        json_response(['success' => true, 'data' => $data]);
    }

    public function uploadJson(): void
    {
        if (empty($_FILES['file']['name'])) {
            json_response(['success' => false, 'error' => 'No image selected.'], 400);
        }

        try {
            $uploader = new UploadService();
            $uploaded = $uploader->handleImageUpload($_FILES['file']);
            $category = (string)($_POST['category'] ?? 'general');
            if (!array_key_exists($category, Media::CATEGORIES)) {
                $category = 'general';
            }

            $alt = trim((string)($_POST['alt_text'] ?? $uploaded['original_name']));
            $caption = trim((string)($_POST['caption'] ?? ''));
            $id = Media::create([
                'filename' => $uploaded['filename'],
                'original_name' => $uploaded['original_name'],
                'mime_type' => $uploaded['mime_type'],
                'file_size' => $uploaded['file_size'],
                'file_path' => $uploaded['file_path'],
                'alt_text' => $alt,
                'caption' => $caption,
                'category' => $category,
            ]);

            ActivityLog::record(AuthService::id(), 'MEDIA_UPLOAD', "Uploaded file: {$uploaded['original_name']} [{$category}]");
            json_response([
                'success' => true,
                'id' => $id,
                'file_path' => $uploaded['file_path'],
                'url' => url($uploaded['file_path']),
                'alt_text' => $alt,
                'caption' => $caption,
            ]);
        } catch (\Throwable $e) {
            json_response(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function delete(int|string $id): void
    {
        $id = (int)$id;
        $item = Media::find($id);
        if ($item) {
            $uploader = new UploadService();
            $uploader->deleteFile((string)$item['filename']);
            Media::delete($id);
            ActivityLog::record(AuthService::id(), 'MEDIA_DELETE', "Deleted file: {$item['original_name']}");
            flash('success', 'Media asset deleted.');
        }
        redirect('admin/media');
    }
}
