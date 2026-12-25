<div class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Diagnostics</div>
        <h1 class="admin-page-title">System Health &amp; Runtime</h1>
        <p class="admin-page-subtitle">Inspect PHP environment limits, loaded extensions, database connectivity, and table schema.</p>
    </div>
    <div class="admin-page-actions">
        <form method="POST" action="<?= e(url('admin/database/sync')) ?>" onsubmit="return confirm('Synchronize database schema and portfolio datasets now?');" style="margin: 0;">
            <?= csrf_field() ?>
            <button type="submit" class="btn-admin btn-admin-primary">&#x21bb; Run Database Sync</button>
        </form>
    </div>
</div>

<!-- Database Cluster Status -->
<div class="admin-card" style="border-left: 3px solid <?= ($systemInfo['database']['status'] === 'CONNECTED') ? 'var(--admin-green)' : 'var(--admin-magenta)' ?>;">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                <span class="status-pill <?= ($systemInfo['database']['status'] === 'CONNECTED') ? 'status-active' : 'status-danger' ?>">
                    <?= e($systemInfo['database']['status']) ?>
                </span>
                <h3 class="admin-card-title">Database Cluster</h3>
            </div>
            <p class="admin-card-subtitle">
                Schema: <strong style="color: var(--admin-text);"><?= e($systemInfo['database']['database'] ?? 'N/A') ?></strong> &bull;
                Active Tables: <strong style="color: var(--admin-green);"><?= (int)($systemInfo['database']['table_count'] ?? 0) ?></strong>
            </p>
        </div>
        <span style="font-family: var(--admin-font-mono); font-size: 0.74rem; color: var(--admin-text-muted);">
            Server Time: <?= e(date('Y-m-d H:i:s T')) ?>
        </span>
    </div>
</div>

<!-- Two-Column Diagnostics -->
<div class="layout-form-grid" style="gap: 22px; margin-bottom: 22px;">
    <div class="admin-card" style="margin-bottom: 0;">
        <div class="admin-card-header">
            <h3 class="admin-card-title">PHP Runtime Environment</h3>
        </div>
        <table class="admin-table">
            <tbody>
                <tr>
                    <td style="color: var(--admin-text-muted);">PHP Version</td>
                    <td style="font-family: var(--admin-font-mono); font-weight: 700; color: var(--admin-orange-bright);"><?= e($systemInfo['php_version']) ?></td>
                </tr>
                <tr>
                    <td style="color: var(--admin-text-muted);">Server Software</td>
                    <td><?= e($systemInfo['server_software']) ?></td>
                </tr>
                <tr>
                    <td style="color: var(--admin-text-muted);">Memory Limit</td>
                    <td style="font-family: var(--admin-font-mono);"><?= e($systemInfo['memory_limit']) ?></td>
                </tr>
                <tr>
                    <td style="color: var(--admin-text-muted);">Max Execution Time</td>
                    <td style="font-family: var(--admin-font-mono);"><?= e($systemInfo['max_execution_time']) ?>s</td>
                </tr>
                <tr>
                    <td style="color: var(--admin-text-muted);">Upload / Post Limit</td>
                    <td style="font-family: var(--admin-font-mono);"><?= e($systemInfo['upload_max_filesize']) ?> / <?= e($systemInfo['post_max_size']) ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="admin-card" style="margin-bottom: 0;">
        <div class="admin-card-header">
            <h3 class="admin-card-title">Required PHP Extensions</h3>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Extension</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($systemInfo['extensions'] as $ext => $loaded): ?>
                    <tr>
                        <td style="font-family: var(--admin-font-mono); color: var(--admin-text);"><?= e($ext) ?></td>
                        <td>
                            <?php if ($loaded): ?>
                                <span class="status-pill status-active">LOADED</span>
                            <?php else: ?>
                                <span class="status-pill status-danger">MISSING</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Active Database Tables -->
<?php if (!empty($systemInfo['database']['tables'])): ?>
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="admin-card-title">Active Database Tables (<?= count($systemInfo['database']['tables']) ?>)</h3>
        </div>
        <div class="admin-content-grid" style="gap: 10px;">
            <?php foreach ($systemInfo['database']['tables'] as $tbl): ?>
                <div style="background: var(--admin-inset); border: 1px solid var(--admin-border); padding: 9px 12px; border-radius: 4px; font-family: var(--admin-font-mono); font-size: 0.78rem; color: var(--admin-text-secondary);">
                    <span style="color: var(--admin-orange); margin-right: 6px;">&rsaquo;</span><?= e($tbl) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
