<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Settings</div>
        <h1 class="admin-page-title">Website &amp; SEO Settings</h1>
        <p class="admin-page-subtitle">Configure global identity (used in <code>x64emkei | [Page]</code>), SEO defaults, and contact metadata.</p>
    </div>
</header>

<form method="POST" action="<?= e(url('admin/settings')) ?>" class="admin-card" style="max-width:860px;">
    <?= csrf_field() ?>
    <div class="editor-row-2">
        <div class="form-group">
            <label class="form-label" for="sBrand">Brand Identity (Browser Title Prefix)</label>
            <input type="text" id="sBrand" name="site_brand" class="form-control" value="<?= e($settings['site_brand'] ?? 'x64emkei') ?>">
        </div>
        <div class="form-group">
            <label class="form-label" for="sTitle">Site Title</label>
            <input type="text" id="sTitle" name="site_title" class="form-control" value="<?= e($settings['site_title'] ?? 'x64emkei') ?>">
        </div>
    </div>
    <div class="form-group">
        <label class="form-label" for="sTag">Site Tagline</label>
        <input type="text" id="sTag" name="site_tagline" class="form-control" value="<?= e($settings['site_tagline'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label class="form-label" for="sDesc">Default SEO Description</label>
        <textarea id="sDesc" name="meta_description" class="form-control" rows="2"><?= e($settings['meta_description'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
        <label class="form-label" for="sKw">Default SEO Keywords</label>
        <input type="text" id="sKw" name="meta_keywords" class="form-control" value="<?= e($settings['meta_keywords'] ?? '') ?>">
    </div>
    <div class="editor-row-2">
        <div class="form-group">
            <label class="form-label" for="sEmail">Primary Contact Email</label>
            <input type="email" id="sEmail" name="contact_email" class="form-control" value="<?= e($settings['contact_email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="form-label" for="sDomain">Primary Domain URL</label>
            <input type="text" id="sDomain" name="primary_domain" class="form-control" value="<?= e($settings['primary_domain'] ?? '') ?>">
        </div>
    </div>
    <div class="editor-row-2">
        <div class="form-group">
            <label class="form-label" for="sTheme">Default Theme</label>
            <select id="sTheme" name="theme_default" class="form-control">
                <option value="dark" <?= ($settings['theme_default'] ?? 'dark') === 'dark' ? 'selected' : '' ?>>Dark</option>
                <option value="light" <?= ($settings['theme_default'] ?? '') === 'light' ? 'selected' : '' ?>>Light</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="sCopy">Copyright Label</label>
            <input type="text" id="sCopy" name="copyright_text" class="form-control" value="<?= e($settings['copyright_text'] ?? 'x64emkei') ?>">
        </div>
    </div>
    <button type="submit" class="btn-admin btn-admin-primary">Save Settings</button>
</form>
