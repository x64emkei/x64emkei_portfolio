<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Project;
use App\Models\Media;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\UploadService;
use App\Services\ViewRenderer;

class ProjectsController
{
    public function index(): void
    {
        $projects = Project::all('`display_order` ASC, `id` DESC');
        $renderer = new ViewRenderer();
        echo $renderer->render('admin.projects.index', [
            'projects' => $projects,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function create(): void
    {
        $renderer = new ViewRenderer();
        echo $renderer->render('admin.projects.create', [
            'categories' => Project::CATEGORIES,
            'statuses' => Project::STATUSES,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function store(): void
    {
        $title = trim((string)($_POST['title'] ?? ''));
        if ($title === '') {
            flash('error', 'Project title is required.');
            redirect('admin/projects/create');
        }

        $category = (string)($_POST['category'] ?? 'software-development');
        $slug = slugify((string)($_POST['slug'] ?? '') ?: $title);
        if (Project::findBySlug($slug)) {
            $slug .= '-' . substr(bin2hex(random_bytes(2)), 0, 4);
        }

        [$featuredImage, $mediaId] = $this->resolveProjectImage($title);

        $features = array_values(array_filter(array_map('trim', explode("\n", (string)($_POST['features_text'] ?? '')))));
        $technologies = array_values(array_filter(array_map('trim', explode(',', (string)($_POST['technologies_text'] ?? '')))));

        Project::create([
            'slug' => $slug,
            'code_id' => trim((string)($_POST['code_id'] ?? '')),
            'category' => $category,
            'filter_tag' => slugify($category),
            'title' => $title,
            'tagline' => trim((string)($_POST['tagline'] ?? '')),
            'environment' => trim((string)($_POST['environment'] ?? '')),
            'performance_metric' => trim((string)($_POST['performance_metric'] ?? '')),
            'operational_status' => trim((string)($_POST['operational_status'] ?? 'Active')),
            'description' => trim((string)($_POST['description'] ?? '')),
            'features_json' => json_encode($features),
            'technologies_json' => json_encode($technologies),
            'github_url' => trim((string)($_POST['github_url'] ?? '')),
            'demo_url' => trim((string)($_POST['demo_url'] ?? '')),
            'external_url' => trim((string)($_POST['external_url'] ?? '')),
            'seo_title' => trim((string)($_POST['seo_title'] ?? '')),
            'seo_description' => trim((string)($_POST['seo_description'] ?? '')),
            'featured_image' => $featuredImage,
            'media_id' => $mediaId,
            'display_order' => (int)($_POST['display_order'] ?? 0),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
        ]);

        ActivityLog::record(AuthService::id(), 'PROJECT_CREATE', "Created project: {$title}");
        flash('success', "Project '{$title}' created.");
        redirect('admin/projects');
    }

    public function edit(int|string $id): void
    {
        $project = Project::find((int)$id);
        if (!$project) {
            flash('error', 'Project not found.');
            redirect('admin/projects');
        }

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.projects.edit', [
            'project' => $project,
            'categories' => Project::CATEGORIES,
            'statuses' => Project::STATUSES,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function update(int|string $id): void
    {
        $id = (int)$id;
        $existing = Project::find($id);
        if (!$existing) {
            flash('error', 'Project not found.');
            redirect('admin/projects');
        }

        $title = trim((string)($_POST['title'] ?? $existing['title']));
        $category = (string)($_POST['category'] ?? $existing['category']);
        $slug = slugify((string)($_POST['slug'] ?? '') ?: $title);
        [$featuredImage, $mediaId] = $this->resolveProjectImage($title, (string)($existing['featured_image'] ?? ''), !empty($existing['media_id']) ? (int)$existing['media_id'] : null);

        $features = array_values(array_filter(array_map('trim', explode("\n", (string)($_POST['features_text'] ?? '')))));
        $technologies = array_values(array_filter(array_map('trim', explode(',', (string)($_POST['technologies_text'] ?? '')))));

        Project::update($id, [
            'slug' => $slug,
            'code_id' => trim((string)($_POST['code_id'] ?? '')),
            'category' => $category,
            'filter_tag' => slugify($category),
            'title' => $title,
            'tagline' => trim((string)($_POST['tagline'] ?? '')),
            'environment' => trim((string)($_POST['environment'] ?? '')),
            'performance_metric' => trim((string)($_POST['performance_metric'] ?? '')),
            'operational_status' => trim((string)($_POST['operational_status'] ?? 'Active')),
            'description' => trim((string)($_POST['description'] ?? '')),
            'features_json' => json_encode($features),
            'technologies_json' => json_encode($technologies),
            'github_url' => trim((string)($_POST['github_url'] ?? '')),
            'demo_url' => trim((string)($_POST['demo_url'] ?? '')),
            'external_url' => trim((string)($_POST['external_url'] ?? '')),
            'seo_title' => trim((string)($_POST['seo_title'] ?? '')),
            'seo_description' => trim((string)($_POST['seo_description'] ?? '')),
            'featured_image' => $featuredImage,
            'media_id' => $mediaId,
            'display_order' => (int)($_POST['display_order'] ?? 0),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
        ]);

        ActivityLog::record(AuthService::id(), 'PROJECT_UPDATE', "Updated project: {$title}");
        flash('success', "Project '{$title}' updated.");
        redirect('admin/projects');
    }

    public function delete(int|string $id): void
    {
        $id = (int)$id;
        $project = Project::find($id);
        if ($project) {
            Project::delete($id);
            ActivityLog::record(AuthService::id(), 'PROJECT_DELETE', "Deleted project: {$project['title']}");
            flash('success', 'Project deleted.');
        }
        redirect('admin/projects');
    }

    private function resolveProjectImage(string $title, string $defaultPath = '', ?int $defaultMediaId = null): array
    {
        $path = trim((string)($_POST['featured_image'] ?? $defaultPath));
        $mediaId = isset($_POST['media_id']) && $_POST['media_id'] !== '' ? (int)$_POST['media_id'] : $defaultMediaId;

        if (!empty($_FILES['featured_image_file']['name']) && ($_FILES['featured_image_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            try {
                $uploader = new UploadService();
                $stored = $uploader->handleImageUpload($_FILES['featured_image_file']);
                $mediaId = Media::create([
                    'filename' => $stored['filename'],
                    'original_name' => $stored['original_name'],
                    'mime_type' => $stored['mime_type'],
                    'file_size' => $stored['file_size'],
                    'file_path' => $stored['file_path'],
                    'alt_text' => $title,
                    'caption' => '',
                    'category' => 'project',
                ]);
                $path = $stored['file_path'];
            } catch (\Throwable $e) {
                flash('error', 'Image upload failed: ' . $e->getMessage());
            }
        }

        return [$path, $mediaId];
    }
}
