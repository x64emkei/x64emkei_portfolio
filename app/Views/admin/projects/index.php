<header class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Projects</h1>
        <p class="admin-page-subtitle">Manage published software builds, featured showcase items, and technical specifications.</p>
    </div>
    <div class="admin-page-actions">
        <a href="<?= e(url('admin/projects/create')) ?>" class="btn-admin btn-admin-primary">+ New project</a>
    </div>
</header>

<div style="margin-bottom: 16px;">
    <span class="admin-count-pill"><?= count($projects ?? []) ?> projects</span>
</div>

<?php if (empty($projects)): ?>
    <div class="admin-card">
        <p class="admin-card-subtitle">No projects created yet. Click &ldquo;+ New project&rdquo; to publish your first build.</p>
    </div>
<?php else: ?>
    <!-- NON-CARD: Open Tailscale-style table directly on canvas -->
    <table class="admin-table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Project</th>
                <th>Category</th>
                <th>Metric / Status</th>
                <th>Visibility</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($projects as $proj): ?>
                <tr>
                    <td><span style="font-family: var(--admin-font-mono); font-size: 0.76rem; color: var(--admin-orange);"><?= e($proj['code_id']) ?></span></td>
                    <td>
                        <strong style="color: var(--admin-text);"><?= e($proj['title']) ?></strong><br>
                        <span style="font-size: 0.8rem; color: var(--admin-text-muted);"><?= e(substr((string)$proj['tagline'], 0, 75)) ?><?= strlen((string)$proj['tagline']) > 75 ? '…' : '' ?></span>
                    </td>
                    <td><span class="status-pill status-muted"><?= e($proj['category']) ?></span></td>
                    <td style="font-size: 0.82rem;"><?= e($proj['performance_metric'] ?: $proj['operational_status']) ?></td>
                    <td>
                        <?php if ($proj['is_published']): ?>
                            <span class="status-pill status-active">Published</span>
                        <?php else: ?>
                            <span class="status-pill status-draft">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: right; white-space: nowrap;">
                        <div style="display: inline-flex; gap: 6px;">
                            <a href="<?= e(url('admin/projects/' . $proj['id'] . '/edit')) ?>" class="btn-admin btn-admin-outline btn-admin-sm">Edit</a>
                            <form action="<?= e(url('admin/projects/' . $proj['id'] . '/delete')) ?>" method="POST" onsubmit="return confirm('Delete project <?= e($proj['title']) ?> permanently?');" style="margin: 0;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
