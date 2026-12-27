<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\ReusableBlock;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\ViewRenderer;

class ReusableBlocksController
{
    public function index(): void
    {
        $blocks = ReusableBlock::allOrdered();
        $renderer = new ViewRenderer();
        echo $renderer->render('admin.blocks.index', [
            'blocks' => $blocks,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function store(): void
    {
        $title = trim((string)($_POST['title'] ?? ''));
        if ($title === '') {
            flash('error', 'Block title is required.');
            redirect('admin/blocks');
        }
        try {
            ReusableBlock::createBlock([
                'block_key' => trim((string)($_POST['block_key'] ?? $title)),
                'title' => $title,
                'block_type' => trim((string)($_POST['block_type'] ?? 'rich_text')),
                'content_markdown' => (string)($_POST['content_markdown'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ]);
            ActivityLog::record(AuthService::id(), 'BLOCK_CREATE', "Created reusable block: {$title}");
            flash('success', "Reusable block '{$title}' created.");
        } catch (\Throwable) {
            flash('error', 'Could not create block (key must be unique).');
        }
        redirect('admin/blocks');
    }

    public function update(int|string $id): void
    {
        $id = (int)$id;
        $block = ReusableBlock::find($id);
        if (!$block) {
            flash('error', 'Reusable block not found.');
            redirect('admin/blocks');
        }
        ReusableBlock::updateBlock($id, [
            'block_key' => trim((string)($_POST['block_key'] ?? $block['block_key'])),
            'title' => trim((string)($_POST['title'] ?? $block['title'])),
            'block_type' => trim((string)($_POST['block_type'] ?? 'rich_text')),
            'content_markdown' => (string)($_POST['content_markdown'] ?? ''),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);
        ActivityLog::record(AuthService::id(), 'BLOCK_UPDATE', "Updated reusable block #{$id}.");
        flash('success', 'Reusable block updated.');
        redirect('admin/blocks');
    }

    public function delete(int|string $id): void
    {
        ReusableBlock::delete((int)$id);
        flash('success', 'Reusable block deleted.');
        redirect('admin/blocks');
    }
}
