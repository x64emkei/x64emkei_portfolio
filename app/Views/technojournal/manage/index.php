<div class="tj-manage-head">
    <div>
        <span class="tj-kicker">TechnoJournal Management</span>
        <h1 class="tj-page-heading">Publications Studio</h1>
    </div>
    <div class="tj-manage-actions">
        <a href="<?= e(url('technojournal/manage/taxonomies')) ?>" class="btn-admin btn-admin-outline">Categories &amp; Tags</a>
        <a href="<?= e(url('technojournal/manage/create')) ?>" class="btn-admin btn-admin-primary">+ Create Article</a>
    </div>
</div>

<div class="tj-status-tabs">
    <a href="<?= e(url('technojournal/manage')) ?>" class="<?= $statusFilter === 'all' ? 'active' : '' ?>">All (<?= (int)($counts['all'] ?? 0) ?>)</a>
    <a href="<?= e(url('technojournal/manage?status=published')) ?>" class="<?= $statusFilter === 'published' ? 'active' : '' ?>">Published (<?= (int)($counts['published'] ?? 0) ?>)</a>
    <a href="<?= e(url('technojournal/manage?status=draft')) ?>" class="<?= $statusFilter === 'draft' ? 'active' : '' ?>">Drafts (<?= (int)($counts['draft'] ?? 0) ?>)</a>
    <a href="<?= e(url('technojournal/manage?status=scheduled')) ?>" class="<?= $statusFilter === 'scheduled' ? 'active' : '' ?>">Scheduled (<?= (int)($counts['scheduled'] ?? 0) ?>)</a>
    <a href="<?= e(url('technojournal/manage?status=archived')) ?>" class="<?= $statusFilter === 'archived' ? 'active' : '' ?>">Archived (<?= (int)($counts['archived'] ?? 0) ?>)</a>
</div>

<?php if (empty($articles)): ?>
    <div class="tj-empty-state">
        <h3>No articles found</h3>
        <p>Start writing your first technical publication on TechnoJournal.</p>
        <a href="<?= e(url('technojournal/manage/create')) ?>" class="btn-admin btn-admin-primary" style="margin-top:12px;">+ Create Article</a>
    </div>
<?php else: ?>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Visibility</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $art): ?>
                <tr>
                    <td>
                        <strong><?= e($art['title']) ?></strong>
                        <?php if (!empty($art['is_featured'])): ?>
                            <span class="status-pill status-warning" style="margin-left:6px;">Featured</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($art['category_name'] ?? 'Uncategorized') ?></td>
                    <td><span class="status-pill status-<?= e($art['status']) ?>"><?= e(ucfirst((string)$art['status'])) ?></span></td>
                    <td><?= e(ucfirst((string)($art['visibility'] ?? 'public'))) ?></td>
                    <td style="white-space:nowrap;font-family:var(--font-mono);font-size:0.78rem;">
                        <?= !empty($art['published_at']) ? e(date('M j, Y', strtotime((string)$art['published_at']))) : '—' ?>
                    </td>
                    <td>
                        <div class="tj-row-actions">
                            <a href="<?= e(url('technojournal/manage/edit/' . (int)$art['id'])) ?>" class="btn-admin btn-admin-outline btn-admin-sm">Edit</a>
                            <a href="<?= e(url('technojournal/manage/preview/' . (int)$art['id'])) ?>" class="btn-admin btn-admin-outline btn-admin-sm">Preview</a>
                            <form method="POST" action="<?= e(url('technojournal/manage/publish/' . (int)$art['id'])) ?>" style="display:inline;margin:0;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm">
                                    <?= $art['status'] === 'published' ? 'Unpublish' : 'Publish' ?>
                                </button>
                            </form>
                            <form method="POST" action="<?= e(url('technojournal/manage/feature/' . (int)$art['id'])) ?>" style="display:inline;margin:0;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm">
                                    <?= !empty($art['is_featured']) ? 'Unfeature' : 'Feature' ?>
                                </button>
                            </form>
                            <form method="POST" action="<?= e(url('technojournal/manage/delete/' . (int)$art['id'])) ?>" style="display:inline;margin:0;" onsubmit="return confirm('Delete this TechnoJournal article?');">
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
