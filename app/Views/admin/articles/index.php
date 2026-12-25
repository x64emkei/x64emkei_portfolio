<header class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Journal Articles</h1>
        <p class="admin-page-subtitle">Write, edit, categorize, and publish Markdown articles and technical notes.</p>
    </div>
    <div class="admin-page-actions">
        <a href="<?= url('admin/articles/create') ?>" class="btn-admin btn-admin-primary">+ New article</a>
    </div>
</header>

<div style="margin-bottom: 16px;">
    <span class="admin-count-pill"><?= count($articles ?? []) ?> articles</span>
</div>

<!-- NON-CARD: Open Tailscale-style table directly on canvas -->
<table class="admin-table">
    <thead>
        <tr>
            <th style="width: 56px;">ID</th>
            <th>Title &amp; Route</th>
            <th>Category</th>
            <th>Author</th>
            <th>Status</th>
            <th>Published</th>
            <th style="text-align: right;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($articles)): ?>
        <tr>
            <td colspan="7" style="text-align: center; color: var(--admin-text-muted); padding: 32px;">
                No journal articles have been added yet. Click &ldquo;+ New article&rdquo; to publish one.
            </td>
        </tr>
        <?php else: ?>
            <?php foreach ($articles as $art): ?>
            <tr>
                <td style="font-family: var(--admin-font-mono); color: var(--admin-text-muted);">#<?= e((string)$art['id']) ?></td>
                <td>
                    <strong style="color: var(--admin-text);"><?= e($art['title']) ?></strong>
                    <div style="font-family: var(--admin-font-mono); font-size: 0.72rem; color: var(--admin-text-muted); margin-top: 2px;">/journal/<?= e($art['slug']) ?></div>
                </td>
                <td><span class="status-pill status-muted"><?= e($art['category_name'] ?? 'Uncategorized') ?></span></td>
                <td style="font-size: 0.84rem;"><?= e($art['author_name'] ?? 'System') ?></td>
                <td>
                    <?php if ($art['status'] === 'published'): ?>
                        <span class="status-pill status-active">Published</span>
                    <?php elseif ($art['status'] === 'draft'): ?>
                        <span class="status-pill status-draft">Draft</span>
                    <?php else: ?>
                        <span class="status-pill status-muted">Archived</span>
                    <?php endif; ?>
                </td>
                <td style="font-family: var(--admin-font-mono); color: var(--admin-text-muted); font-size: 0.74rem; white-space: nowrap;">
                    <?= e($art['published_at'] ?? $art['created_at']) ?>
                </td>
                <td style="text-align: right; white-space: nowrap;">
                    <div style="display: inline-flex; gap: 6px;">
                        <a href="<?= url('journal/' . $art['slug']) ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin-outline btn-admin-sm">View</a>
                        <a href="<?= url('admin/articles/' . $art['id'] . '/edit') ?>" class="btn-admin btn-admin-outline btn-admin-sm">Edit</a>
                        <form method="POST" action="<?= url('admin/articles/' . $art['id'] . '/delete') ?>" style="margin: 0;" onsubmit="return confirm('Delete article #<?= e((string)$art['id']) ?>? This action is permanent.');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
