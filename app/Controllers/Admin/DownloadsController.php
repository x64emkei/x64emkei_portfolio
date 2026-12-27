<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Article;
use App\Models\Download;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\UploadService;
use App\Services\ViewRenderer;

class DownloadsController
{
    public function index(): void
    {
        $downloads = Download::allForAdmin(Article::PUB_JOURNAL);
        $journalArticles = Article::allForAdmin(Article::PUB_JOURNAL);
        $preselectArticleId = (int)($_GET['article_id'] ?? 0);

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.publishing.downloads', [
            'downloads' => $downloads,
            'journalArticles' => $journalArticles,
            'categories' => Download::CATEGORIES,
            'preselectArticleId' => $preselectArticleId,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function store(): void
    {
        $title = trim((string)($_POST['title'] ?? ''));
        if ($title === '') {
            flash('error', 'Download title is required.');
            redirect('admin/publishing/downloads');
        }

        $articleId = !empty($_POST['article_id']) ? (int)$_POST['article_id'] : null;
        if ($articleId !== null) {
            $art = Article::find($articleId);
            if (!$art || $art['publication'] !== Article::PUB_JOURNAL) {
                $articleId = null;
            }
        }

        $sourceType = ($_POST['source_type'] ?? 'upload') === 'external' ? 'external' : 'upload';
        $filename = null;
        $originalName = null;
        $mimeType = null;
        $fileSize = 0;
        $externalUrl = null;

        if ($sourceType === 'external') {
            $externalUrl = trim((string)($_POST['external_url'] ?? ''));
            if ($externalUrl === '' || preg_match('#^https?://#i', $externalUrl) !== 1 || !filter_var($externalUrl, FILTER_VALIDATE_URL)) {
                flash('error', 'Provide a valid http:// or https:// external download URL.');
                redirect('admin/publishing/downloads');
            }
        } else {
            if (empty($_FILES['download_file']['name'])) {
                flash('error', 'Please select a file to upload or switch source type to External URL.');
                redirect('admin/publishing/downloads');
            }
            try {
                $uploader = new UploadService();
                $stored = $uploader->handleDownloadUpload($_FILES['download_file']);
                $filename = $stored['filename'];
                $originalName = $stored['original_name'];
                $mimeType = $stored['mime_type'];
                $fileSize = $stored['file_size'];
            } catch (\Throwable $e) {
                flash('error', 'Upload failed: ' . $e->getMessage());
                redirect('admin/publishing/downloads');
            }
        }

        Download::createDownload([
            'publication' => Article::PUB_JOURNAL,
            'article_id' => $articleId,
            'title' => $title,
            'description' => (string)($_POST['description'] ?? ''),
            'category' => (string)($_POST['category'] ?? 'Resource'),
            'version_label' => (string)($_POST['version_label'] ?? ''),
            'source_type' => $sourceType,
            'filename' => $filename,
            'original_name' => $originalName,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'external_url' => $externalUrl,
            'is_featured' => !empty($_POST['is_featured']),
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
            'display_order' => (int)($_POST['display_order'] ?? 0),
            'created_by' => AuthService::id(),
        ]);

        ActivityLog::record(AuthService::id(), 'DOWNLOAD_CREATE', "Added Journal download: {$title}");
        flash('success', "Added download '{$title}'.");
        redirect('admin/publishing/downloads' . ($articleId ? '?article_id=' . $articleId : ''));
    }

    public function update(int|string $id): void
    {
        $id = (int)$id;
        $existing = Download::find($id);
        if (!$existing || $existing['publication'] !== Article::PUB_JOURNAL) {
            flash('error', 'Download record not found.');
            redirect('admin/publishing/downloads');
        }

        $title = trim((string)($_POST['title'] ?? $existing['title']));
        if ($title === '') {
            flash('error', 'Download title cannot be empty.');
            redirect('admin/publishing/downloads');
        }

        $articleId = !empty($_POST['article_id']) ? (int)$_POST['article_id'] : null;
        if ($articleId !== null) {
            $art = Article::find($articleId);
            if (!$art || $art['publication'] !== Article::PUB_JOURNAL) {
                $articleId = null;
            }
        }

        $sourceType = ($_POST['source_type'] ?? $existing['source_type']) === 'external' ? 'external' : 'upload';
        $filename = $existing['filename'];
        $originalName = $existing['original_name'];
        $mimeType = $existing['mime_type'];
        $fileSize = (int)$existing['file_size'];
        $externalUrl = trim((string)($_POST['external_url'] ?? $existing['external_url'] ?? ''));

        if ($sourceType === 'upload' && !empty($_FILES['download_file']['name'])) {
            try {
                $uploader = new UploadService();
                $stored = $uploader->handleDownloadUpload($_FILES['download_file']);
                if (!empty($existing['filename'])) {
                    $uploader->deleteDownloadFile((string)$existing['filename']);
                }
                $filename = $stored['filename'];
                $originalName = $stored['original_name'];
                $mimeType = $stored['mime_type'];
                $fileSize = $stored['file_size'];
            } catch (\Throwable $e) {
                flash('error', 'Replacement upload failed: ' . $e->getMessage());
                redirect('admin/publishing/downloads');
            }
        }

        Download::updateDownload($id, [
            'article_id' => $articleId,
            'title' => $title,
            'description' => (string)($_POST['description'] ?? ''),
            'category' => (string)($_POST['category'] ?? $existing['category']),
            'version_label' => (string)($_POST['version_label'] ?? ''),
            'source_type' => $sourceType,
            'filename' => $filename,
            'original_name' => $originalName,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'external_url' => $externalUrl,
            'is_featured' => !empty($_POST['is_featured']),
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
            'display_order' => (int)($_POST['display_order'] ?? $existing['display_order']),
        ]);

        ActivityLog::record(AuthService::id(), 'DOWNLOAD_UPDATE', "Updated download #{$id}: {$title}");
        flash('success', "Updated download '{$title}'.");
        redirect('admin/publishing/downloads');
    }

    public function toggle(int|string $id): void
    {
        if (Download::togglePublished((int)$id)) {
            flash('success', 'Download visibility toggled.');
        }
        redirect('admin/publishing/downloads');
    }

    public function delete(int|string $id): void
    {
        $id = (int)$id;
        $item = Download::find($id);
        if ($item) {
            if (!empty($item['filename'])) {
                (new UploadService())->deleteDownloadFile((string)$item['filename']);
            }
            Download::delete($id);
            ActivityLog::record(AuthService::id(), 'DOWNLOAD_DELETE', "Deleted download: {$item['title']}");
            flash('success', "Deleted '{$item['title']}'.");
        }
        redirect('admin/publishing/downloads');
    }
}
