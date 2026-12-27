<?php
use App\Services\TechIconRegistry;

$heading = trim((string)($section['title'] ?? 'Built With'));
$subtitle = trim((string)($section['subtitle'] ?? 'Built with a combination of technologies, tools, and open-source software.'));
$showDescriptions = $config['show_descriptions'] ?? true;
$grouped = $techGrouped ?? [];
$flat = $techItems ?? [];
?>
<section class="dyn-section dyn-tech-stack">
    <div class="console-section-head">
        <div>
            <h2 class="console-section-title"><?= e($heading) ?></h2>
            <?php if ($subtitle !== ''): ?><p class="console-section-sub"><?= e($subtitle) ?></p><?php endif; ?>
        </div>
    </div>

    <?php if (empty($flat)): ?>
        <div class="console-card empty-state-inline">
            No technologies configured yet. Manage entries in Administration &rarr; Content Management &rarr; Technology Stack.
        </div>
    <?php elseif ($variant === 'compact'): ?>
        <div class="dyn-tech-compact">
            <?php foreach ($flat as $tech):
                $isHl = !empty($tech['is_highlighted']);
                $iconHtml = TechIconRegistry::render($tech);
                $url = trim((string)($tech['official_url'] ?? ''));
            ?>
                <?php if ($url !== ''): ?>
                    <a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer" class="dyn-tech-compact-item <?= $isHl ? 'is-highlighted' : '' ?>" title="<?= e($tech['description'] ?? $tech['name']) ?>">
                        <?= $iconHtml ?>
                        <span><?= e($tech['name']) ?></span>
                    </a>
                <?php else: ?>
                    <span class="dyn-tech-compact-item <?= $isHl ? 'is-highlighted' : '' ?>" title="<?= e($tech['description'] ?? $tech['name']) ?>">
                        <?= $iconHtml ?>
                        <span><?= e($tech['name']) ?></span>
                    </span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="dyn-tech-grouped">
            <?php foreach ($grouped as $category => $items): ?>
                <div class="dyn-tech-group">
                    <h3 class="dyn-tech-group-title"><?= e((string)$category) ?></h3>
                    <div class="dyn-tech-grid">
                        <?php foreach ($items as $tech):
                            $isHl = !empty($tech['is_highlighted']);
                            $iconHtml = TechIconRegistry::render($tech);
                            $url = trim((string)($tech['official_url'] ?? ''));
                        ?>
                            <div class="dyn-tech-card <?= $isHl ? 'is-highlighted' : '' ?>">
                                <div class="dyn-tech-card-head">
                                    <?= $iconHtml ?>
                                    <?php if ($url !== ''): ?>
                                        <a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer" class="dyn-tech-name"><?= e($tech['name']) ?> &nearr;</a>
                                    <?php else: ?>
                                        <span class="dyn-tech-name"><?= e($tech['name']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($showDescriptions && !empty($tech['description'])): ?>
                                    <p class="dyn-tech-desc"><?= e($tech['description']) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
