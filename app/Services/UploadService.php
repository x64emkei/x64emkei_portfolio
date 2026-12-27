<?php
declare(strict_types=1);

namespace App\Services;

use Exception;

class UploadService
{
    private string $uploadDir;
    private string $downloadsDir;
    private int $maxSize;
    private int $maxDownloadSize;
    private array $allowedMimes;

    /**
     * Strict allowlist mapping safe file extensions to permitted finfo MIME types.
     * Script/executable/HTML/SVG formats are strictly disallowed for downloads.
     */
    private const ALLOWED_DOWNLOAD_TYPES = [
        'pdf' => ['application/pdf'],
        'txt' => ['text/plain'],
        'md' => ['text/plain', 'text/markdown', 'text/x-markdown'],
        'csv' => ['text/plain', 'text/csv', 'application/csv'],
        'json' => ['text/plain', 'application/json'],
        'xml' => ['text/xml', 'application/xml', 'text/plain'],
        'zip' => ['application/zip', 'application/x-zip-compressed'],
        'tar' => ['application/x-tar'],
        'gz' => ['application/gzip', 'application/x-gzip'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
        'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip'],
        'png' => ['image/png'],
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'webp' => ['image/webp'],
    ];

    public function __construct(?string $uploadDir = null, ?int $maxSize = null, ?array $allowedMimes = null)
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $this->uploadDir = $uploadDir ?: ($config['uploads_path'] ?? dirname(__DIR__, 2) . '/storage/uploads');
        $this->downloadsDir = $config['downloads_path'] ?? dirname(__DIR__, 2) . '/storage/downloads';
        $this->maxSize = $maxSize ?: ($config['max_upload_size'] ?? 8388608); // 8MB
        $this->maxDownloadSize = (int)($config['max_download_size'] ?? 16777216); // 16MB
        $this->allowedMimes = $allowedMimes ?: ($config['allowed_image_mimes'] ?? [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
            'image/svg+xml',
        ]);

        $this->ensureUploadDirectory();
    }

    public function getDownloadsDir(): string
    {
        $this->ensureDownloadsDirectory();
        return $this->downloadsDir;
    }

    private function ensureUploadDirectory(): void
    {
        if (!is_dir($this->uploadDir)) {
            @mkdir($this->uploadDir, 0755, true);
        }

        $htaccess = $this->uploadDir . '/.htaccess';
        if (!file_exists($htaccess)) {
            $rules = "# Prevent script execution in uploads directory\n" .
                     "<FilesMatch \"\\.(php|phtml|php3|php4|php5|php7|php8|phps|cgi|pl|sh|py)$\">\n" .
                     "    Require all denied\n" .
                     "    Deny from all\n" .
                     "</FilesMatch>\n" .
                     "Options -Indexes -ExecCGI\n";
            @file_put_contents($htaccess, $rules);
        }
    }

    private function ensureDownloadsDirectory(): void
    {
        if (!is_dir($this->downloadsDir)) {
            @mkdir($this->downloadsDir, 0755, true);
        }
        $htaccess = $this->downloadsDir . '/.htaccess';
        if (!file_exists($htaccess)) {
            $rules = "# Deny all direct HTTP access to stored download files\n" .
                     "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n" .
                     "<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n" .
                     "Options -Indexes -ExecCGI\n";
            @file_put_contents($htaccess, $rules);
        }
    }

    public function handleImageUpload(array $file): array
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new Exception('Invalid upload parameters.');
        }

        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new Exception('Uploaded file exceeds maximum allowable size.');
            case UPLOAD_ERR_NO_FILE:
                throw new Exception('No file was uploaded.');
            default:
                throw new Exception('An error occurred during file upload.');
        }

        if ($file['size'] > $this->maxSize) {
            throw new Exception('File size exceeds the limit of ' . ($this->maxSize / 1048576) . ' MB.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $realMime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($realMime, $this->allowedMimes, true)) {
            throw new Exception('Forbidden file type. Only JPEG, PNG, WebP, GIF, and SVG images are permitted.');
        }

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            'image/svg+xml' => 'svg',
        ];
        $ext = $extensions[$realMime] ?? 'bin';

        if ($ext === 'svg') {
            $svgContent = file_get_contents($file['tmp_name']);
            if ($svgContent !== false && preg_match('/<script|<foreignObject|\bon[a-z]+\s*=|javascript:|data:text\/html|data:image\/svg\+xml/i', $svgContent)) {
                throw new Exception('Malicious SVG payload detected. Script execution is prohibited.');
            }
        }

        $safeName = 'media_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destination = $this->uploadDir . '/' . $safeName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new Exception('Failed to persist uploaded media to destination.');
        }

        @chmod($destination, 0644);

        return [
            'filename' => $safeName,
            'original_name' => basename((string)$file['name']),
            'mime_type' => (string)$realMime,
            'file_size' => (int)$file['size'],
            'file_path' => 'storage/uploads/' . $safeName,
            'full_path' => $destination,
        ];
    }

    public function handleDownloadUpload(array $file): array
    {
        $this->ensureDownloadsDirectory();

        if (!isset($file['error']) || is_array($file['error'])) {
            throw new Exception('Invalid download upload parameters.');
        }

        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new Exception('Uploaded file exceeds maximum server upload size.');
            case UPLOAD_ERR_NO_FILE:
                throw new Exception('No file was selected for upload.');
            default:
                throw new Exception('An error occurred while uploading the file.');
        }

        if ((int)$file['size'] > $this->maxDownloadSize) {
            throw new Exception('File exceeds the limit of ' . ($this->maxDownloadSize / 1048576) . ' MB.');
        }

        $originalName = basename((string)($file['name'] ?? ''));
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if ($ext === '' || !array_key_exists($ext, self::ALLOWED_DOWNLOAD_TYPES)) {
            throw new Exception('Unsupported file type. Allowed: PDF, TXT, MD, CSV, JSON, XML, ZIP, TAR, GZ, DOCX, XLSX, PPTX, PNG, JPG, WebP.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $realMime = (string)finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($realMime, self::ALLOWED_DOWNLOAD_TYPES[$ext], true)) {
            throw new Exception("File content MIME type ({$realMime}) does not match extension .{$ext}.");
        }

        $safeName = 'dl_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destination = $this->downloadsDir . '/' . $safeName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new Exception('Failed to save downloadable file.');
        }

        @chmod($destination, 0644);

        return [
            'filename' => $safeName,
            'original_name' => $originalName,
            'mime_type' => $realMime,
            'file_size' => (int)$file['size'],
        ];
    }

    public function deleteFile(string $filename): bool
    {
        $clean = basename($filename);
        $path = $this->uploadDir . '/' . $clean;
        if (is_file($path)) {
            return @unlink($path);
        }
        return false;
    }

    public function deleteDownloadFile(string $filename): bool
    {
        $clean = basename($filename);
        if ($clean === '') {
            return false;
        }
        $path = $this->downloadsDir . '/' . $clean;
        if (is_file($path)) {
            return @unlink($path);
        }
        return false;
    }
}
