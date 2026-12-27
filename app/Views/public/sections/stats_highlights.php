<?php
$heading = trim((string)($section['title'] ?? 'Highlights'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$items = $statsItems ?? [];
?>
<section class="dyn-section dyn-stats">
    <?php if ($heading !== ''): ?>
        <div class="console-section-head">
            <div>
                <h2 class="console-section-title"><?= e($heading) ?></h2>
                <?php if ($subtitle !== ''): ?><p class="console-section-sub"><?= e($subtitle) ?></p><?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
    <?php if (!empty($items)): ?>
        <div class="dyn-stats-grid <?= $variant === 'strip' ? 'dyn-stats-strip' : '' ?>">
            <?php foreach ($items as $s): ?>
                <div class="dyn-stat-box">
                    <div class="dyn-stat-value"><?= e((string)($s['value'] ?? '0')) ?></div>
                    <div class="dyn-stat-label"><?= e((string)($s['label'] ?? '')) ?></div>
                    <?php if (!empty($s['note'])): ?>
                        <div class="dyn-stat-note"><?= e((string)$s['note']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
