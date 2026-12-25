<!-- NON-CARD: Open Console Header -->
<header class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Dashboard</h1>
        <p class="admin-page-subtitle">Overview of portfolio content, unread messages, storage usage, and recent operator activity.</p>
    </div>
    <div class="admin-page-actions">
        <a href="<?= e(url('admin/projects/create')) ?>" class="btn-admin btn-admin-primary">+ New project</a>
        <a href="<?= e(url('admin/articles/create')) ?>" class="btn-admin btn-admin-outline">+ New article</a>
    </div>
</header>

<!-- CARDS: Compact 3x2 KPI Summary Grid -->
<div class="admin-kpi-grid">
    <a href="<?= e(url('admin/projects')) ?>" class="admin-kpi-card">
        <div class="admin-kpi-top">
            <span class="admin-kpi-label">Projects</span>
            <span class="admin-kpi-arrow">&rarr;</span>
        </div>
        <div class="admin-kpi-value"><?= e((string)($stats['total_projects'] ?? 0)) ?></div>
        <div class="admin-kpi-meta"><?= e((string)($stats['published_projects'] ?? 0)) ?> published &bull; <?= e((string)($stats['draft_projects'] ?? 0)) ?> drafts</div>
    </a>

    <a href="<?= e(url('admin/messages')) ?>" class="admin-kpi-card">
        <div class="admin-kpi-top">
            <span class="admin-kpi-label">Unread Messages</span>
            <span class="admin-kpi-arrow">&rarr;</span>
        </div>
        <div class="admin-kpi-value"><?= e((string)($stats['unread_messages'] ?? 0)) ?></div>
        <div class="admin-kpi-meta"><?= e((string)($stats['total_messages'] ?? 0)) ?> total inquiries</div>
    </a>

    <a href="<?= e(url('admin/skills')) ?>" class="admin-kpi-card">
        <div class="admin-kpi-top">
            <span class="admin-kpi-label">Skills Matrix</span>
            <span class="admin-kpi-arrow">&rarr;</span>
        </div>
        <div class="admin-kpi-value"><?= e((string)($stats['total_skills'] ?? 0)) ?></div>
        <div class="admin-kpi-meta">Languages &amp; infrastructure</div>
    </a>

    <a href="<?= e(url('admin/hardware')) ?>" class="admin-kpi-card">
        <div class="admin-kpi-top">
            <span class="admin-kpi-label">Hardware Archive</span>
            <span class="admin-kpi-arrow">&rarr;</span>
        </div>
        <div class="admin-kpi-value"><?= e((string)($stats['total_hardware'] ?? 0)) ?></div>
        <div class="admin-kpi-meta">Lab nodes &amp; vintage systems</div>
    </a>

    <a href="<?= e(url('admin/achievements')) ?>" class="admin-kpi-card">
        <div class="admin-kpi-top">
            <span class="admin-kpi-label">Recognitions</span>
            <span class="admin-kpi-arrow">&rarr;</span>
        </div>
        <div class="admin-kpi-value"><?= e((string)($stats['total_achievements'] ?? 0)) ?></div>
        <div class="admin-kpi-meta">Academic &amp; professional honors</div>
    </a>

    <a href="<?= e(url('admin/media')) ?>" class="admin-kpi-card">
        <div class="admin-kpi-top">
            <span class="admin-kpi-label">Media &amp; Runtime</span>
            <span class="admin-kpi-arrow">&rarr;</span>
        </div>
        <div class="admin-kpi-value"><?= round(((int)($stats['storage_bytes'] ?? 0)) / 1048576, 1) ?> MB</div>
        <div class="admin-kpi-meta">PHP <?= e((string)($stats['php_version'] ?? PHP_VERSION)) ?> &bull; <?= e((string)($stats['total_sections'] ?? 0)) ?> sections</div>
    </a>
</div>

<!-- CARD: Database Sync Action Callout -->
<div class="admin-card admin-sync-banner">
    <div>
        <h2 class="admin-card-title" style="margin-bottom: 3px;">Portfolio Dataset Synchronization</h2>
        <p class="admin-card-subtitle">Run migrations and refresh seeded records across projects, hardware, skills, education, and services.</p>
    </div>
    <form method="POST" action="<?= e(url('admin/database/sync')) ?>" onsubmit="return confirm('Synchronize database with portfolio archives?');" style="margin: 0;">
        <?= csrf_field() ?>
        <button type="submit" class="btn-admin btn-admin-outline">&#x21bb; Sync database</button>
    </form>
</div>

<!-- NON-CARD: Open Two-Column Operational Feed (Hairline Table + Hairline Timeline) -->
<div class="admin-dashboard-grid">
    <!-- Recent Messages (Open Table on Canvas) -->
    <section class="admin-section">
        <div class="admin-section-head">
            <h2 class="admin-section-title">Recent Messages</h2>
            <a href="<?= e(url('admin/messages')) ?>" class="btn-admin btn-admin-outline btn-admin-sm">Open inbox</a>
        </div>
        <?php if (empty($recentMessages)): ?>
            <p class="admin-card-subtitle" style="padding: 16px 0; border-top: 1px solid var(--admin-border);">No contact inquiries recorded yet.</p>
        <?php else: ?>
            <table class="admin-table admin-table-compact">
                <thead>
                    <tr>
                        <th>Sender</th>
                        <th>Subject</th>
                        <th>Received</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentMessages as $msg): ?>
                        <tr>
                            <td>
                                <strong style="color: var(--admin-text);"><?= e($msg['sender_name']) ?></strong><br>
                                <span style="font-size: 0.78rem; color: var(--admin-text-muted);"><?= e($msg['sender_email']) ?></span>
                            </td>
                            <td>
                                <?php if (empty($msg['is_read'])): ?>
                                    <span class="status-pill status-danger" style="margin-right: 6px;">New</span>
                                <?php endif; ?>
                                <?= e($msg['subject']) ?>
                            </td>
                            <td style="font-family: var(--admin-font-mono); font-size: 0.74rem; color: var(--admin-text-muted); white-space: nowrap;">
                                <?= e(date('M d, H:i', strtotime($msg['created_at']))) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <!-- Activity Log (Open Hairline List on Canvas) -->
    <section class="admin-section">
        <div class="admin-section-head">
            <h2 class="admin-section-title">Activity Log</h2>
            <a href="<?= e(url('admin/system')) ?>" class="btn-admin btn-admin-outline btn-admin-sm">System health</a>
        </div>
        <?php if (empty($recentActivity)): ?>
            <p class="admin-card-subtitle" style="padding: 16px 0; border-top: 1px solid var(--admin-border);">No administrative operations logged yet.</p>
        <?php else: ?>
            <div class="admin-timeline">
                <?php foreach ($recentActivity as $log): ?>
                    <div class="admin-timeline-item">
                        <div class="admin-timeline-head">
                            <span class="admin-timeline-action"><?= e($log['action']) ?></span>
                            <span class="admin-timeline-time"><?= e(date('M d, H:i', strtotime($log['created_at']))) ?></span>
                        </div>
                        <div class="admin-timeline-desc"><?= e($log['description']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
