<?php
$heading = trim((string)($section['title'] ?? 'Announcements'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$items = $notifications ?? [];
?>
<section class="dyn-section dyn-announcements">
    <div class="console-section-head">
        <div>
            <h2 class="console-section-title"><?= e($heading) ?></h2>
            <?php if ($subtitle !== ''): ?><p class="console-section-sub"><?= e($subtitle) ?></p><?php endif; ?>
        </div>
    </div>

    <?php if (empty($items)): ?>
        <div class="console-card empty-state-inline">No active announcements at the moment.</div>
    <?php else: ?>
        <div class="<?= $variant === 'cards' ? 'console-cards-2' : 'console-list' ?>">
            <?php foreach ($items as $n):
                $href = (string)($n['link_url'] ?? '');
                if ($href !== '' && !preg_match('#^https?://#i', $href)) {
                    $href = url(ltrim($href, '/'));
                }
                $date = !empty($n['published_at']) ? date('M j, Y', strtotime((string)$n['published_at'])) : '';
            ?>
            <div class="<?= $variant === 'cards' ? 'console-card dyn-notice-card' : 'console-row console-row-2col' ?>">
                <div>
                    <div class="dyn-notice-label"><?= e($n['label'] ?? 'ANNOUNCEMENT') ?></div>
                    <div class="console-row-title"><?= e($n['title']) ?></div>
                    <div class="console-row-sub"><?= e($n['message']) ?></div>
                </div>
                <div class="dyn-notice-side">
                    <?php if ($date !== ''): ?><div class="console-row-meta"><?= e($date) ?></div><?php endif; ?>
                    <?php if ($href !== ''): ?>
                        <a href="<?= e($href) ?>" class="console-row-link"><?= e($n['link_label'] ?? 'Read article') ?> &rarr;</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
