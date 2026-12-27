<?php
$heading = trim((string)($section['title'] ?? 'Timeline'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$source = (string)($timelineSource ?? ($config['source'] ?? 'experience'));
$items = $timelineItems ?? [];
?>
<section class="dyn-section dyn-timeline">
    <div class="console-section-head">
        <div>
            <h2 class="console-section-title"><?= e($heading) ?></h2>
            <?php if ($subtitle !== ''): ?><p class="console-section-sub"><?= e($subtitle) ?></p><?php endif; ?>
        </div>
        <?php if (!empty($items)): ?><span class="console-count-pill"><?= count($items) ?> records</span><?php endif; ?>
    </div>

    <?php if (empty($items)): ?>
        <div class="console-card empty-state-inline">
            No <?= e($source) ?> entries published yet.
        </div>
    <?php else: ?>
        <div class="console-list dyn-timeline-list">
            <?php foreach ($items as $item):
                if ($source === 'education') {
                    $title = (string)($item['degree'] ?? '');
                    $org = (string)($item['institution'] ?? '');
                    $period = trim(((string)($item['period_start'] ?? '')) . (!empty($item['period_end']) ? ' – ' . $item['period_end'] : ''));
                    $desc = trim((string)($item['achievements'] ?? ($item['field_of_study'] ?? '')));
                } elseif ($source === 'experience') {
                    $title = (string)($item['title'] ?? '');
                    $org = (string)($item['organization'] ?? '');
                    $period = trim(((string)($item['period_start'] ?? '')) . (!empty($item['period_end']) ? ' – ' . $item['period_end'] : (!empty($item['period_start']) ? ' – Present' : '')));
                    $desc = trim((string)($item['description'] ?? ''));
                } else {
                    $title = (string)($item['title'] ?? '');
                    $org = (string)($item['subtitle'] ?? '');
                    $period = (string)($item['period'] ?? '');
                    $desc = (string)($item['description'] ?? '');
                }
            ?>
            <div class="console-row">
                <div>
                    <div class="console-row-title"><?= e($title) ?></div>
                    <?php if ($org !== ''): ?><div class="console-row-sub dyn-accent-text"><?= e($org) ?></div><?php endif; ?>
                </div>
                <div class="console-row-sub"><?= e($desc) ?></div>
                <div class="console-row-meta"><?= e($period) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
