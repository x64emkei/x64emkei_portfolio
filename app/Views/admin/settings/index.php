<div class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Configuration</div>
        <h1 class="admin-page-title">Website &amp; SEO Settings</h1>
        <p class="admin-page-subtitle">Configure global site metadata, primary host domain, contact inbox, and default appearance.</p>
    </div>
    <div class="admin-page-actions">
        <a href="<?= e(url('admin/settings/navigation')) ?>" class="btn-admin btn-admin-outline">Navigation Tree &rarr;</a>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="admin-card-title">Global Site Configuration</h3>
    </div>

    <form action="<?= e(url('admin/settings')) ?>" method="POST">
        <?= csrf_field() ?>

        <div class="layout-form-grid">
            <div class="form-group">
                <label class="form-label" for="site_title">Portfolio Title *</label>
                <input type="text" id="site_title" name="site_title" class="form-control" value="<?= e($settings['site_title'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="primary_domain">Primary Host Domain *</label>
                <input type="text" id="primary_domain" name="primary_domain" class="form-control" value="<?= e($settings['primary_domain'] ?? 'welcome.x64emkei.dpdns.org') ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="site_tagline">Site Tagline</label>
            <input type="text" id="site_tagline" name="site_tagline" class="form-control" value="<?= e($settings['site_tagline'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label class="form-label" for="meta_description">SEO Meta Description</label>
            <textarea id="meta_description" name="meta_description" class="form-control" rows="3"><?= e($settings['meta_description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="meta_keywords">SEO Keywords (Comma Separated)</label>
            <input type="text" id="meta_keywords" name="meta_keywords" class="form-control" value="<?= e($settings['meta_keywords'] ?? '') ?>">
        </div>

        <div class="layout-form-grid-3">
            <div class="form-group">
                <label class="form-label" for="contact_email">Primary Contact Inbox</label>
                <input type="email" id="contact_email" name="contact_email" class="form-control" value="<?= e($settings['contact_email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="theme_default">Default Theme</label>
                <select id="theme_default" name="theme_default" class="form-control">
                    <option value="dark" <?= ($settings['theme_default'] ?? '') === 'dark' ? 'selected' : '' ?>>Dark Mode (Editorial HUD)</option>
                    <option value="light" <?= ($settings['theme_default'] ?? '') === 'light' ? 'selected' : '' ?>>Light Mode (Warm Paper)</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="copyright_text">Footer Copyright</label>
                <input type="text" id="copyright_text" name="copyright_text" class="form-control" value="<?= e($settings['copyright_text'] ?? '') ?>">
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 12px;">
            <button type="submit" class="btn-admin btn-admin-primary">Save Settings</button>
        </div>
    </form>
</div>
