<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Publishing</div>
        <h1 class="admin-page-title">Categories &amp; Tags</h1>
        <p class="admin-page-subtitle">Journal and TechnoJournal maintain separate categories and share tags.</p>
    </div>
</header>

<div class="console-cards-2" style="margin-bottom:24px;">
    <section class="admin-card">
        <h2 class="admin-card-title" style="margin-bottom:12px;">Journal Categories</h2>
        <form method="POST" action="<?= e(url('admin/publishing/categories')) ?>" style="margin-bottom:16px;">
            <?= csrf_field() ?>
            <input type="hidden" name="publication" value="journal">
            <div class="form-group"><input type="text" name="name" class="form-control" required placeholder="New Journal category"></div>
            <div class="form-group"><input type="text" name="description" class="form-control" placeholder="Description"></div>
            <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Add Journal Category</button>
        </form>
        <ul class="taxonomy-list">
            <?php foreach (($journalCategories ?? []) as $c): ?>
                <li>
                    <div><strong><?= e($c['name']) ?></strong><small style="display:block;color:var(--admin-text-muted);"><?= e($c['slug']) ?></small></div>
                    <form method="POST" action="<?= e(url('admin/publishing/categories/' . (int)$c['id'] . '/delete')) ?>" style="margin:0;" onsubmit="return confirm('Delete category?');">
                        <?= csrf_field() ?><button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Delete</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="admin-card">
        <h2 class="admin-card-title" style="margin-bottom:12px;">TechnoJournal Categories</h2>
        <form method="POST" action="<?= e(url('admin/publishing/categories')) ?>" style="margin-bottom:16px;">
            <?= csrf_field() ?>
            <input type="hidden" name="publication" value="technojournal">
            <div class="form-group"><input type="text" name="name" class="form-control" required placeholder="New TechnoJournal category"></div>
            <div class="form-group"><input type="text" name="description" class="form-control" placeholder="Description"></div>
            <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Add TechnoJournal Category</button>
        </form>
        <ul class="taxonomy-list">
            <?php foreach (($techCategories ?? []) as $c): ?>
                <li>
                    <div><strong><?= e($c['name']) ?></strong><small style="display:block;color:var(--admin-text-muted);"><?= e($c['slug']) ?></small></div>
                    <form method="POST" action="<?= e(url('admin/publishing/categories/' . (int)$c['id'] . '/delete')) ?>" style="margin:0;" onsubmit="return confirm('Delete category?');">
                        <?= csrf_field() ?><button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Delete</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>

<section class="admin-card">
    <h2 class="admin-card-title" style="margin-bottom:12px;">Tags</h2>
    <form method="POST" action="<?= e(url('admin/publishing/tags')) ?>" style="display:flex;gap:10px;margin-bottom:16px;max-width:420px;">
        <?= csrf_field() ?>
        <input type="text" name="name" class="form-control" required placeholder="New tag name">
        <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Add</button>
    </form>
    <div class="tj-chip-list">
        <?php if (empty($allTags)): ?>
            <p class="muted-note">No tags yet.</p>
        <?php else: ?>
            <?php foreach ($allTags as $t): ?>
                <span class="taxonomy-tag-item">
                    #<?= e($t['name']) ?> (<?= (int)($t['usage_count'] ?? 0) ?>)
                    <form method="POST" action="<?= e(url('admin/publishing/tags/' . (int)$t['id'] . '/delete')) ?>" style="display:inline;margin:0;">
                        <?= csrf_field() ?><button type="submit" title="Delete tag">&times;</button>
                    </form>
                </span>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
