<div class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Configuration</div>
        <h1 class="admin-page-title">Navigation Tree</h1>
        <p class="admin-page-subtitle">Customize primary public categories, child route labels, ordering, and enabled status.</p>
    </div>
    <div class="admin-page-actions">
        <form action="<?= e(url('admin/settings/navigation/reset')) ?>" method="POST" onsubmit="return confirm('Restore default 6-destination architecture?');" style="margin: 0;">
            <?= csrf_field() ?>
            <button type="submit" class="btn-admin btn-admin-danger">
                &#x21bb; Restore Defaults
            </button>
        </form>
    </div>
</div>

<form action="<?= e(url('admin/settings/navigation')) ?>" method="POST">
    <?= csrf_field() ?>

    <div style="display: flex; flex-direction: column; gap: 24px;">
        <?php $pNum = 0; foreach ($navigation as $pIdx => $primary): $pNum++; $pEnabled = array_key_exists('is_enabled', $primary) ? !empty($primary['is_enabled']) : !empty($primary['enabled']); ?>
            <div class="admin-card" style="border-left: 3px solid <?= ($primary['id'] === 'admin') ? 'var(--admin-magenta)' : 'var(--admin-cyan)' ?>;">
                <div class="admin-card-header" style="margin-bottom: 14px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="font-weight: 700; color: var(--admin-cyan); font-size: 1.1rem;"><?= sprintf('%02d', (int)($primary['order'] ?? $pNum)) ?></span>
                        <h3 class="admin-card-title" style="margin: 0;"><?= e($primary['label']) ?></h3>
                        <span style="font-size: 0.78rem; color: var(--admin-text-muted); font-family: var(--admin-font-mono);"><?= e($primary['route']) ?></span>
                    </div>
                    <div>
                        <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.8rem; color: var(--admin-text-secondary); cursor: pointer;">
                            <input type="checkbox" name="nav[<?= e($primary['id']) ?>][is_enabled]" value="1" <?= $pEnabled ? 'checked' : '' ?>>
                            <span>ENABLED</span>
                        </label>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 100px; gap: 16px; margin-bottom: 16px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">LABEL</label>
                        <input type="text" name="nav[<?= e($primary['id']) ?>][label]" class="form-control" value="<?= e($primary['label']) ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">ROUTE</label>
                        <input type="text" name="nav[<?= e($primary['id']) ?>][route]" class="form-control" value="<?= e($primary['route']) ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">ORDER</label>
                        <input type="number" name="nav[<?= e($primary['id']) ?>][order]" class="form-control" value="<?= (int)($primary['order'] ?? $pNum) ?>" required>
                    </div>
                </div>

                <!-- Child destinations -->
                <?php if (!empty($primary['children'])): ?>
                    <div style="background: var(--admin-inset); border: 1px solid var(--admin-border); border-radius: 4px; padding: 14px;">
                        <div style="font-size: 0.72rem; color: var(--admin-orange); font-family: var(--admin-font-mono); font-weight: 700; margin-bottom: 10px; text-transform: uppercase;">
                            Child Destinations (<?= count($primary['children']) ?>)
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <?php $cNum = 0; foreach ($primary['children'] as $cIdx => $child): $cNum++; $cEnabled = array_key_exists('is_enabled', $child) ? !empty($child['is_enabled']) : !empty($child['enabled']); ?>
                                <div style="display: grid; grid-template-columns: 2fr 3fr 70px 90px; gap: 12px; align-items: center;">
                                    <input type="text" name="nav[<?= e($primary['id']) ?>][children][<?= e($child['id']) ?>][label]" class="form-control" value="<?= e($child['label']) ?>" style="padding: 6px 10px; font-size: 0.82rem;" required>
                                    <input type="text" name="nav[<?= e($primary['id']) ?>][children][<?= e($child['id']) ?>][route]" class="form-control" value="<?= e($child['route']) ?>" style="padding: 6px 10px; font-size: 0.82rem;" required>
                                    <input type="number" name="nav[<?= e($primary['id']) ?>][children][<?= e($child['id']) ?>][order]" class="form-control" value="<?= (int)($child['order'] ?? $cNum) ?>" style="padding: 6px 10px; font-size: 0.82rem;" required>
                                    <label style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.75rem; color: var(--admin-text-secondary); margin: 0; cursor: pointer;">
                                        <input type="checkbox" name="nav[<?= e($primary['id']) ?>][children][<?= e($child['id']) ?>][is_enabled]" value="1" <?= $cEnabled ? 'checked' : '' ?>>
                                        <span>ACTIVE</span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="margin-top: 24px; text-align: right;">
        <button type="submit" class="btn-admin btn-admin-cyan" style="padding: 12px 28px; font-size: 0.88rem;">
            &#128190; SAVE NAVIGATION CONFIGURATION
        </button>
    </div>
</form>
