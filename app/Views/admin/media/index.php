<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Media Library</div>
        <h1 class="admin-page-title">Shared Media Assets</h1>
        <p class="admin-page-subtitle">One shared media library powering profile photos, project screenshots, page sections, Journal, and TechnoJournal. <?= round(((int)($totalStorage ?? 0)) / 1048576, 2) ?> MB used.</p>
    </div>
</header>

<section class="admin-card" style="margin-bottom:24px;">
    <h2 class="admin-card-title" style="margin-bottom:14px;">Upload Asset</h2>
    <form method="POST" action="<?= e(url('admin/media/upload')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="mFile">Image File (JPEG, PNG, WebP, GIF, SVG — max 8 MB) *</label>
                <input type="file" id="mFile" name="file" accept="image/*" required class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label" for="mCat">Category</label>
                <select id="mCat" name="category" class="form-control">
                    <?php foreach (($categories ?? \App\Models\Media::CATEGORIES) as $k => $lbl): ?>
                        <option value="<?= e($k) ?>"><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="editor-row-2">
            <div class="form-group"><label class="form-label" for="mAlt">Alt Text</label><input type="text" id="mAlt" name="alt_text" class="form-control" placeholder="Descriptive alt text"></div>
            <div class="form-group"><label class="form-label" for="mCap">Caption (optional)</label><input type="text" id="mCap" name="caption" class="form-control" placeholder="Optional caption"></div>
        </div>
        <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Upload to Library</button>
    </form>
</section>

<div class="tj-status-tabs">
    <a href="<?= e(url('admin/media')) ?>" class="<?= ($activeCategory ?? 'all') === 'all' ? 'active' : '' ?>">All</a>
    <?php foreach (($categories ?? \App\Models\Media::CATEGORIES) as $k => $lbl): ?>
        <a href="<?= e(url('admin/media?category=' . $k)) ?>" class="<?= ($activeCategory ?? '') === $k ? 'active' : '' ?>"><?= e($lbl) ?></a>
    <?php endforeach; ?>
</div>

<?php if (empty($mediaList)): ?>
    <div class="admin-card"><p class="muted-note">No uploaded assets in this category yet.</p></div>
<?php else: ?>
    <div class="media-admin-grid">
        <?php foreach ($mediaList as $item): ?>
            <div class="media-admin-card">
                <div class="media-admin-thumb">
                    <img src="<?= e(url((string)$item['file_path'])) ?>" alt="<?= e($item['alt_text'] ?: $item['original_name']) ?>" loading="lazy">
                </div>
                <div class="media-admin-meta">
                    <strong title="<?= e($item['original_name']) ?>"><?= e($item['original_name']) ?></strong>
                    <div class="media-admin-sub"><?= e(ucfirst((string)($item['category'] ?? 'general'))) ?> &middot; <?= round(((int)$item['file_size']) / 1024, 1) ?> KB</div>
                    <input type="text" readonly class="form-control media-path-copy" value="<?= e($item['file_path']) ?>" onclick="this.select()">
                    <form method="POST" action="<?= e(url('admin/media/' . (int)$item['id'] . '/delete')) ?>" onsubmit="return confirm('Delete this asset from disk and database?');" style="margin-top:8px;">
                        <?= csrf_field() ?><button type="submit" class="btn-admin btn-admin-danger btn-admin-sm" style="width:100%;justify-content:center;">Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
