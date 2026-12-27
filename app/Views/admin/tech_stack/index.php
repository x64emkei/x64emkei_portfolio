<?php
use App\Services\TechIconRegistry;
?>
<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Content Management</div>
        <h1 class="admin-page-title">Technology Stack &amp; Credits</h1>
        <p class="admin-page-subtitle">Manage the single shared list of verified technologies displayed in the footer across Portfolio, Journal, TechnoJournal, and the About page.</p>
    </div>
</header>

<!-- Section Heading & Introduction -->
<section class="admin-card" style="margin-bottom:24px;">
    <h2 class="admin-card-title" style="margin-bottom:14px;">Credits Heading &amp; Introduction</h2>
    <form method="POST" action="<?= e(url('admin/tech-stack/settings')) ?>">
        <?= csrf_field() ?>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="tsHeading">Section Heading</label>
                <input type="text" id="tsHeading" name="tech_stack_heading" class="form-control" value="<?= e($stackHeading ?? 'Built With') ?>" placeholder="Built With">
            </div>
            <div class="form-group">
                <label class="form-label" for="tsIntro">Short Introduction</label>
                <input type="text" id="tsIntro" name="tech_stack_intro" class="form-control" value="<?= e($stackIntro ?? '') ?>" placeholder="Built with a combination of technologies, tools, and open-source software.">
            </div>
        </div>
        <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Save Credits Text</button>
    </form>
</section>

<!-- Add Technology Form -->
<section class="admin-card" style="margin-bottom:24px;">
    <h2 class="admin-card-title" style="margin-bottom:14px;">Add Technology</h2>
    <form method="POST" action="<?= e(url('admin/tech-stack')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="newTechName">Name *</label>
                <input type="text" id="newTechName" name="name" class="form-control" required placeholder="e.g. PHP 8.2+">
            </div>
            <div class="form-group">
                <label class="form-label" for="newTechCat">Category</label>
                <select id="newTechCat" name="category" class="form-control">
                    <?php foreach (($categories ?? []) as $cat): ?>
                        <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="newTechUrl">Official Website URL</label>
                <input type="url" id="newTechUrl" name="official_url" class="form-control" placeholder="https://www.php.net/">
            </div>
            <div class="form-group">
                <label class="form-label" for="newTechIcon">Built-in SVG Icon</label>
                <select id="newTechIcon" name="icon_key" class="form-control">
                    <?php foreach (($iconLabels ?? []) as $k => $lbl): ?>
                        <option value="<?= e($k) ?>"><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="newTechDesc">Short Description</label>
            <input type="text" id="newTechDesc" name="description" class="form-control" maxlength="255" placeholder="How this technology is used on x64emkei">
        </div>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="newTechIconUrl">Custom Logo Path / Media Library (optional)</label>
                <input type="hidden" name="media_id" id="newTechMediaId" value="">
                <div style="display:flex;gap:8px;">
                    <input type="text" id="newTechIconUrl" name="icon_url" class="form-control" placeholder="Overrides built-in SVG if set">
                    <button type="button" class="btn-admin btn-admin-outline btn-admin-sm" data-open-media-picker data-target-path="newTechIconUrl" data-target-id="newTechMediaId">Library</button>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="newTechFile">Or Upload Logo / SVG</label>
                <input type="file" id="newTechFile" name="icon_file" accept="image/*" class="form-control">
            </div>
        </div>
        <div style="display:flex;gap:18px;align-items:center;flex-wrap:wrap;justify-content:space-between;">
            <div style="display:flex;gap:18px;flex-wrap:wrap;">
                <label class="editor-check" style="margin:0;"><input type="checkbox" name="is_enabled" value="1" checked><span>Enabled</span></label>
                <label class="editor-check" style="margin:0;"><input type="checkbox" name="is_highlighted" value="1"><span>Highlighted</span></label>
            </div>
            <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">+ Add Technology</button>
        </div>
    </form>
</section>

<!-- Existing Ordered Entries -->
<section class="admin-section">
    <div class="admin-section-head">
        <h2 class="admin-section-title">Configured Technologies (<?= count($items ?? []) ?>)</h2>
    </div>

    <?php if (empty($items)): ?>
        <div class="admin-card"><p class="muted-note">No technologies added yet.</p></div>
    <?php else: ?>
        <div class="pb-sections-list">
            <?php foreach ($items as $idx => $tech):
                $tid = (int)$tech['id'];
                $isEnabled = !empty($tech['is_enabled']);
                $isHl = !empty($tech['is_highlighted']);
            ?>
            <details class="pb-section-card <?= $isEnabled ? '' : 'pb-disabled' ?>">
                <summary class="pb-section-summary">
                    <div class="pb-summary-left">
                        <span class="pb-order-num">#<?= $idx + 1 ?></span>
                        <span style="display:inline-flex;align-items:center;color:var(--admin-text);"><?= TechIconRegistry::render($tech) ?></span>
                        <strong><?= e($tech['name']) ?></strong>
                        <span class="pb-type-badge"><?= e($tech['category']) ?></span>
                        <?php if ($isHl): ?><span class="status-pill status-scheduled">Highlighted</span><?php endif; ?>
                        <?php if (!$isEnabled): ?><span class="status-pill status-danger">Disabled</span><?php endif; ?>
                    </div>
                    <span class="pb-expand-hint">Edit</span>
                </summary>
                <div class="pb-section-body">
                    <div class="pb-quick-actions">
                        <form method="POST" action="<?= e(url("admin/tech-stack/{$tid}/move")) ?>" style="display:inline;margin:0;">
                            <?= csrf_field() ?><input type="hidden" name="direction" value="up">
                            <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm">&uarr; Up</button>
                        </form>
                        <form method="POST" action="<?= e(url("admin/tech-stack/{$tid}/move")) ?>" style="display:inline;margin:0;">
                            <?= csrf_field() ?><input type="hidden" name="direction" value="down">
                            <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm">&darr; Down</button>
                        </form>
                        <form method="POST" action="<?= e(url("admin/tech-stack/{$tid}/toggle")) ?>" style="display:inline;margin:0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm"><?= $isEnabled ? 'Disable' : 'Enable' ?></button>
                        </form>
                        <form method="POST" action="<?= e(url("admin/tech-stack/{$tid}/highlight")) ?>" style="display:inline;margin:0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm"><?= $isHl ? 'Unhighlight' : 'Highlight' ?></button>
                        </form>
                        <form method="POST" action="<?= e(url("admin/tech-stack/{$tid}/delete")) ?>" style="display:inline;margin:0;margin-left:auto;" onsubmit="return confirm('Remove <?= e($tech['name']) ?>?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Delete</button>
                        </form>
                    </div>

                    <form method="POST" action="<?= e(url("admin/tech-stack/{$tid}/update")) ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="display_order" value="<?= (int)$tech['display_order'] ?>">
                        <div class="editor-row-2">
                            <div class="form-group"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required value="<?= e($tech['name']) ?>"></div>
                            <div class="form-group">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-control">
                                    <?php foreach (($categories ?? []) as $cat): ?>
                                        <option value="<?= e($cat) ?>" <?= ($tech['category'] ?? '') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="editor-row-2">
                            <div class="form-group"><label class="form-label">Official URL</label><input type="url" name="official_url" class="form-control" value="<?= e($tech['official_url'] ?? '') ?>"></div>
                            <div class="form-group">
                                <label class="form-label">Built-in SVG Icon</label>
                                <select name="icon_key" class="form-control">
                                    <?php foreach (($iconLabels ?? []) as $k => $lbl): ?>
                                        <option value="<?= e($k) ?>" <?= ($tech['icon_key'] ?? '') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group"><label class="form-label">Description</label><input type="text" name="description" class="form-control" maxlength="255" value="<?= e($tech['description'] ?? '') ?>"></div>
                        <div class="editor-row-2">
                            <div class="form-group">
                                <label class="form-label">Custom Logo Path / Media Library</label>
                                <input type="hidden" name="media_id" id="techMediaId_<?= $tid ?>" value="<?= e((string)($tech['media_id'] ?? '')) ?>">
                                <div style="display:flex;gap:8px;">
                                    <input type="text" name="icon_url" id="techIconUrl_<?= $tid ?>" class="form-control" value="<?= e($tech['icon_url'] ?? '') ?>">
                                    <button type="button" class="btn-admin btn-admin-outline btn-admin-sm" data-open-media-picker data-target-path="techIconUrl_<?= $tid ?>" data-target-id="techMediaId_<?= $tid ?>">Library</button>
                                </div>
                            </div>
                            <div class="form-group"><label class="form-label">Or Upload New Logo / SVG</label><input type="file" name="icon_file" accept="image/*" class="form-control"></div>
                        </div>
                        <div style="display:flex;gap:18px;align-items:center;justify-content:space-between;">
                            <div style="display:flex;gap:18px;">
                                <label class="editor-check" style="margin:0;"><input type="checkbox" name="is_enabled" value="1" <?= $isEnabled ? 'checked' : '' ?>><span>Enabled</span></label>
                                <label class="editor-check" style="margin:0;"><input type="checkbox" name="is_highlighted" value="1" <?= $isHl ? 'checked' : '' ?>><span>Highlighted</span></label>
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

<?php require dirname(__DIR__) . '/partials/media_picker.php'; ?>
