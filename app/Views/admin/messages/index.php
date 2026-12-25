<header class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Inbox Messages</h1>
        <p class="admin-page-subtitle">Review incoming inquiries submitted through the portfolio contact form.</p>
    </div>
    <div class="admin-page-actions">
        <span class="status-pill <?= ((int)($unreadCount ?? 0) > 0) ? 'status-danger' : 'status-active' ?>">
            Unread: <?= (int)($unreadCount ?? 0) ?> &bull; Total: <?= count($messages ?? []) ?>
        </span>
    </div>
</header>

<?php if (empty($messages)): ?>
    <div class="admin-card">
        <p class="admin-card-subtitle">No contact inquiries or messages have been received yet.</p>
    </div>
<?php else: ?>
    <!-- NON-CARD: Open Tailscale-style inbox table -->
    <table class="admin-table">
        <thead>
            <tr>
                <th>Status</th>
                <th>Sender</th>
                <th>Subject &amp; Message</th>
                <th>Received</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $msg): ?>
                <tr style="<?= !$msg['is_read'] ? 'background: rgba(220, 24, 53, 0.05);' : '' ?>">
                    <td>
                        <?php if (!$msg['is_read']): ?>
                            <span class="status-pill status-danger">New</span>
                        <?php else: ?>
                            <span class="status-pill status-muted">Read</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong style="color: var(--admin-text);"><?= e($msg['sender_name']) ?></strong><br>
                        <a href="mailto:<?= e($msg['sender_email']) ?>" style="font-size: 0.78rem; color: var(--admin-orange); text-decoration: none;"><?= e($msg['sender_email']) ?></a>
                    </td>
                    <td style="max-width: 440px;">
                        <div style="font-weight: 600; color: var(--admin-text);"><?= e($msg['subject']) ?></div>
                        <div style="color: var(--admin-text-secondary); font-size: 0.84rem; margin-top: 4px; white-space: pre-wrap; line-height: 1.5;"><?= e($msg['message_body']) ?></div>
                    </td>
                    <td style="font-family: var(--admin-font-mono); font-size: 0.74rem; color: var(--admin-text-muted); white-space: nowrap;">
                        <?= e(date('M d, Y H:i', strtotime($msg['created_at']))) ?><br>
                        <span><?= e($msg['sender_ip']) ?></span>
                    </td>
                    <td style="text-align: right; white-space: nowrap;">
                        <div style="display: inline-flex; gap: 6px;">
                            <form action="<?= e(url('admin/messages/' . $msg['id'] . '/read')) ?>" method="POST" style="margin: 0;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm">
                                    <?= $msg['is_read'] ? 'Mark unread' : 'Mark read' ?>
                                </button>
                            </form>
                            <form action="<?= e(url('admin/messages/' . $msg['id'] . '/delete')) ?>" method="POST" onsubmit="return confirm('Delete this message permanently?');" style="margin: 0;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">&times;</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
