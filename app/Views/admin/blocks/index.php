<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Content Management</div>
        <h1 class="admin-page-title">Reusable Content Blocks</h1>
        <p class="admin-page-subtitle">Define shared Markdown blocks once and attach them to any page section.</p>
    </div>
</header>

<section class="admin-card" style="margin-bottom:24px;">
    <h2 class="admin-card-title" style="margin-bottom:14px;">Create Reusable Block</h2>
    <form method="POST" action="<?= e(url('admin/blocks')) ?>">
        <?= csrf_field() ?>
        <div class="editor-row-2">
            <div class="form-group"><label class="form-label" for="blkTitle">Title *</label><input type="text" id="blkTitle" name="title" class="form-control" required placeholder="e.g. Availability Notice"></div>
            <div class="form-group"><label class="form-label" for="blkKey">Unique Key</label><input type="text" id="blkKey" name="block_key" class="form-control" placeholder="availability-notice"></div>
        </div>
        <div class="form-group"><label class="form-label" for="blkMd">Content (Markdown)</label><textarea id="blkMd" name="content_markdown" class="form-control markdown-editor" rows="5"></textarea></div>
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <label class="editor-check" style="margin:0;"><input type="checkbox" name="is_active" value="1" checked><span>Active</span></label>
            <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Create Block</button>
        </div>
    </form>
</section>

<section class="admin-card">
    <h2 class="admin-card-title" style="margin-bottom:14px;">Saved Blocks (<?= count($blocks ?? []) ?>)</h2>
    <?php if (empty($blocks)): ?>
        <p class="muted-note">No reusable blocks yet.</p>
    <?php else: ?>
        <?php foreach ($blocks as $b): ?>
            <div style="border:1px solid var(--admin-border);padding:16px;margin-bottom:14px;background:var(--admin-inset);">
                <form method="POST" action="<?= e(url('admin/blocks/' . (int)$b['id'] . '/update')) ?>">
                    <?= csrf_field() ?>
                    <div class="editor-row-2">
                        <div class="form-group"><label class="form-label">Title</label><input type="text" name="title" class="form-control" value="<?= e($b['title']) ?>" required></div>
                        <div class="form-group"><label class="form-label">Key</label><input type="text" name="block_key" class="form-control" value="<?= e($b['block_key']) ?>" required></div>
                    </div>
                    <div class="form-group"><label class="form-label">Markdown</label><textarea name="content_markdown" class="form-control markdown-editor" rows="4"><?= e($b['content_markdown'] ?? '') ?></textarea></div>
                    <div style="display:flex;gap:10px;align-items:center;justify-content:space-between;">
                        <label class="editor-check" style="margin:0;"><input type="checkbox" name="is_active" value="1" <?= !empty($b['is_active']) ? 'checked' : '' ?>><span>Active</span></label>
                        <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Save Block</button>
                    </div>
                </form>
                <form method="POST" action="<?= e(url('admin/blocks/' . (int)$b['id'] . '/delete')) ?>" style="margin-top:8px;text-align:right;" onsubmit="return confirm('Delete this reusable block?');">
                    <?= csrf_field() ?><button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
