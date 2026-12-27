<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Dashboard</div>
        <h1 class="admin-page-title">Website Overview</h1>
        <p class="admin-page-subtitle">Manage pages, portfolio content, Journal, TechnoJournal, media assets, and announcements.</p>
    </div>
    <div class="admin-page-actions">
        <a href="<?= e(url('admin/publishing/journal/create')) ?>" class="btn-admin btn-admin-outline">+ Journal Entry</a>
        <a href="<?= e(url('technojournal/manage/create')) ?>" class="btn-admin btn-admin-primary">+ TechnoJournal Article</a>
    </div>
</header>

<div class="admin-kpi-grid">
    <a href="<?= e(url('admin/pages')) ?>" class="admin-kpi-card">
        <div class="admin-kpi-top"><span class="admin-kpi-label">Pages</span><span class="admin-kpi-arrow">&rarr;</span></div>
        <div class="admin-kpi-value"><?= (int)($stats['pages'] ?? 0) ?></div>
        <div class="admin-kpi-meta">Dynamic section-driven pages</div>
    </a>
    <a href="<?= e(url('admin/projects')) ?>" class="admin-kpi-card">
        <div class="admin-kpi-top"><span class="admin-kpi-label">Projects</span><span class="admin-kpi-arrow">&rarr;</span></div>
        <div class="admin-kpi-value"><?= (int)($stats['published_projects'] ?? 0) ?></div>
        <div class="admin-kpi-meta"><?= (int)($stats['draft_projects'] ?? 0) ?> drafts</div>
    </a>
    <a href="<?= e(url('admin/publishing/journal')) ?>" class="admin-kpi-card">
        <div class="admin-kpi-top"><span class="admin-kpi-label">Journal</span><span class="admin-kpi-arrow">&rarr;</span></div>
        <div class="admin-kpi-value"><?= (int)($stats['journal_published'] ?? 0) ?></div>
        <div class="admin-kpi-meta"><?= (int)($stats['journal_drafts'] ?? 0) ?> drafts &bull; <?= (int)($stats['journal_scheduled'] ?? 0) ?> scheduled</div>
    </a>
    <a href="<?= e(url('admin/publishing/technojournal')) ?>" class="admin-kpi-card">
        <div class="admin-kpi-top"><span class="admin-kpi-label">TechnoJournal</span><span class="admin-kpi-arrow">&rarr;</span></div>
        <div class="admin-kpi-value"><?= (int)($stats['tj_published'] ?? 0) ?></div>
        <div class="admin-kpi-meta"><?= (int)($stats['tj_drafts'] ?? 0) ?> drafts &bull; <?= (int)($stats['tj_scheduled'] ?? 0) ?> scheduled</div>
    </a>
    <a href="<?= e(url('admin/notifications')) ?>" class="admin-kpi-card">
        <div class="admin-kpi-top"><span class="admin-kpi-label">Notifications</span><span class="admin-kpi-arrow">&rarr;</span></div>
        <div class="admin-kpi-value"><?= (int)($stats['active_notifications'] ?? 0) ?></div>
        <div class="admin-kpi-meta">Active public announcements</div>
    </a>
    <a href="<?= e(url('admin/media')) ?>" class="admin-kpi-card">
        <div class="admin-kpi-top"><span class="admin-kpi-label">Media Library</span><span class="admin-kpi-arrow">&rarr;</span></div>
        <div class="admin-kpi-value"><?= (int)($stats['media_count'] ?? 0) ?></div>
        <div class="admin-kpi-meta"><?= round(((int)($stats['storage_bytes'] ?? 0)) / 1048576, 1) ?> MB used</div>
    </a>
</div>

<div class="admin-dashboard-grid">
    <section class="admin-section">
        <div class="admin-section-head">
            <h2 class="admin-section-title">Drafts Queue</h2>
            <a href="<?= e(url('admin/publishing/journal')) ?>" class="btn-admin btn-admin-outline btn-admin-sm">Open Publishing</a>
        </div>
        <?php if (empty($draftArticles)): ?>
            <p class="admin-card-subtitle" style="padding:16px 0;border-top:1px solid var(--admin-border);">No drafts waiting for review.</p>
        <?php else: ?>
            <table class="admin-table admin-table-compact">
                <thead><tr><th>Title</th><th>Publication</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($draftArticles as $d):
                        $pub = (string)$d['publication'];
                        $editUrl = $pub === 'technojournal' ? url('technojournal/manage/edit/' . (int)$d['id']) : url('admin/publishing/journal/edit/' . (int)$d['id']);
                    ?>
                        <tr>
                            <td><strong><?= e($d['title']) ?></strong></td>
                            <td><?= $pub === 'technojournal' ? 'TechnoJournal' : 'Journal' ?></td>
                            <td><a href="<?= e($editUrl) ?>" class="btn-admin btn-admin-outline btn-admin-sm">Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section class="admin-section">
        <div class="admin-section-head">
            <h2 class="admin-section-title">Recent Messages</h2>
            <a href="<?= e(url('admin/messages')) ?>" class="btn-admin btn-admin-outline btn-admin-sm">Inbox (<?= (int)($stats['unread_messages'] ?? 0) ?>)</a>
        </div>
        <?php if (empty($recentMessages)): ?>
            <p class="admin-card-subtitle" style="padding:16px 0;border-top:1px solid var(--admin-border);">No inquiries received yet.</p>
        <?php else: ?>
            <table class="admin-table admin-table-compact">
                <thead><tr><th>Sender</th><th>Subject</th><th>Date</th></tr></thead>
                <tbody>
                    <?php foreach ($recentMessages as $msg): ?>
                        <tr>
                            <td><strong><?= e($msg['sender_name']) ?></strong></td>
                            <td><?= e($msg['subject']) ?></td>
                            <td style="font-family:var(--admin-font-mono);font-size:0.75rem;"><?= e(date('M d', strtotime((string)$msg['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</div>

<section class="admin-section" style="margin-top:28px;">
    <div class="admin-section-head">
        <h2 class="admin-section-title">Recent Activity</h2>
        <a href="<?= e(url('admin/system')) ?>" class="btn-admin btn-admin-outline btn-admin-sm">System Health</a>
    </div>
    <?php if (empty($recentActivity)): ?>
        <p class="admin-card-subtitle" style="padding:16px 0;border-top:1px solid var(--admin-border);">No activity recorded yet.</p>
    <?php else: ?>
        <div class="admin-timeline">
            <?php foreach ($recentActivity as $log): ?>
                <div class="admin-timeline-item">
                    <div class="admin-timeline-head">
                        <span class="admin-timeline-action"><?= e($log['action']) ?></span>
                        <span class="admin-timeline-time"><?= e(date('M d, H:i', strtotime((string)$log['created_at']))) ?></span>
                    </div>
                    <div class="admin-timeline-desc"><?= e($log['description']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
