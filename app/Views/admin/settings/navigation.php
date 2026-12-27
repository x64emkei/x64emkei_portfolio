<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Settings</div>
        <h1 class="admin-page-title">Primary Navigation</h1>
        <p class="admin-page-subtitle">The five primary navigation categories are permanently locked to preserve the x64emkei information architecture.</p>
    </div>
</header>

<div class="admin-card" style="max-width:760px;">
    <table class="admin-table">
        <thead><tr><th>#</th><th>Category</th><th>Route</th><th>Status</th></tr></thead>
        <tbody>
            <?php $i = 1; foreach (($navigation ?? []) as $item): ?>
            <tr>
                <td style="font-family:var(--admin-font-mono);"><?= $i++ ?></td>
                <td><strong><?= e($item['label']) ?></strong></td>
                <td style="font-family:var(--admin-font-mono);"><?= e($item['route']) ?></td>
                <td><span class="status-pill status-published">Locked &amp; Active</span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="muted-note" style="margin-top:14px;">Public navigation never displays Login, Register, Sign Up, or Administration links.</p>
</div>
