<?php
/**
 * Shared Long-Form Technical & Editorial Article Editor
 * Used identically by:
 *   - /admin/publishing/{journal,technojournal}/{create,edit}
 *   - /technojournal/manage/{create,edit}
 */
$isEdit = !empty($article['id']);
$valTitle = (string)($article['title'] ?? '');
$valSlug = (string)($article['slug'] ?? '');
$valExcerpt = (string)($article['excerpt'] ?? '');
$valContent = (string)($article['content'] ?? '');
$valCategoryId = (int)($article['category_id'] ?? 0);
$valFeaturedImage = (string)($article['featured_image'] ?? '');
$valFeaturedMediaId = (int)($article['featured_media_id'] ?? 0);
$valFeaturedCaption = (string)($article['featured_image_caption'] ?? '');
$valTags = (string)($articleTagNames ?? '');
$valStatus = (string)($article['status'] ?? 'draft');
$valVisibility = (string)($article['visibility'] ?? 'public');
$valFeatured = !empty($article['is_featured']);
$valNotify = $isEdit ? !empty($article['notify_on_publish']) : true;
$valSeoTitle = (string)($article['seo_title'] ?? '');
$valSeoDesc = (string)($article['seo_description'] ?? '');
$valPublishedAt = '';
if (!empty($article['published_at'])) {
    $ts = strtotime((string)$article['published_at']);
    if ($ts !== false) {
        $valPublishedAt = date('Y-m-d\TH:i', $ts);
    }
}
$uploadEndpoint = (string)($uploadJsonUrl ?? url('admin/media/upload-json'));
$mediaListUrl = url('admin/media/json');
$pubLabel = ($publication ?? 'journal') === 'technojournal' ? 'TechnoJournal' : 'Journal';
?>
<form method="POST" action="<?= e($formAction) ?>" enctype="multipart/form-data" class="editor-shell" id="articleEditorForm" data-upload-url="<?= e($uploadEndpoint) ?>" data-media-url="<?= e($mediaListUrl) ?>">
    <?= csrf_field() ?>

    <div class="editor-layout">
        <!-- Main Writing Column -->
        <div class="editor-main">
            <div class="editor-card">
                <div class="form-group">
                    <label class="form-label" for="edTitle">Article Title *</label>
                    <input type="text" id="edTitle" name="title" class="form-control editor-title-input" required value="<?= e($valTitle) ?>" placeholder="Enter a clear, descriptive title...">
                </div>

                <div class="editor-row-2">
                    <div class="form-group">
                        <label class="form-label" for="edSlug">URL Slug (auto-generated if blank)</label>
                        <input type="text" id="edSlug" name="slug" class="form-control" value="<?= e($valSlug) ?>" placeholder="building-a-self-hosted-infrastructure">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edCategory">Category (<?= e($pubLabel) ?>)</label>
                        <select id="edCategory" name="category_id" class="form-control">
                            <option value="">-- Uncategorized --</option>
                            <?php foreach (($allCategories ?? []) as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= $valCategoryId === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edExcerpt">Excerpt (Summary for listings &amp; cards)</label>
                    <textarea id="edExcerpt" name="excerpt" class="form-control" rows="2" placeholder="Concise summary shown in article cards and feeds..."><?= e($valExcerpt) ?></textarea>
                </div>

                <div class="form-group">
                    <div class="editor-toolbar-head">
                        <label class="form-label" for="edContent" style="margin:0;">Article Content (Markdown) *</label>
                        <div class="editor-mode-tabs">
                            <button type="button" class="editor-tab-btn active" data-editor-mode="write">Write</button>
                            <button type="button" class="editor-tab-btn" data-editor-mode="preview">Preview</button>
                        </div>
                    </div>

                    <div class="editor-toolbar" role="toolbar" aria-label="Formatting toolbar">
                        <button type="button" data-md="h2" title="Heading 2">H2</button>
                        <button type="button" data-md="h3" title="Heading 3">H3</button>
                        <button type="button" data-md="bold" title="Bold"><strong>B</strong></button>
                        <button type="button" data-md="italic" title="Italic"><em>I</em></button>
                        <button type="button" data-md="link" title="Hyperlink">Link</button>
                        <button type="button" data-md="ul" title="Unordered list">&bull; List</button>
                        <button type="button" data-md="ol" title="Ordered list">1. List</button>
                        <button type="button" data-md="quote" title="Blockquote">&ldquo; Quote</button>
                        <button type="button" data-md="code" title="Code block">{ } Code</button>
                        <button type="button" data-md="image" title="Insert image with caption">Image</button>
                        <button type="button" data-md="upload" title="Upload image into content">Upload Img</button>
                        <input type="file" id="edInlineImageInput" accept="image/*" hidden>
                    </div>

                    <textarea id="edContent" name="content" class="form-control markdown-editor" rows="20" required placeholder="# Main Heading&#10;&#10;Write your article in Markdown...&#10;&#10;```bash&#10;sudo systemctl status nginx&#10;```&#10;&#10;![Alt text](storage/uploads/example.png &quot;Optional figure caption&quot;)"><?= e($valContent) ?></textarea>
                    <div id="edPreviewPane" class="editor-preview-pane prose-content" hidden></div>
                </div>
            </div>

            <!-- Independent SEO Section -->
            <div class="editor-card">
                <h3 class="editor-card-title">Search &amp; SEO Metadata</h3>
                <div class="editor-row-2">
                    <div class="form-group">
                        <label class="form-label" for="edSeoTitle">SEO Title Override</label>
                        <input type="text" id="edSeoTitle" name="seo_title" class="form-control" value="<?= e($valSeoTitle) ?>" placeholder="Defaults to x64emkei | [Article Title]">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edSeoDesc">SEO Meta Description</label>
                        <input type="text" id="edSeoDesc" name="seo_description" class="form-control" value="<?= e($valSeoDesc) ?>" placeholder="Defaults to excerpt">
                    </div>
                </div>
            </div>
        </div>

        <!-- Publishing Sidebar Column -->
        <aside class="editor-aside">
            <div class="editor-card">
                <h3 class="editor-card-title">Publishing</h3>

                <div class="form-group">
                    <label class="form-label" for="edStatus">Status</label>
                    <select id="edStatus" name="status" class="form-control">
                        <option value="draft" <?= $valStatus === 'draft' ? 'selected' : '' ?>>Draft (Private)</option>
                        <option value="scheduled" <?= $valStatus === 'scheduled' ? 'selected' : '' ?>>Scheduled</option>
                        <option value="published" <?= $valStatus === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="archived" <?= $valStatus === 'archived' ? 'selected' : '' ?>>Archived</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edVisibility">Visibility</label>
                    <select id="edVisibility" name="visibility" class="form-control">
                        <option value="public" <?= $valVisibility === 'public' ? 'selected' : '' ?>>Public</option>
                        <option value="private" <?= $valVisibility === 'private' ? 'selected' : '' ?>>Private (Admin Only)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edPublishedAt">Publication Date &amp; Time</label>
                    <input type="datetime-local" id="edPublishedAt" name="published_at" class="form-control" value="<?= e($valPublishedAt) ?>">
                </div>

                <label class="editor-check">
                    <input type="checkbox" name="is_featured" value="1" <?= $valFeatured ? 'checked' : '' ?>>
                    <span>Feature / Highlight article</span>
                </label>

                <label class="editor-check">
                    <input type="checkbox" name="notify_on_publish" value="1" <?= $valNotify ? 'checked' : '' ?>>
                    <span>Create public notification when published</span>
                </label>

                <div class="editor-actions-stack">
                    <button type="submit" name="publish_intent" value="publish" class="btn-admin btn-admin-primary" style="width:100%;justify-content:center;">Publish</button>
                    <button type="submit" name="publish_intent" value="preview" class="btn-admin btn-admin-outline" style="width:100%;justify-content:center;">Save &amp; Preview</button>
                    <button type="submit" name="publish_intent" value="draft" class="btn-admin btn-admin-outline" style="width:100%;justify-content:center;">Save as Draft</button>
                    <?php if (!empty($previewUrl)): ?>
                        <a href="<?= e($previewUrl) ?>" class="editor-inline-link">Open current preview &rarr;</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="editor-card">
                <h3 class="editor-card-title">Tags</h3>
                <div class="form-group" style="margin-bottom:8px;">
                    <label class="form-label" for="edTags">Comma-separated tags</label>
                    <input type="text" id="edTags" name="tags_input" class="form-control" value="<?= e($valTags) ?>" placeholder="Linux, Networking, PHP">
                </div>
                <?php if (!empty($allTags)): ?>
                    <div class="editor-tag-suggestions">
                        <?php foreach (array_slice($allTags, 0, 14) as $tag): ?>
                            <button type="button" class="editor-tag-chip" data-add-tag="<?= e($tag['name']) ?>">+ <?= e($tag['name']) ?></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="editor-card">
                <h3 class="editor-card-title">Featured Image</h3>
                <div class="editor-cover-preview" id="edCoverPreview">
                    <?php if ($valFeaturedImage !== ''): ?>
                        <img src="<?= e(preg_match('#^https?://#i', $valFeaturedImage) ? $valFeaturedImage : asset($valFeaturedImage)) ?>" alt="Featured image preview">
                    <?php else: ?>
                        <span class="muted-note">No featured image selected</span>
                    <?php endif; ?>
                </div>

                <input type="hidden" name="featured_media_id" id="edFeaturedMediaId" value="<?= $valFeaturedMediaId > 0 ? $valFeaturedMediaId : '' ?>">

                <div class="form-group">
                    <label class="form-label" for="edFeaturedImage">Image Path or URL</label>
                    <input type="text" id="edFeaturedImage" name="featured_image" class="form-control" value="<?= e($valFeaturedImage) ?>" placeholder="storage/uploads/...">
                </div>

                <div class="form-group">
                    <label class="form-label" for="edFeaturedFile">Upload New Image</label>
                    <input type="file" id="edFeaturedFile" name="featured_image_file" accept="image/*" class="form-control">
                </div>

                <div class="editor-media-btns">
                    <button type="button" class="btn-admin btn-admin-outline btn-admin-sm" data-open-media-picker data-target-path="edFeaturedImage" data-target-id="edFeaturedMediaId" data-target-preview="edCoverPreview">Choose from Library</button>
                    <button type="button" class="btn-admin btn-admin-outline btn-admin-sm" id="edClearCoverBtn">Clear</button>
                </div>

                <div class="form-group" style="margin-top:12px;margin-bottom:0;">
                    <label class="form-label" for="edFeaturedCaption">Image Caption</label>
                    <input type="text" id="edFeaturedCaption" name="featured_image_caption" class="form-control" value="<?= e($valFeaturedCaption) ?>" placeholder="Optional caption shown below cover">
                </div>
            </div>

            <?php if ($isEdit && ($publication ?? 'journal') === 'journal'): ?>
            <div class="editor-card">
                <h3 class="editor-card-title">Associated Downloads</h3>
                <?php if (empty($articleDownloads)): ?>
                    <p class="muted-note" style="margin:0 0 10px;">No downloadable files attached to this entry yet.</p>
                <?php else: ?>
                    <ul class="taxonomy-list" style="margin-bottom:12px;">
                        <?php foreach ($articleDownloads as $ad): ?>
                            <li>
                                <div>
                                    <strong><?= e($ad['title']) ?></strong>
                                    <small style="display:block;color:var(--admin-text-muted);"><?= e(\App\Models\Download::fileExtension($ad)) ?> &middot; <?= (int)($ad['download_count'] ?? 0) ?> dl</small>
                                </div>
                                <span class="status-pill <?= !empty($ad['is_published']) ? 'status-published' : 'status-danger' ?>"><?= !empty($ad['is_published']) ? 'Live' : 'Hidden' ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <a href="<?= e(url('admin/publishing/downloads?article_id=' . (int)$article['id'])) ?>" class="btn-admin btn-admin-outline btn-admin-sm" style="width:100%;justify-content:center;">+ Attach / Manage Downloads</a>
            </div>
            <?php endif; ?>
        </aside>
    </div>
</form>

<?php require __DIR__ . '/media_picker.php'; ?>

<script>
(function() {
    var form = document.getElementById('articleEditorForm');
    if (!form) return;
    var textarea = document.getElementById('edContent');
    var previewPane = document.getElementById('edPreviewPane');
    var uploadUrl = form.getAttribute('data-upload-url');
    var csrfInput = form.querySelector('input[name="csrf_token"]');

    function wrapSelection(before, after, placeholder) {
        var start = textarea.selectionStart;
        var end = textarea.selectionEnd;
        var selected = textarea.value.substring(start, end) || placeholder || '';
        var replacement = before + selected + after;
        textarea.setRangeText(replacement, start, end, 'select');
        textarea.focus();
    }

    function insertAtCursor(text) {
        var start = textarea.selectionStart;
        var end = textarea.selectionEnd;
        textarea.setRangeText(text, start, end, 'end');
        textarea.focus();
    }

    document.querySelectorAll('.editor-toolbar [data-md]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var cmd = btn.getAttribute('data-md');
            if (cmd === 'h2') insertAtCursor('\n## Heading\n');
            else if (cmd === 'h3') insertAtCursor('\n### Subheading\n');
            else if (cmd === 'bold') wrapSelection('**', '**', 'bold text');
            else if (cmd === 'italic') wrapSelection('*', '*', 'italic text');
            else if (cmd === 'link') wrapSelection('[', '](https://example.com)', 'link text');
            else if (cmd === 'ul') insertAtCursor('\n- First item\n- Second item\n');
            else if (cmd === 'ol') insertAtCursor('\n1. First step\n2. Second step\n');
            else if (cmd === 'quote') insertAtCursor('\n> Quoted insight or note.\n');
            else if (cmd === 'code') insertAtCursor('\n```php\n// code here\n```\n');
            else if (cmd === 'image') insertAtCursor('\n![Image description](storage/uploads/image.png "Optional caption")\n');
            else if (cmd === 'upload') document.getElementById('edInlineImageInput').click();
        });
    });

    var inlineFileInput = document.getElementById('edInlineImageInput');
    if (inlineFileInput) {
        inlineFileInput.addEventListener('change', function() {
            if (!inlineFileInput.files || !inlineFileInput.files[0]) return;
            var fd = new FormData();
            fd.append('file', inlineFileInput.files[0]);
            if (csrfInput) fd.append('csrf_token', csrfInput.value);
            fetch(uploadUrl, { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(res) {
                    if (res && res.success) {
                        insertAtCursor('\n![' + (res.alt_text || 'image') + '](' + res.file_path + ' "' + (res.caption || '') + '")\n');
                    } else {
                        alert((res && res.error) ? res.error : 'Image upload failed.');
                    }
                })
                .catch(function() { alert('Upload failed.'); });
            inlineFileInput.value = '';
        });
    }

    function escapeHtml(str) {
        return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function simplePreview(md) {
        var html = escapeHtml(md);
        html = html.replace(/```([a-zA-Z0-9_-]*)\n([\s\S]*?)```/g, function(_, lang, code) {
            return '<div class="prose-code-block"><pre><code>' + code + '</code></pre></div>';
        });
        html = html.replace(/^### (.+)$/gm, '<h3>$1</h3>');
        html = html.replace(/^## (.+)$/gm, '<h2>$1</h2>');
        html = html.replace(/^# (.+)$/gm, '<h1>$1</h1>');
        html = html.replace(/^> (.+)$/gm, '<blockquote><p>$1</p></blockquote>');
        html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');
        html = html.replace(/`([^`\n]+)`/g, '<code>$1</code>');
        html = html.replace(/\n\n+/g, '</p><p>');
        return '<p>' + html + '</p>';
    }

    document.querySelectorAll('.editor-tab-btn').forEach(function(tab) {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.editor-tab-btn').forEach(function(t) { t.classList.remove('active'); });
            tab.classList.add('active');
            var mode = tab.getAttribute('data-editor-mode');
            if (mode === 'preview') {
                previewPane.innerHTML = simplePreview(textarea.value);
                textarea.hidden = true;
                previewPane.hidden = false;
            } else {
                previewPane.hidden = true;
                textarea.hidden = false;
            }
        });
    });

    document.querySelectorAll('[data-add-tag]').forEach(function(chip) {
        chip.addEventListener('click', function() {
            var input = document.getElementById('edTags');
            var tag = chip.getAttribute('data-add-tag');
            var current = input.value.split(',').map(function(s) { return s.trim(); }).filter(Boolean);
            if (current.indexOf(tag) === -1) {
                current.push(tag);
                input.value = current.join(', ');
            }
        });
    });

    var clearBtn = document.getElementById('edClearCoverBtn');
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            document.getElementById('edFeaturedImage').value = '';
            document.getElementById('edFeaturedMediaId').value = '';
            document.getElementById('edCoverPreview').innerHTML = '<span class="muted-note">No featured image selected</span>';
        });
    }
})();
</script>
