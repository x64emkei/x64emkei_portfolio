<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Notifications</div>
        <h1 class="admin-page-title">Publication &amp; Site Announcements</h1>
        <p class="admin-page-subtitle">Manage manual announcements and automatic notifications generated when articles are published. Drafts are never shown publicly.</p>
    </div>
</header>

<section class="admin-card" style="margin-bottom:24px;">
    <h2 class="admin-card-title" style="margin-bottom:14px;">Create Manual Announcement</h2>
    <form method="POST" action="<?= e(url('admin/notifications')) ?>">
        <?= csrf_field() ?>
        <div class="editor-row-2">
            <div class="form-group"><label class="form-label" for="nLabel">Label</label><input type="text" id="nLabel" name="label" class="form-control" value="ANNOUNCEMENT"></div>
            <div class="form-group"><label class="form-label" for="nTitle">Title *</label><input type="text" id="nTitle" name="title" class="form-control" required placeholder="Short headline"></div>
        </div>
        <div class="form-group"><label class="form-label" for="nMsg">Message *</label><textarea id="nMsg" name="message" class="form-control" rows="2" required placeholder="Concise announcement description..."></textarea></div>
        <div class="editor-row-2">
            <div class="form-group"><label class="form-label" for="nLink">Link URL (optional)</label><input type="text" id="nLink" name="link_url" class="form-control" placeholder="/technojournal"></div>
            <div class="form-group"><label class="form-label" for="nLinkLbl">Link Label</label><input type="text" id="nLinkLbl" name="link_label" class="form-control" value="Read more"></div>
        </div>
        <div class="editor-row-2">
            <div class="form-group"><label class="form-label" for="nPubAt">Publish At</label><input type="datetime-local" id="nPubAt" name="published_at" class="form-control"></div>
            <div class="form-group"><label class="form-label" for="nExpAt">Expires At (optional)</label><input type="datetime-local" id="nExpAt" name="expires_at" class="form-control"></div>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <label class="editor-check" style="margin:0;"><input type="checkbox" name="is_active" value="1" checked><span>Active (Visible to public)</span></label>
            <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Publish Announcement</button>
        </div>
    </form>
</section>

<section class="admin-card">
    <h2 class="admin-card-title" style="margin-bottom:14px;">All Notifications (<?= count($notifications ?? []) ?>)</h2>
    <?php if (empty($notifications)): ?>
        <p class="muted-note">No notifications yet. Publishing an article with notifications enabled creates one automatically.</p>
    <?php else: ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Notification</th><th>Type</th><th>State</th><th>Schedule / Expiry</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($notifications as $n):
                        $now = time();
                        $isExpired = !empty($n['expires_at']) && strtotime((string)$n['expires_at']) <= $now;
                        $isFuture = !empty($n['published_at']) && strtotime((string)$n['published_at']) > $now;
                        $isLinkedDraft = !empty($n['article_id']) && (($n['article_status'] ?? '') !== 'published' || ($n['article_visibility'] ?? 'public') !== 'public');
                        if (empty($n['is_active'])) { $state = 'Hidden'; $pill = 'status-danger'; }
                        elseif ($isLinkedDraft) { $state = 'Draft Linked'; $pill = 'status-warning'; }
                        elseif ($isExpired) { $state = 'Expired'; $pill = 'status-danger'; }
                        elseif ($isFuture) { $state = 'Scheduled'; $pill = 'status-warning'; }
                        else { $state = 'Active'; $pill = 'status-published'; }
                    ?>
                    <tr>
                        <td>
                            <div style="font-family:var(--admin-font-mono);font-size:0.7rem;color:var(--admin-orange);"><?= e($n['label']) ?></div>
                            <strong><?= e($n['title']) ?></strong>
                            <div style="font-size:0.8rem;color:var(--admin-text-muted);"><?= e($n['message']) ?></div>
                        </td>
                        <td><?= e(ucfirst((string)$n['type'])) ?> (<?= e($n['source_publication']) ?>)</td>
                        <td><span class="status-pill <?= $pill ?>"><?= $state ?></span></td>
                        <td style="font-family:var(--admin-font-mono);font-size:0.74rem;white-space:nowrap;">
                            <div>Pub: <?= !empty($n['published_at']) ? e(date('Y-m-d H:i', strtotime((string)$n['published_at']))) : 'Now' ?></div>
                            <div>Exp: <?= !empty($n['expires_at']) ? e(date('Y-m-d H:i', strtotime((string)$n['expires_at']))) : 'Never' ?></div>
                        </td>
                        <td>
                            <div class="tj-row-actions">
                                <form method="POST" action="<?= e(url('admin/notifications/' . (int)$n['id'] . '/toggle')) ?>" style="display:inline;margin:0;">
                                    <?= csrf_field() ?><button type="submit" class="btn-admin btn-admin-outline btn-admin-sm"><?= empty($n['is_active']) ? 'Enable' : 'Disable' ?></button>
                                </form>
                                <form method="POST" action="<?= e(url('admin/notifications/' . (int)$n['id'] . '/delete')) ?>" style="display:inline;margin:0;" onsubmit="return confirm('Delete this notification?');">
                                    <?= csrf_field() ?><button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
