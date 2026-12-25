<div class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Assets</div>
        <h1 class="admin-page-title">Media Library</h1>
        <p class="admin-page-subtitle">Upload images, attach accessibility alt text, and copy asset paths for projects and articles.</p>
    </div>
    <div class="admin-page-actions">
        <span class="status-pill status-muted">Storage Used: <?= round(($totalStorage ?? 0) / 1048576, 2) ?> MB</span>
    </div>
</div>

<!-- Upload Card -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="admin-card-title">Upload New Media</h3>
        <span class="admin-card-subtitle">JPEG, PNG, WEBP, GIF, SVG &bull; Max 8 MB</span>
    </div>

    <form action="<?= e(url('admin/media/upload')) ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="layout-media-grid">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="file">Select File *</label>
                <input type="file" id="file" name="file" class="form-control" required accept="image/*">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="alt_text">Alt Text</label>
                <input type="text" id="alt_text" name="alt_text" class="form-control" placeholder="Descriptive image label">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="caption">Caption (Optional)</label>
                <input type="text" id="caption" name="caption" class="form-control" placeholder="Caption notes">
            </div>
            <button type="submit" class="btn-admin btn-admin-primary">&#8679; Upload</button>
        </div>
    </form>
</div>

<!-- Media Grid -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="admin-card-title">Stored Assets (<?= count($mediaList ?? []) ?>)</h3>
    </div>

    <?php if (empty($mediaList)): ?>
        <p class="admin-card-subtitle" style="padding: 16px 0;">No media files uploaded yet.</p>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 16px;">
            <?php foreach ($mediaList as $item): ?>
                <div style="background: var(--admin-inset); border: 1px solid var(--admin-border); border-radius: 5px; overflow: hidden; display: flex; flex-direction: column;">
                    <div style="height: 136px; background: #050608; display: flex; align-items: center; justify-content: center; overflow: hidden; border-bottom: 1px solid var(--admin-border);">
                        <img src="<?= e(url($item['file_path'])) ?>" alt="<?= e($item['alt_text'] ?? '') ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="padding: 12px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; gap: 8px;">
                        <div>
                            <div style="font-size: 0.82rem; color: var(--admin-text); font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= e($item['original_name']) ?>">
                                <?= e($item['original_name']) ?>
                            </div>
                            <div style="font-family: var(--admin-font-mono); font-size: 0.68rem; color: var(--admin-text-muted); margin-top: 2px;">
                                <?= e($item['mime_type']) ?> &bull; <?= round($item['file_size'] / 1024, 1) ?> KB
                            </div>
                            <input type="text" readonly value="<?= e(url($item['file_path'])) ?>" class="form-control" style="font-family: var(--admin-font-mono); font-size: 0.68rem; padding: 5px 8px; margin-top: 8px;" onclick="this.select();" aria-label="Asset URL">
                        </div>
                        <form action="<?= e(url('admin/media/' . $item['id'] . '/delete')) ?>" method="POST" onsubmit="return confirm('Delete this media file permanently?');" style="margin: 0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm" style="width: 100%;">Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
