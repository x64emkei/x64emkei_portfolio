<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Pages</div>
        <h1 class="admin-page-title">Website Pages</h1>
        <p class="admin-page-subtitle">Customize page titles, independent SEO metadata, and dynamic section layouts without editing PHP files.</p>
    </div>
</header>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Page</th>
                <th>Route</th>
                <th>Sections</th>
                <th>SEO Title</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($pages ?? []) as $p):
                $route = $p['slug'] === 'home' ? '/' : '/' . $p['slug'];
            ?>
            <tr>
                <td>
                    <strong><?= e($p['title']) ?></strong>
                    <?php if (!empty($p['subtitle'])): ?>
                        <div style="font-size:0.8rem;color:var(--admin-text-muted);"><?= e($p['subtitle']) ?></div>
                    <?php endif; ?>
                </td>
                <td style="font-family:var(--admin-font-mono);font-size:0.8rem;"><?= e($route) ?></td>
                <td><?= (int)($p['active_section_count'] ?? 0) ?> active / <?= (int)($p['section_count'] ?? 0) ?> total</td>
                <td style="font-size:0.84rem;color:var(--admin-text-secondary);"><?= e($p['seo_title'] ?: ('x64emkei | ' . $p['title'])) ?></td>
                <td>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <a href="<?= e(url('admin/pages/' . $p['slug'])) ?>" class="btn-admin btn-admin-primary btn-admin-sm">Edit Page</a>
                        <a href="<?= e(url(ltrim($route, '/'))) ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin-outline btn-admin-sm">View &nearr;</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
