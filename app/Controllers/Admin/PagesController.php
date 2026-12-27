<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Project;
use App\Models\Media;
use App\Models\ReusableBlock;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\SectionTemplateRegistry;
use App\Services\ViewRenderer;
use App\Services\HttpException;

class PagesController
{
    public function index(): void
    {
        $pages = Page::allOrdered();
        $renderer = new ViewRenderer();
        echo $renderer->render('admin.pages.index', [
            'pages' => $pages,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function edit(string $slug): void
    {
        $page = Page::findBySlug($slug);
        if (!$page) {
            throw new HttpException(404, "Page '{$slug}' not found.");
        }

        $sections = PageSection::forPage((int)$page['id'], false);
        $templates = SectionTemplateRegistry::all();
        $allProjects = Project::all('`display_order` ASC, `id` DESC');
        $allBlocks = ReusableBlock::activeAll();
        $allMedia = Media::byCategory(null);

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.pages.edit', [
            'page' => $page,
            'sections' => $sections,
            'templates' => $templates,
            'allProjects' => $allProjects,
            'allBlocks' => $allBlocks,
            'allMedia' => $allMedia,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function updateMeta(string $slug): void
    {
        $page = Page::findBySlug($slug);
        if (!$page) {
            throw new HttpException(404, "Page '{$slug}' not found.");
        }

        $title = trim((string)($_POST['title'] ?? $page['title']));
        if ($title === '') {
            flash('error', 'Page title cannot be empty.');
            redirect('admin/pages/' . $slug);
        }

        Page::updatePage((int)$page['id'], [
            'title' => $title,
            'subtitle' => trim((string)($_POST['subtitle'] ?? '')),
            'seo_title' => trim((string)($_POST['seo_title'] ?? '')),
            'seo_description' => trim((string)($_POST['seo_description'] ?? '')),
            'og_image' => trim((string)($_POST['og_image'] ?? '')),
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
        ]);

        ActivityLog::record(AuthService::id(), 'PAGE_UPDATE', "Updated page settings for {$slug}.");
        flash('success', "Saved page settings and SEO metadata for {$page['title']}.");
        redirect('admin/pages/' . $slug);
    }

    public function addSection(string $slug): void
    {
        $page = Page::findBySlug($slug);
        if (!$page) {
            throw new HttpException(404, "Page '{$slug}' not found.");
        }

        $templateType = (string)($_POST['template_type'] ?? 'custom_content');
        if (!SectionTemplateRegistry::exists($templateType)) {
            flash('error', 'Unknown section template type.');
            redirect('admin/pages/' . $slug);
        }

        $config = SectionTemplateRegistry::parseConfigFromPost($templateType, $_POST);
        PageSection::createSection([
            'page_id' => (int)$page['id'],
            'template_type' => $templateType,
            'title' => trim((string)($_POST['title'] ?? '')),
            'subtitle' => trim((string)($_POST['subtitle'] ?? '')),
            'body_markdown' => (string)($_POST['body_markdown'] ?? ''),
            'media_id' => !empty($_POST['media_id']) ? (int)$_POST['media_id'] : null,
            'image_url' => trim((string)($_POST['image_url'] ?? '')),
            'reusable_block_id' => !empty($_POST['reusable_block_id']) ? (int)$_POST['reusable_block_id'] : null,
            'layout_variant' => trim((string)($_POST['layout_variant'] ?? 'default')),
            'config' => $config,
            'is_enabled' => isset($_POST['is_enabled']) ? 1 : 1,
            'visibility' => (string)($_POST['visibility'] ?? 'public'),
        ]);

        ActivityLog::record(AuthService::id(), 'SECTION_CREATE', "Added {$templateType} section to {$slug}.");
        flash('success', "Added new section to {$page['title']}.");
        redirect('admin/pages/' . $slug);
    }

    public function updateSection(string $slug, int|string $id): void
    {
        $page = Page::findBySlug($slug);
        $section = PageSection::find((int)$id);
        if (!$page || !$section || (int)$section['page_id'] !== (int)$page['id']) {
            throw new HttpException(404, 'Section not found.');
        }

        $templateType = (string)$section['template_type'];
        $config = SectionTemplateRegistry::parseConfigFromPost($templateType, $_POST);

        PageSection::updateSection((int)$id, [
            'title' => trim((string)($_POST['title'] ?? '')),
            'subtitle' => trim((string)($_POST['subtitle'] ?? '')),
            'body_markdown' => (string)($_POST['body_markdown'] ?? ''),
            'media_id' => !empty($_POST['media_id']) ? (int)$_POST['media_id'] : null,
            'image_url' => trim((string)($_POST['image_url'] ?? '')),
            'reusable_block_id' => !empty($_POST['reusable_block_id']) ? (int)$_POST['reusable_block_id'] : null,
            'layout_variant' => trim((string)($_POST['layout_variant'] ?? 'default')),
            'config' => $config,
            'display_order' => (int)($_POST['display_order'] ?? $section['display_order']),
            'is_enabled' => isset($_POST['is_enabled']) ? 1 : 0,
            'visibility' => (string)($_POST['visibility'] ?? 'public'),
        ]);

        ActivityLog::record(AuthService::id(), 'SECTION_UPDATE', "Updated section #{$id} on {$slug}.");
        flash('success', 'Section updated.');
        redirect('admin/pages/' . $slug);
    }

    public function toggleSection(string $slug, int|string $id): void
    {
        $page = Page::findBySlug($slug);
        $section = PageSection::find((int)$id);
        if ($page && $section && (int)$section['page_id'] === (int)$page['id']) {
            PageSection::toggleEnabled((int)$id);
            flash('success', 'Section visibility updated.');
        }
        redirect('admin/pages/' . $slug);
    }

    public function moveSection(string $slug, int|string $id): void
    {
        $direction = (string)($_POST['direction'] ?? 'down');
        if (!in_array($direction, ['up', 'down'], true)) {
            $direction = 'down';
        }
        PageSection::move((int)$id, $direction);
        flash('success', 'Section order updated.');
        redirect('admin/pages/' . $slug);
    }

    public function deleteSection(string $slug, int|string $id): void
    {
        $page = Page::findBySlug($slug);
        $section = PageSection::find((int)$id);
        if ($page && $section && (int)$section['page_id'] === (int)$page['id']) {
            PageSection::delete((int)$id);
            ActivityLog::record(AuthService::id(), 'SECTION_DELETE', "Removed section #{$id} from {$slug}.");
            flash('success', 'Section removed.');
        }
        redirect('admin/pages/' . $slug);
    }
}
