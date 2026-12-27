<?php
$techList = json_decode((string)($project['technologies_json'] ?? '[]'), true) ?: [];
$featList = json_decode((string)($project['features_json'] ?? '[]'), true) ?: [];
?>
<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Content Management / Projects</div>
        <h1 class="admin-page-title">Edit Project</h1>
    </div>
    <a href="<?= e(url('admin/projects')) ?>" class="btn-admin btn-admin-outline">&larr; Back to Projects</a>
</header>

<form method="POST" action="<?= e(url('admin/projects/' . (int)$project['id'] . '/edit')) ?>" enctype="multipart/form-data" class="admin-card" style="max-width:920px;">
    <?= csrf_field() ?>
    <div class="editor-row-2">
        <div class="form-group"><label class="form-label" for="pTitle">Project Title *</label><input type="text" id="pTitle" name="title" class="form-control" required value="<?= e($project['title']) ?>"></div>
        <div class="form-group"><label class="form-label" for="pSlug">Slug</label><input type="text" id="pSlug" name="slug" class="form-control" value="<?= e($project['slug']) ?>"></div>
    </div>
    <div class="editor-row-2">
        <div class="form-group">
            <label class="form-label" for="pCat">Category</label>
            <select id="pCat" name="category" class="form-control">
                <?php foreach (($categories ?? \App\Models\Project::CATEGORIES) as $k => $lbl): ?>
                    <option value="<?= e($k) ?>" <?= ($project['category'] ?? '') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="pStatus">Development Status</label>
            <select id="pStatus" name="operational_status" class="form-control">
                <?php foreach (($statuses ?? \App\Models\Project::STATUSES) as $st): ?>
                    <option value="<?= e($st) ?>" <?= ($project['operational_status'] ?? '') === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="form-group"><label class="form-label" for="pTagline">Short Summary / Tagline</label><input type="text" id="pTagline" name="tagline" class="form-control" value="<?= e($project['tagline'] ?? '') ?>"></div>
    <div class="form-group"><label class="form-label" for="pDesc">Full Description (Markdown)</label><textarea id="pDesc" name="description" class="form-control markdown-editor" rows="8"><?= e($project['description'] ?? '') ?></textarea></div>
    <div class="editor-row-2">
        <div class="form-group"><label class="form-label" for="pTech">Technologies (comma-separated)</label><input type="text" id="pTech" name="technologies_text" class="form-control" value="<?= e(implode(', ', $techList)) ?>"></div>
        <div class="form-group"><label class="form-label" for="pEnv">Environment / Context</label><input type="text" id="pEnv" name="environment" class="form-control" value="<?= e($project['environment'] ?? '') ?>"></div>
    </div>
    <div class="form-group"><label class="form-label" for="pFeat">Key Highlights (one per line)</label><textarea id="pFeat" name="features_text" class="form-control" rows="4"><?= e(implode("\n", $featList)) ?></textarea></div>
    <div class="editor-row-2">
        <div class="form-group"><label class="form-label" for="pGh">Repository URL</label><input type="url" id="pGh" name="github_url" class="form-control" value="<?= e($project['github_url'] ?? '') ?>"></div>
        <div class="form-group"><label class="form-label" for="pDemo">Live Demo URL</label><input type="url" id="pDemo" name="demo_url" class="form-control" value="<?= e($project['demo_url'] ?? '') ?>"></div>
    </div>
    <div class="editor-row-2">
        <div class="form-group"><label class="form-label" for="pExt">External Link</label><input type="url" id="pExt" name="external_url" class="form-control" value="<?= e($project['external_url'] ?? '') ?>"></div>
        <div class="form-group"><label class="form-label" for="pOrder">Display Order</label><input type="number" id="pOrder" name="display_order" class="form-control" value="<?= (int)($project['display_order'] ?? 0) ?>"></div>
    </div>
    <div class="form-group">
        <label class="form-label" for="pImg">Project Image</label>
        <input type="hidden" name="media_id" id="pMediaId" value="<?= e((string)($project['media_id'] ?? '')) ?>">
        <div style="display:flex;gap:8px;margin-bottom:8px;">
            <input type="text" id="pImg" name="featured_image" class="form-control" value="<?= e($project['featured_image'] ?? '') ?>">
            <button type="button" class="btn-admin btn-admin-outline btn-admin-sm" data-open-media-picker data-target-path="pImg" data-target-id="pMediaId">Library</button>
        </div>
        <input type="file" name="featured_image_file" accept="image/*" class="form-control">
    </div>
    <div class="editor-row-2">
        <div class="form-group"><label class="form-label" for="pSeoT">SEO Title Override</label><input type="text" id="pSeoT" name="seo_title" class="form-control" value="<?= e($project['seo_title'] ?? '') ?>"></div>
        <div class="form-group"><label class="form-label" for="pSeoD">SEO Meta Description</label><input type="text" id="pSeoD" name="seo_description" class="form-control" value="<?= e($project['seo_description'] ?? '') ?>"></div>
    </div>
    <div style="display:flex;gap:18px;margin-bottom:18px;">
        <label class="editor-check"><input type="checkbox" name="is_published" value="1" <?= !empty($project['is_published']) ? 'checked' : '' ?>><span>Published</span></label>
        <label class="editor-check"><input type="checkbox" name="is_featured" value="1" <?= !empty($project['is_featured']) ? 'checked' : '' ?>><span>Featured on Home</span></label>
    </div>
    <button type="submit" class="btn-admin btn-admin-primary">Save Changes</button>
</form>

<?php require dirname(__DIR__) . '/partials/media_picker.php'; ?>
