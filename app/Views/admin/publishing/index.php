<?php
$pub = (string)$publication;
$isTech = $pub === 'technojournal';
?>
<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Publishing</div>
        <h1 class="admin-page-title"><?= e($pubLabel) ?></h1>
        <p class="admin-page-subtitle">
            <?= $isTech ? 'Technology publication articles. Shares the same database as TechnoJournal Studio.' : 'Personal editorial blog entries, reflections, and announcements.' ?>
        </p>
    </div>
    <div class="admin-page-actions">
        <?php if ($isTech): ?>
            <a href="<?= e(url('technojournal/manage')) ?>" class="btn-admin btn-admin-outline">Open Studio &nearr;</a>
        <?php endif; ?>
        <a href="<?= e(url("admin/publishing/{$pub}/create")) ?>" class="btn-admin btn-admin-primary">+ New Article</a>
    </div>
</header>

<div class="tj-status-tabs">
    <a href="<?= e(url("admin/publishing/{$pub}")) ?>" class="<?= $statusFilter === 'all' ? 'active' : '' ?>">All (<?= (int)($counts['all'] ?? 0) ?>)</a>
    <a href="<?= e(url("admin/publishing/{$pub}?status=published")) ?>" class="<?= $statusFilter === 'published' ? 'active' : '' ?>">Published (<?= (int)($counts['published'] ?? 0) ?>)</a>
    <a href="<?= e(url("admin/publishing/{$pub}?status=draft")) ?>" class="<?= $statusFilter === 'draft' ? 'active' : '' ?>">Drafts (<?= (int)($counts['draft'] ?? 0) ?>)</a>
    <a href="<?= e(url("admin/publishing/{$pub}?status=scheduled")) ?>" class="<?= $statusFilter === 'scheduled' ? 'active' : '' ?>">Scheduled (<?= (int)($counts['scheduled'] ?? 0) ?>)</a>
    <a href="<?= e(url("admin/publishing/{$pub}?status=archived")) ?>" class="<?= $statusFilter === 'archived' ? 'active' : '' ?>">Archived (<?= (int)($counts['archived'] ?? 0) ?>)</a>
</div>

<?php if (empty($articles)): ?>
    <div class="admin-card">
        <p class="admin-card-subtitle">No <?= e($pubLabel) ?> articles in this view yet.</p>
    </div>
<?php else: ?>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>Title</th><th>Category</th><th>Status</th><th>Visibility</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $art):
                    $viewUrl = $isTech ? url('technojournal/manage/preview/' . (int)$art['id']) : url('journal/' . $art['slug']);
                ?>
                <tr>
                    <td>
                        <strong><?= e($art['title']) ?></strong>
                        <?php if (!empty($art['is_featured'])): ?><span class="status-pill status-warning" style="margin-left:6px;">Featured</span><?php endif; ?>
                    </td>
                    <td><?= e($art['category_name'] ?? 'Uncategorized') ?></td>
                    <td><span class="status-pill status-<?= e($art['status']) ?>"><?= e(ucfirst((string)$art['status'])) ?></span></td>
                    <td><?= e(ucfirst((string)($art['visibility'] ?? 'public'))) ?></td>
                    <td style="font-family:var(--admin-font-mono);font-size:0.78rem;white-space:nowrap;">
                        <?= !empty($art['published_at']) ? e(date('M j, Y', strtotime((string)$art['published_at']))) : '—' ?>
                    </td>
                    <td>
                        <div class="tj-row-actions">
                            <a href="<?= e(url("admin/publishing/{$pub}/edit/" . (int)$art['id'])) ?>" class="btn-admin btn-admin-outline btn-admin-sm">Edit</a>
                            <a href="<?= e($viewUrl) ?>" class="btn-admin btn-admin-outline btn-admin-sm">Preview</a>
                            <form method="POST" action="<?= e(url("admin/publishing/{$pub}/publish/" . (int)$art['id'])) ?>" style="display:inline;margin:0;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm"><?= $art['status'] === 'published' ? 'Unpublish' : 'Publish' ?></button>
                            </form>
                            <form method="POST" action="<?= e(url("admin/publishing/{$pub}/delete/" . (int)$art['id'])) ?>" style="display:inline;margin:0;" onsubmit="return confirm('Delete this article?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
