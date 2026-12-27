<?php
use App\Models\Download;

$preselect = (int)($preselectArticleId ?? 0);
?>
<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Publishing / Journal</div>
        <h1 class="admin-page-title">Journal Downloads</h1>
        <p class="admin-page-subtitle">Upload downloadable resources or link external files, and optionally associate each download with a Journal article.</p>
    </div>
    <div class="admin-page-actions">
        <a href="<?= e(url('journal/downloads')) ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin-outline">View Public Page &nearr;</a>
    </div>
</header>

<section class="admin-card" style="margin-bottom:24px;">
    <h2 class="admin-card-title" style="margin-bottom:14px;">Add Download</h2>
    <form method="POST" action="<?= e(url('admin/publishing/downloads')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="dlTitle">Title *</label>
                <input type="text" id="dlTitle" name="title" class="form-control" required placeholder="e.g. Personal Planning Checklist (PDF)">
            </div>
            <div class="form-group">
                <label class="form-label" for="dlArticle">Associate with Journal Article (optional)</label>
                <select id="dlArticle" name="article_id" class="form-control">
                    <option value="">-- Standalone Journal Download --</option>
                    <?php foreach (($journalArticles ?? []) as $art): ?>
                        <option value="<?= (int)$art['id'] ?>" <?= $preselect === (int)$art['id'] ? 'selected' : '' ?>>
                            <?= e($art['title']) ?> [<?= e(ucfirst((string)$art['status'])) ?>]
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="dlCat">Category</label>
                <select id="dlCat" name="category" class="form-control">
                    <?php foreach (($categories ?? Download::CATEGORIES) as $c): ?>
                        <option value="<?= e($c) ?>"><?= e($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="dlVer">Version Label (optional)</label>
                <input type="text" id="dlVer" name="version_label" class="form-control" placeholder="e.g. v1.0">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="dlDesc">Description</label>
            <textarea id="dlDesc" name="description" class="form-control" rows="2" placeholder="Briefly describe what this file contains..."></textarea>
        </div>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="dlSourceType">Source Type</label>
                <select id="dlSourceType" name="source_type" class="form-control">
                    <option value="upload">Upload File (PDF, MD, TXT, CSV, JSON, ZIP, Office, Images)</option>
                    <option value="external">External URL</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="dlOrder">Display Order</label>
                <input type="number" id="dlOrder" name="display_order" class="form-control" value="0">
            </div>
        </div>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="dlFile">Upload File (max 16 MB)</label>
                <input type="file" id="dlFile" name="download_file" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label" for="dlExtUrl">External URL (if Source Type is External)</label>
                <input type="url" id="dlExtUrl" name="external_url" class="form-control" placeholder="https://example.com/resource.pdf">
            </div>
        </div>
        <div style="display:flex;gap:18px;align-items:center;justify-content:space-between;flex-wrap:wrap;">
            <div style="display:flex;gap:18px;">
                <label class="editor-check" style="margin:0;"><input type="checkbox" name="is_published" value="1" checked><span>Published</span></label>
                <label class="editor-check" style="margin:0;"><input type="checkbox" name="is_featured" value="1"><span>Featured</span></label>
            </div>
            <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">+ Add Download</button>
        </div>
    </form>
</section>

<section class="admin-section">
    <div class="admin-section-head">
        <h2 class="admin-section-title">Configured Downloads (<?= count($downloads ?? []) ?>)</h2>
    </div>

    <?php if (empty($downloads)): ?>
        <div class="admin-card"><p class="muted-note">No Journal downloads added yet.</p></div>
    <?php else: ?>
        <div class="pb-sections-list">
            <?php foreach ($downloads as $dl):
                $id = (int)$dl['id'];
                $pub = !empty($dl['is_published']);
                $ext = Download::fileExtension($dl);
                $size = ($dl['source_type'] ?? 'upload') === 'external' ? 'External' : Download::formatBytes((int)($dl['file_size'] ?? 0));
            ?>
            <details class="pb-section-card <?= $pub ? '' : 'pb-disabled' ?>">
                <summary class="pb-section-summary">
                    <div class="pb-summary-left">
                        <span class="pb-type-badge"><?= e($ext) ?></span>
                        <strong><?= e($dl['title']) ?></strong>
                        <span class="muted-note"><?= e($dl['category']) ?> &middot; <?= e($size) ?> &middot; <?= (int)($dl['download_count'] ?? 0) ?> dl</span>
                        <?php if (!empty($dl['article_title'])): ?>
                            <span class="status-pill status-scheduled">Article: <?= e($dl['article_title']) ?></span>
                        <?php endif; ?>
                        <?php if (!$pub): ?><span class="status-pill status-danger">Hidden</span><?php endif; ?>
                    </div>
                    <span class="pb-expand-hint">Edit</span>
                </summary>
                <div class="pb-section-body">
                    <div class="pb-quick-actions">
                        <a href="<?= e(url("journal/downloads/{$id}/file")) ?>" class="btn-admin btn-admin-outline btn-admin-sm" target="_blank" rel="noopener noreferrer">Test Download &darr;</a>
                        <form method="POST" action="<?= e(url("admin/publishing/downloads/{$id}/toggle")) ?>" style="display:inline;margin:0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm"><?= $pub ? 'Hide' : 'Publish' ?></button>
                        </form>
                        <form method="POST" action="<?= e(url("admin/publishing/downloads/{$id}/delete")) ?>" style="display:inline;margin:0;margin-left:auto;" onsubmit="return confirm('Delete this download?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Delete</button>
                        </form>
                    </div>

                    <form method="POST" action="<?= e(url("admin/publishing/downloads/{$id}/update")) ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="editor-row-2">
                            <div class="form-group"><label class="form-label">Title</label><input type="text" name="title" class="form-control" required value="<?= e($dl['title']) ?>"></div>
                            <div class="form-group">
                                <label class="form-label">Associated Article</label>
                                <select name="article_id" class="form-control">
                                    <option value="">-- Standalone --</option>
                                    <?php foreach (($journalArticles ?? []) as $art): ?>
                                        <option value="<?= (int)$art['id'] ?>" <?= (int)($dl['article_id'] ?? 0) === (int)$art['id'] ? 'selected' : '' ?>>
                                            <?= e($art['title']) ?> [<?= e(ucfirst((string)$art['status'])) ?>]
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="editor-row-2">
                            <div class="form-group">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-control">
                                    <?php foreach (($categories ?? Download::CATEGORIES) as $c): ?>
                                        <option value="<?= e($c) ?>" <?= ($dl['category'] ?? '') === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group"><label class="form-label">Version</label><input type="text" name="version_label" class="form-control" value="<?= e($dl['version_label'] ?? '') ?>"></div>
                        </div>
                        <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"><?= e($dl['description'] ?? '') ?></textarea></div>
                        <div class="editor-row-2">
                            <div class="form-group">
                                <label class="form-label">Source Type</label>
                                <select name="source_type" class="form-control">
                                    <option value="upload" <?= ($dl['source_type'] ?? 'upload') === 'upload' ? 'selected' : '' ?>>Uploaded File</option>
                                    <option value="external" <?= ($dl['source_type'] ?? '') === 'external' ? 'selected' : '' ?>>External URL</option>
                                </select>
                            </div>
                            <div class="form-group"><label class="form-label">Display Order</label><input type="number" name="display_order" class="form-control" value="<?= (int)($dl['display_order'] ?? 0) ?>"></div>
                        </div>
                        <div class="editor-row-2">
                            <div class="form-group"><label class="form-label">Replace File (optional)</label><input type="file" name="download_file" class="form-control"></div>
                            <div class="form-group"><label class="form-label">External URL</label><input type="url" name="external_url" class="form-control" value="<?= e($dl['external_url'] ?? '') ?>"></div>
                        </div>
                        <div style="display:flex;gap:18px;align-items:center;justify-content:space-between;">
                            <div style="display:flex;gap:18px;">
                                <label class="editor-check" style="margin:0;"><input type="checkbox" name="is_published" value="1" <?= $pub ? 'checked' : '' ?>><span>Published</span></label>
                                <label class="editor-check" style="margin:0;"><input type="checkbox" name="is_featured" value="1" <?= !empty($dl['is_featured']) ? 'checked' : '' ?>><span>Featured</span></label>
                            </div>
                            <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Save Changes</button>
                        </div>
                    </form>
                </div>
            </details>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
