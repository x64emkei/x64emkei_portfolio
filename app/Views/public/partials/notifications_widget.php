<?php
use App\Models\Notification;

$publicNotifications = $publicNotifications ?? null;
if ($publicNotifications === null) {
    try {
        $publicNotifications = Notification::getPublicActive(10);
    } catch (\Throwable) {
        $publicNotifications = [];
    }
}
$notifCount = count($publicNotifications);
$notifPayload = array_map(static function (array $n): array {
    $href = (string)($n['link_url'] ?? '');
    if ($href !== '' && !preg_match('#^https?://#i', $href)) {
        $href = url(ltrim($href, '/'));
    }
    return [
        'id' => (int)$n['id'],
        'updated_at' => (string)($n['updated_at'] ?? ''),
        'type' => (string)($n['type'] ?? 'announcement'),
        'label' => (string)($n['label'] ?? 'ANNOUNCEMENT'),
        'title' => (string)($n['title'] ?? ''),
        'message' => (string)($n['message'] ?? ''),
        'link_url' => $href,
        'link_label' => (string)($n['link_label'] ?? 'Read article'),
        'date' => !empty($n['published_at']) ? date('M j, Y', strtotime((string)$n['published_at'])) : '',
    ];
}, $publicNotifications);
?>
<div class="notif-panel" id="notificationsPanel" role="dialog" aria-modal="false" aria-label="Notifications and publications" hidden
     data-notifications='<?= e(json_encode($notifPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>'
     data-api-url="<?= e(url('api/notifications')) ?>">
    <div class="notif-panel-head">
        <div class="notif-panel-title">Updates &amp; Publications</div>
        <div class="notif-panel-actions">
            <button type="button" class="notif-dismiss-all" id="notifDismissAllBtn">Dismiss all</button>
            <button type="button" class="notif-close-btn" id="notifCloseBtn" aria-label="Close notifications">&times;</button>
        </div>
    </div>
    <div class="notif-panel-list" id="notifPanelList">
        <?php if ($notifCount === 0): ?>
            <div class="notif-empty">No recent announcements or new publications.</div>
        <?php endif; ?>
    </div>
</div>
