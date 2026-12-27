<div class="tj-manage-head">
    <div>
        <span class="tj-kicker">TechnoJournal Management</span>
        <h1 class="tj-page-heading">Categories &amp; Tags</h1>
    </div>
    <a href="<?= e(url('technojournal/manage')) ?>" class="btn-admin btn-admin-outline">&larr; Back to Publications</a>
</div>

<div class="console-cards-2">
    <section class="editor-card">
        <h2 class="editor-card-title">TechnoJournal Categories</h2>
        <form method="POST" action="<?= e(url('technojournal/manage/categories')) ?>" style="margin-bottom:20px;">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label" for="tjCatName">New Category Name</label>
                <input type="text" id="tjCatName" name="name" class="form-control" required placeholder="e.g. Distributed Systems">
            </div>
            <div class="form-group">
                <label class="form-label" for="tjCatDesc">Description</label>
                <input type="text" id="tjCatDesc" name="description" class="form-control" placeholder="Short description">
            </div>
            <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Add Category</button>
        </form>

        <ul class="taxonomy-list">
            <?php foreach (($allCategories ?? []) as $cat): ?>
                <li>
                    <div>
                        <strong><?= e($cat['name']) ?></strong>
                        <small style="display:block;color:var(--admin-text-muted);"><?= e($cat['slug']) ?></small>
                    </div>
                    <form method="POST" action="<?= e(url('technojournal/manage/categories/' . (int)$cat['id'] . '/delete')) ?>" onsubmit="return confirm('Delete category?');" style="margin:0;">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Delete</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="editor-card">
        <h2 class="editor-card-title">Shared Article Tags</h2>
        <form method="POST" action="<?= e(url('technojournal/manage/tags')) ?>" style="margin-bottom:20px;">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label" for="tjTagName">New Tag</label>
                <input type="text" id="tjTagName" name="name" class="form-control" required placeholder="e.g. WireGuard">
            </div>
            <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Add Tag</button>
        </form>

        <div class="tj-chip-list">
            <?php if (empty($allTags)): ?>
                <p class="muted-note">No tags created yet.</p>
            <?php else: ?>
                <?php foreach ($allTags as $t): ?>
                    <span class="taxonomy-tag-item">
                        #<?= e($t['name']) ?> (<?= (int)($t['usage_count'] ?? 0) ?>)
                        <form method="POST" action="<?= e(url('technojournal/manage/tags/' . (int)$t['id'] . '/delete')) ?>" style="display:inline;margin:0;">
                            <?= csrf_field() ?>
                            <button type="submit" title="Delete tag">&times;</button>
                        </form>
                    </span>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>
