<?php
$slug = (string)$page['slug'];
$publicRoute = $slug === 'home' ? '/' : '/' . $slug;
$isPublicationPage = in_array($slug, ['journal', 'technojournal'], true);
?>
<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Page Builder</div>
        <h1 class="admin-page-title"><?= e($page['title']) ?></h1>
        <p class="admin-page-subtitle">Configure page identity, independent SEO metadata, and ordered content sections.</p>
    </div>
    <div class="admin-page-actions">
        <a href="<?= e(url('admin/pages')) ?>" class="btn-admin btn-admin-outline">&larr; All Pages</a>
        <a href="<?= e(url(ltrim($publicRoute, '/'))) ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin-primary">View Page &nearr;</a>
    </div>
</header>

<!-- Page Identity & SEO Settings -->
<section class="admin-card" style="margin-bottom:24px;">
    <h2 class="admin-card-title" style="margin-bottom:14px;">Page Settings &amp; Independent SEO</h2>
    <form method="POST" action="<?= e(url('admin/pages/' . $slug . '/meta')) ?>">
        <?= csrf_field() ?>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="pgTitle">Page Title (Browser tab: x64emkei | [Title])</label>
                <input type="text" id="pgTitle" name="title" class="form-control" required value="<?= e($page['title']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="pgSubtitle">Subtitle / Masthead Description</label>
                <input type="text" id="pgSubtitle" name="subtitle" class="form-control" value="<?= e($page['subtitle'] ?? '') ?>">
            </div>
        </div>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="pgSeoTitle">SEO Title Override</label>
                <input type="text" id="pgSeoTitle" name="seo_title" class="form-control" value="<?= e($page['seo_title'] ?? '') ?>" placeholder="x64emkei | <?= e($page['title']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="pgSeoDesc">SEO Meta Description</label>
                <input type="text" id="pgSeoDesc" name="seo_description" class="form-control" value="<?= e($page['seo_description'] ?? '') ?>">
            </div>
        </div>
        <div class="editor-row-2" style="align-items:end;">
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="pgOgImage">Open Graph Image Path</label>
                <div style="display:flex;gap:8px;">
                    <input type="text" id="pgOgImage" name="og_image" class="form-control" value="<?= e($page['og_image'] ?? '') ?>">
                    <button type="button" class="btn-admin btn-admin-outline btn-admin-sm" data-open-media-picker data-target-path="pgOgImage">Library</button>
                </div>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <label class="editor-check" style="margin:0;">
                    <input type="checkbox" name="is_published" value="1" <?= !empty($page['is_published']) ? 'checked' : '' ?>>
                    <span>Published</span>
                </label>
                <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Save Page Metadata</button>
            </div>
        </div>
    </form>
</section>

<?php if ($isPublicationPage): ?>
    <div class="admin-card" style="margin-bottom:24px;">
        <h2 class="admin-card-title"><?= e($page['title']) ?> uses a dedicated publication template</h2>
        <p class="admin-card-subtitle">Its masthead title, subtitle, and SEO metadata are edited above. Manage articles, drafts, categories, and tags in Publishing.</p>
        <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
            <a href="<?= e(url('admin/publishing/' . $slug)) ?>" class="btn-admin btn-admin-primary btn-admin-sm">Manage <?= e($page['title']) ?> Articles</a>
            <?php if ($slug === 'technojournal'): ?>
                <a href="<?= e(url('technojournal/manage')) ?>" class="btn-admin btn-admin-outline btn-admin-sm">Open TechnoJournal Studio &nearr;</a>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>

<!-- Existing Ordered Sections -->
<section class="admin-section" style="margin-bottom:28px;">
    <div class="admin-section-head">
        <h2 class="admin-section-title">Page Sections (<?= count($sections ?? []) ?>)</h2>
    </div>

    <?php if (empty($sections)): ?>
        <div class="admin-card"><p class="admin-card-subtitle">No sections on this page yet. Add your first section below.</p></div>
    <?php else: ?>
        <div class="pb-sections-list">
            <?php foreach (($sections ?? []) as $index => $sec):
                $tType = (string)$sec['template_type'];
                $tDef = $templates[$tType] ?? ['label' => $tType, 'variants' => ['default' => 'Default'], 'fields' => []];
                $cfg = is_array($sec['config'] ?? null) ? $sec['config'] : [];
                $secId = (int)$sec['id'];
                $isEnabled = !empty($sec['is_enabled']);
            ?>
            <details class="pb-section-card <?= $isEnabled ? '' : 'pb-disabled' ?>">
                <summary class="pb-section-summary">
                    <div class="pb-summary-left">
                        <span class="pb-order-num">#<?= $index + 1 ?></span>
                        <span class="pb-type-badge"><?= e($tDef['label']) ?></span>
                        <strong><?= e($sec['title'] ?: '(Untitled section)') ?></strong>
                        <?php if (!$isEnabled): ?><span class="status-pill status-danger">Disabled</span><?php endif; ?>
                        <?php if (($sec['visibility'] ?? 'public') !== 'public'): ?><span class="status-pill status-warning"><?= e(ucfirst((string)$sec['visibility'])) ?></span><?php endif; ?>
                    </div>
                    <span class="pb-expand-hint">Edit</span>
                </summary>

                <div class="pb-section-body">
                    <div class="pb-quick-actions">
                        <form method="POST" action="<?= e(url("admin/pages/{$slug}/sections/{$secId}/move")) ?>" style="display:inline;margin:0;">
                            <?= csrf_field() ?><input type="hidden" name="direction" value="up">
                            <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm">&uarr; Move Up</button>
                        </form>
                        <form method="POST" action="<?= e(url("admin/pages/{$slug}/sections/{$secId}/move")) ?>" style="display:inline;margin:0;">
                            <?= csrf_field() ?><input type="hidden" name="direction" value="down">
                            <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm">&darr; Move Down</button>
                        </form>
                        <form method="POST" action="<?= e(url("admin/pages/{$slug}/sections/{$secId}/toggle")) ?>" style="display:inline;margin:0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm"><?= $isEnabled ? 'Disable' : 'Enable' ?></button>
                        </form>
                        <form method="POST" action="<?= e(url("admin/pages/{$slug}/sections/{$secId}/delete")) ?>" style="display:inline;margin:0;margin-left:auto;" onsubmit="return confirm('Remove this section from <?= e($page['title']) ?>?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Remove Section</button>
                        </form>
                    </div>

                    <form method="POST" action="<?= e(url("admin/pages/{$slug}/sections/{$secId}/update")) ?>" class="pb-edit-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="display_order" value="<?= (int)$sec['display_order'] ?>">

                        <div class="editor-row-2">
                            <div class="form-group">
                                <label class="form-label">Section Title</label>
                                <input type="text" name="title" class="form-control" value="<?= e($sec['title'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Subtitle / Description</label>
                                <input type="text" name="subtitle" class="form-control" value="<?= e($sec['subtitle'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="editor-row-2">
                            <div class="form-group">
                                <label class="form-label">Layout Variant</label>
                                <select name="layout_variant" class="form-control">
                                    <?php foreach (($tDef['variants'] ?? ['default' => 'Default']) as $vKey => $vLabel): ?>
                                        <option value="<?= e($vKey) ?>" <?= ($sec['layout_variant'] ?? '') === $vKey ? 'selected' : '' ?>><?= e($vLabel) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Visibility</label>
                                <select name="visibility" class="form-control">
                                    <option value="public" <?= ($sec['visibility'] ?? 'public') === 'public' ? 'selected' : '' ?>>Public</option>
                                    <option value="authenticated" <?= ($sec['visibility'] ?? '') === 'authenticated' ? 'selected' : '' ?>>Admin Only</option>
                                    <option value="hidden" <?= ($sec['visibility'] ?? '') === 'hidden' ? 'selected' : '' ?>>Hidden</option>
                                </select>
                            </div>
                        </div>

                        <?php if ($tType === 'hero'): ?>
                            <div class="editor-row-2">
                                <div class="form-group"><label class="form-label">Eyebrow Label</label><input type="text" name="cfg_eyebrow" class="form-control" value="<?= e($cfg['eyebrow'] ?? '') ?>"></div>
                                <div class="form-group"><label class="form-label">Status Text</label><input type="text" name="cfg_status_text" class="form-control" value="<?= e($cfg['status_text'] ?? '') ?>"></div>
                            </div>
                            <div class="editor-row-2">
                                <div class="form-group"><label class="form-label">Primary Button Label</label><input type="text" name="cfg_primary_cta_label" class="form-control" value="<?= e($cfg['primary_cta_label'] ?? '') ?>"></div>
                                <div class="form-group"><label class="form-label">Primary Button URL</label><input type="text" name="cfg_primary_cta_url" class="form-control" value="<?= e($cfg['primary_cta_url'] ?? '') ?>"></div>
                            </div>
                            <div class="editor-row-2">
                                <div class="form-group"><label class="form-label">Secondary Button Label</label><input type="text" name="cfg_secondary_cta_label" class="form-control" value="<?= e($cfg['secondary_cta_label'] ?? '') ?>"></div>
                                <div class="form-group"><label class="form-label">Secondary Button URL</label><input type="text" name="cfg_secondary_cta_url" class="form-control" value="<?= e($cfg['secondary_cta_url'] ?? '') ?>"></div>
                            </div>
                        <?php elseif ($tType === 'text_biography'): ?>
                            <div style="display:flex;gap:18px;flex-wrap:wrap;margin-bottom:12px;">
                                <label class="editor-check"><input type="checkbox" name="cfg_use_profile_bio" value="1" <?= !empty($cfg['use_profile_bio']) ? 'checked' : '' ?>><span>Sync with Personal Information biography</span></label>
                                <label class="editor-check"><input type="checkbox" name="cfg_show_avatar" value="1" <?= !empty($cfg['show_avatar']) ? 'checked' : '' ?>><span>Show profile photo</span></label>
                            </div>
                        <?php elseif ($tType === 'image_text'): ?>
                            <div class="editor-row-2">
                                <div class="form-group"><label class="form-label">Image Caption</label><input type="text" name="cfg_image_caption" class="form-control" value="<?= e($cfg['image_caption'] ?? '') ?>"></div>
                                <div class="form-group"><label class="form-label">Button Label</label><input type="text" name="cfg_cta_label" class="form-control" value="<?= e($cfg['cta_label'] ?? '') ?>"></div>
                            </div>
                            <div class="form-group"><label class="form-label">Button URL</label><input type="text" name="cfg_cta_url" class="form-control" value="<?= e($cfg['cta_url'] ?? '') ?>"></div>
                        <?php elseif ($tType === 'featured_projects'): ?>
                            <div class="editor-row-2">
                                <div class="form-group">
                                    <label class="form-label">Selection Mode</label>
                                    <select name="cfg_selection_mode" class="form-control">
                                        <option value="featured" <?= ($cfg['selection_mode'] ?? 'featured') === 'featured' ? 'selected' : '' ?>>Featured Projects</option>
                                        <option value="latest" <?= ($cfg['selection_mode'] ?? '') === 'latest' ? 'selected' : '' ?>>Latest Published</option>
                                        <option value="manual" <?= ($cfg['selection_mode'] ?? '') === 'manual' ? 'selected' : '' ?>>Manually Selected</option>
                                    </select>
                                </div>
                                <div class="form-group"><label class="form-label">Max Projects</label><input type="number" name="cfg_limit" min="1" max="12" class="form-control" value="<?= (int)($cfg['limit'] ?? 3) ?>"></div>
                            </div>
                            <?php if (!empty($allProjects)):
                                $selectedIds = array_map('intval', (array)($cfg['project_ids'] ?? []));
                            ?>
                                <div class="form-group">
                                    <label class="form-label">Manual Project Selection</label>
                                    <div class="pb-checkbox-grid">
                                        <?php foreach ($allProjects as $pr): ?>
                                            <label class="editor-check"><input type="checkbox" name="cfg_project_ids[]" value="<?= (int)$pr['id'] ?>" <?= in_array((int)$pr['id'], $selectedIds, true) ? 'checked' : '' ?>><span><?= e($pr['title']) ?></span></label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <label class="editor-check"><input type="checkbox" name="cfg_show_empty" value="1" <?= ($cfg['show_empty'] ?? true) ? 'checked' : '' ?>><span>Show empty state message when no projects exist</span></label>
                        <?php elseif ($tType === 'project_grid'): ?>
                            <label class="editor-check"><input type="checkbox" name="cfg_show_filters" value="1" <?= ($cfg['show_filters'] ?? true) ? 'checked' : '' ?>><span>Show category filter tabs</span></label>
                        <?php elseif ($tType === 'article_listing'): ?>
                            <div class="editor-row-2">
                                <div class="form-group">
                                    <label class="form-label">Publication Source</label>
                                    <select name="cfg_source" class="form-control">
                                        <option value="journal" <?= ($cfg['source'] ?? 'journal') === 'journal' ? 'selected' : '' ?>>Journal</option>
                                        <option value="technojournal" <?= ($cfg['source'] ?? '') === 'technojournal' ? 'selected' : '' ?>>TechnoJournal</option>
                                        <option value="both" <?= ($cfg['source'] ?? '') === 'both' ? 'selected' : '' ?>>Both Combined</option>
                                    </select>
                                </div>
                                <div class="form-group"><label class="form-label">Max Articles</label><input type="number" name="cfg_limit" min="1" max="12" class="form-control" value="<?= (int)($cfg['limit'] ?? 3) ?>"></div>
                            </div>
                            <div class="editor-row-2">
                                <div class="form-group"><label class="form-label">Link Label</label><input type="text" name="cfg_cta_label" class="form-control" value="<?= e($cfg['cta_label'] ?? '') ?>"></div>
                                <div class="form-group"><label class="form-label">Link URL</label><input type="text" name="cfg_cta_url" class="form-control" value="<?= e($cfg['cta_url'] ?? '') ?>"></div>
                            </div>
                            <label class="editor-check"><input type="checkbox" name="cfg_featured_only" value="1" <?= !empty($cfg['featured_only']) ? 'checked' : '' ?>><span>Featured articles only</span></label>
                        <?php elseif ($tType === 'timeline'):
                            $customLines = array_map(static fn(array $r): string => implode(' | ', [$r['title'] ?? '', $r['subtitle'] ?? '', $r['period'] ?? '', $r['description'] ?? '']), (array)($cfg['custom_items'] ?? []));
                        ?>
                            <div class="form-group">
                                <label class="form-label">Data Source</label>
                                <select name="cfg_source" class="form-control">
                                    <option value="education" <?= ($cfg['source'] ?? '') === 'education' ? 'selected' : '' ?>>Education Records</option>
                                    <option value="experience" <?= ($cfg['source'] ?? 'experience') === 'experience' ? 'selected' : '' ?>>Experience Records</option>
                                    <option value="custom" <?= ($cfg['source'] ?? '') === 'custom' ? 'selected' : '' ?>>Custom Lines</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Custom Items (one per line: Title | Subtitle | Period | Description)</label>
                                <textarea name="cfg_custom_items" class="form-control" rows="3"><?= e(implode("\n", $customLines)) ?></textarea>
                            </div>
                        <?php elseif ($tType === 'stats_highlights'):
                            $statLines = array_map(static fn(array $r): string => implode(' | ', [$r['value'] ?? '', $r['label'] ?? '', $r['note'] ?? '']), (array)($cfg['custom_items'] ?? []));
                        ?>
                            <label class="editor-check"><input type="checkbox" name="cfg_show_auto_stats" value="1" <?= !empty($cfg['show_auto_stats']) ? 'checked' : '' ?>><span>Include live database counts (Projects, Journal, TechnoJournal, Certifications)</span></label>
                            <div class="form-group">
                                <label class="form-label">Custom Highlights (one per line: Value | Label | Note)</label>
                                <textarea name="cfg_custom_items" class="form-control" rows="3"><?= e(implode("\n", $statLines)) ?></textarea>
                            </div>
                        <?php elseif ($tType === 'credentials'): ?>
                            <div class="form-group">
                                <label class="form-label">Show</label>
                                <select name="cfg_credential_source" class="form-control">
                                    <option value="both" <?= ($cfg['source'] ?? 'both') === 'both' ? 'selected' : '' ?>>Certifications &amp; Achievements</option>
                                    <option value="certifications" <?= ($cfg['source'] ?? '') === 'certifications' ? 'selected' : '' ?>>Certifications Only</option>
                                    <option value="achievements" <?= ($cfg['source'] ?? '') === 'achievements' ? 'selected' : '' ?>>Achievements Only</option>
                                </select>
                            </div>
                        <?php elseif ($tType === 'gallery'):
                            $selectedMedia = array_map('intval', (array)($cfg['media_ids'] ?? []));
                        ?>
                            <div class="form-group">
                                <label class="form-label">Select Gallery Images from Media Library</label>
                                <?php if (empty($allMedia)): ?>
                                    <p class="muted-note">Upload images in Media Library first.</p>
                                <?php else: ?>
                                    <div class="pb-media-checks">
                                        <?php foreach ($allMedia as $m): ?>
                                            <label class="pb-media-check-item">
                                                <input type="checkbox" name="cfg_media_ids[]" value="<?= (int)$m['id'] ?>" <?= in_array((int)$m['id'], $selectedMedia, true) ? 'checked' : '' ?>>
                                                <img src="<?= e(url((string)$m['file_path'])) ?>" alt="<?= e($m['alt_text'] ?: $m['original_name']) ?>">
                                                <span><?= e($m['original_name']) ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php elseif ($tType === 'announcements'): ?>
                            <div class="editor-row-2" style="align-items:center;">
                                <div class="form-group"><label class="form-label">Max Announcements</label><input type="number" name="cfg_limit" min="1" max="10" class="form-control" value="<?= (int)($cfg['limit'] ?? 4) ?>"></div>
                                <label class="editor-check"><input type="checkbox" name="cfg_hide_when_empty" value="1" <?= !empty($cfg['hide_when_empty']) ? 'checked' : '' ?>><span>Hide section if there are no active notices</span></label>
                            </div>
                        <?php elseif ($tType === 'contact_info'): ?>
                            <div style="display:flex;gap:18px;flex-wrap:wrap;margin-bottom:12px;">
                                <label class="editor-check"><input type="checkbox" name="cfg_show_email" value="1" <?= ($cfg['show_email'] ?? true) ? 'checked' : '' ?>><span>Email</span></label>
                                <label class="editor-check"><input type="checkbox" name="cfg_show_location" value="1" <?= ($cfg['show_location'] ?? true) ? 'checked' : '' ?>><span>Location</span></label>
                                <label class="editor-check"><input type="checkbox" name="cfg_show_social" value="1" <?= ($cfg['show_social'] ?? true) ? 'checked' : '' ?>><span>Social Profiles</span></label>
                            </div>
                            <div class="editor-row-2">
                                <div class="form-group"><label class="form-label">CTA Label</label><input type="text" name="cfg_cta_label" class="form-control" value="<?= e($cfg['cta_label'] ?? '') ?>"></div>
                                <div class="form-group"><label class="form-label">CTA URL</label><input type="text" name="cfg_cta_url" class="form-control" value="<?= e($cfg['cta_url'] ?? '') ?>"></div>
                            </div>
                        <?php elseif ($tType === 'tech_stack'): ?>
                            <div style="display:flex;gap:18px;flex-wrap:wrap;margin-bottom:12px;">
                                <label class="editor-check"><input type="checkbox" name="cfg_show_descriptions" value="1" <?= ($cfg['show_descriptions'] ?? true) ? 'checked' : '' ?>><span>Show technology descriptions</span></label>
                                <label class="editor-check"><input type="checkbox" name="cfg_highlighted_only" value="1" <?= !empty($cfg['highlighted_only']) ? 'checked' : '' ?>><span>Show highlighted technologies only</span></label>
                            </div>
                        <?php elseif ($tType === 'custom_content' && !empty($allBlocks)): ?>
                            <div class="form-group">
                                <label class="form-label">Link Reusable Content Block (optional)</label>
                                <select name="reusable_block_id" class="form-control">
                                    <option value="">-- None (use inline Markdown below) --</option>
                                    <?php foreach ($allBlocks as $b): ?>
                                        <option value="<?= (int)$b['id'] ?>" <?= (int)($sec['reusable_block_id'] ?? 0) === (int)$b['id'] ? 'selected' : '' ?>><?= e($b['title']) ?> (<?= e($b['block_key']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <?php if (in_array('body_markdown', $tDef['fields'] ?? [], true)): ?>
                            <div class="form-group">
                                <label class="form-label">Content (Markdown)</label>
                                <textarea name="body_markdown" class="form-control markdown-editor" rows="5"><?= e($sec['body_markdown'] ?? '') ?></textarea>
                            </div>
                        <?php endif; ?>

                        <?php if (in_array('image', $tDef['fields'] ?? [], true)): ?>
                            <div class="form-group">
                                <label class="form-label">Image</label>
                                <input type="hidden" name="media_id" id="secMediaId_<?= $secId ?>" value="<?= e((string)($sec['media_id'] ?? '')) ?>">
                                <div style="display:flex;gap:8px;">
                                    <input type="text" name="image_url" id="secImageUrl_<?= $secId ?>" class="form-control" value="<?= e($sec['image_url'] ?? '') ?>" placeholder="storage/uploads/... or images/...">
                                    <button type="button" class="btn-admin btn-admin-outline btn-admin-sm" data-open-media-picker data-target-path="secImageUrl_<?= $secId ?>" data-target-id="secMediaId_<?= $secId ?>">Library</button>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;">
                            <label class="editor-check" style="margin:0;">
                                <input type="checkbox" name="is_enabled" value="1" <?= $isEnabled ? 'checked' : '' ?>>
                                <span>Enabled</span>
                            </label>
                            <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Save Section</button>
                        </div>
                    </form>
                </div>
            </details>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Add New Section Panel -->
<section class="admin-card">
    <h2 class="admin-card-title" style="margin-bottom:6px;">Add New Section</h2>
    <p class="admin-card-subtitle" style="margin-bottom:16px;">Choose a reusable template. After adding, expand it above to configure all layout-specific fields.</p>

    <form method="POST" action="<?= e(url("admin/pages/{$slug}/sections/create")) ?>">
        <?= csrf_field() ?>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="newSecType">Section Template</label>
                <select id="newSecType" name="template_type" class="form-control" required>
                    <?php foreach (($templates ?? []) as $key => $meta): ?>
                        <option value="<?= e($key) ?>"><?= e($meta['label']) ?> &mdash; <?= e($meta['description']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="newSecTitle">Section Title</label>
                <input type="text" id="newSecTitle" name="title" class="form-control" placeholder="e.g. Selected Work">
            </div>
        </div>
        <div class="editor-row-2">
            <div class="form-group">
                <label class="form-label" for="newSecSubtitle">Subtitle</label>
                <input type="text" id="newSecSubtitle" name="subtitle" class="form-control" placeholder="Optional short description">
            </div>
            <div class="form-group">
                <label class="form-label" for="newSecVis">Visibility</label>
                <select id="newSecVis" name="visibility" class="form-control">
                    <option value="public">Public</option>
                    <option value="authenticated">Admin Only</option>
                    <option value="hidden">Hidden</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn-admin btn-admin-primary">+ Add Section</button>
    </form>
</section>

<?php endif; ?>

<?php require dirname(__DIR__) . '/partials/media_picker.php'; ?>
