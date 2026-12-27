<?php
$heading = trim((string)($section['title'] ?? 'Featured Projects'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$items = $projects ?? [];
$showEmpty = $config['show_empty'] ?? true;
if (empty($items) && !$showEmpty) {
    return;
}
?>
<section class="dyn-section dyn-featured-projects">
    <div class="console-section-head">
        <div>
            <h2 class="console-section-title"><?= e($heading) ?></h2>
            <?php if ($subtitle !== ''): ?><p class="console-section-sub"><?= e($subtitle) ?></p><?php endif; ?>
        </div>
        <a href="<?= e(url('work')) ?>" class="console-row-link">All work &rarr;</a>
    </div>

    <?php if (empty($items)): ?>
        <div class="console-card empty-state-inline">
            <span>No projects published yet. Add projects from the Administration Dashboard under Content Management &rarr; Projects.</span>
        </div>
    <?php elseif ($variant === 'list'): ?>
        <div class="console-list">
            <?php foreach ($items as $proj):
                $techs = json_decode((string)($proj['technologies_json'] ?? '[]'), true) ?: [];
            ?>
            <article class="console-row">
                <div>
                    <h3 class="console-row-title"><a href="<?= e(url('project/' . $proj['slug'])) ?>"><?= e($proj['title']) ?></a></h3>
                    <?php if (!empty($proj['tagline'])): ?><p class="console-row-sub"><?= e($proj['tagline']) ?></p><?php endif; ?>
                </div>
                <div class="console-row-meta"><?= e(implode(', ', array_slice($techs, 0, 3))) ?></div>
                <a href="<?= e(url('project/' . $proj['slug'])) ?>" class="console-row-link">Details &rarr;</a>
            </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="console-cards-3">
            <?php foreach ($items as $proj):
                $techs = json_decode((string)($proj['technologies_json'] ?? '[]'), true) ?: [];
                $thumb = trim((string)($proj['media_file_path'] ?? $proj['featured_image'] ?? ''));
            ?>
            <article class="console-card dyn-project-card">
                <?php if ($thumb !== ''): ?>
                    <a href="<?= e(url('project/' . $proj['slug'])) ?>" class="dyn-card-thumb">
                        <img src="<?= e(preg_match('#^https?://#i', $thumb) ? $thumb : asset($thumb)) ?>" alt="<?= e($proj['title']) ?>" loading="lazy" decoding="async">
                    </a>
                <?php endif; ?>
                <div class="dyn-card-body">
                    <div class="dyn-card-meta-row">
                        <span class="console-count-pill"><?= e(ucwords(str_replace('-', ' ', (string)($proj['category'] ?? 'Project')))) ?></span>
                        <?php if (!empty($proj['operational_status'])): ?>
                            <span class="dyn-status-tag"><?= e($proj['operational_status']) ?></span>
                        <?php endif; ?>
                    </div>
                    <h3 class="console-row-title"><a href="<?= e(url('project/' . $proj['slug'])) ?>"><?= e($proj['title']) ?></a></h3>
                    <?php if (!empty($proj['tagline'])): ?><p class="console-row-sub"><?= e($proj['tagline']) ?></p><?php endif; ?>
                    <?php if (!empty($techs)): ?>
                        <div class="dyn-tag-row">
                            <?php foreach (array_slice($techs, 0, 4) as $t): ?>
                                <span class="skill-badge"><?= e((string)$t) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="dyn-card-foot">
                    <a href="<?= e(url('project/' . $proj['slug'])) ?>" class="console-row-link">View project &rarr;</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
