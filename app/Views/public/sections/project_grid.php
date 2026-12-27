<?php
$heading = trim((string)($section['title'] ?? 'Projects & Work'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$items = $projects ?? [];
$catMap = $categories ?? \App\Models\Project::CATEGORIES;
$showFilters = $config['show_filters'] ?? true;
?>
<section class="dyn-section dyn-project-grid">
    <div class="console-section-head">
        <div>
            <h2 class="console-section-title"><?= e($heading) ?></h2>
            <?php if ($subtitle !== ''): ?><p class="console-section-sub"><?= e($subtitle) ?></p><?php endif; ?>
        </div>
        <span class="console-count-pill"><?= count($items) ?> projects</span>
    </div>

    <?php if (empty($items)): ?>
        <div class="console-card empty-state-inline">
            No published projects yet. Add projects in the Administration Dashboard under Content Management &rarr; Projects.
        </div>
    <?php else: ?>
        <?php if ($showFilters): ?>
            <div class="subnav-tabs dyn-filter-tabs" role="tablist" aria-label="Filter projects by category">
                <button type="button" class="subnav-btn active" data-project-filter="all" role="tab" aria-selected="true">All</button>
                <?php foreach ($catMap as $slug => $label): ?>
                    <button type="button" class="subnav-btn" data-project-filter="<?= e($slug) ?>" role="tab" aria-selected="false"><?= e($label) ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="<?= $variant === 'list' ? 'console-list' : 'console-cards-3' ?>" data-project-grid>
            <?php foreach ($items as $proj):
                $catSlug = slugify((string)($proj['category'] ?? 'software-development'));
                $techs = json_decode((string)($proj['technologies_json'] ?? '[]'), true) ?: [];
                $thumb = trim((string)($proj['media_file_path'] ?? $proj['featured_image'] ?? ''));
                $catLabel = $catMap[$catSlug] ?? ucwords(str_replace('-', ' ', $catSlug));
            ?>
                <?php if ($variant === 'list'): ?>
                    <article class="console-row" data-project-item data-project-category="<?= e($catSlug) ?>">
                        <div>
                            <h3 class="console-row-title"><a href="<?= e(url('project/' . $proj['slug'])) ?>"><?= e($proj['title']) ?></a></h3>
                            <?php if (!empty($proj['tagline'])): ?><p class="console-row-sub"><?= e($proj['tagline']) ?></p><?php endif; ?>
                        </div>
                        <div class="console-row-meta"><?= e($catLabel) ?><?php if (!empty($proj['operational_status'])): ?> &middot; <?= e($proj['operational_status']) ?><?php endif; ?></div>
                        <a href="<?= e(url('project/' . $proj['slug'])) ?>" class="console-row-link">Details &rarr;</a>
                    </article>
                <?php else: ?>
                    <article class="console-card dyn-project-card" data-project-item data-project-category="<?= e($catSlug) ?>">
                        <?php if ($thumb !== ''): ?>
                            <a href="<?= e(url('project/' . $proj['slug'])) ?>" class="dyn-card-thumb">
                                <img src="<?= e(preg_match('#^https?://#i', $thumb) ? $thumb : asset($thumb)) ?>" alt="<?= e($proj['title']) ?>" loading="lazy" decoding="async">
                            </a>
                        <?php endif; ?>
                        <div class="dyn-card-body">
                            <div class="dyn-card-meta-row">
                                <span class="console-count-pill"><?= e($catLabel) ?></span>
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
                            <?php if (!empty($proj['github_url'])): ?>
                                <a href="<?= e($proj['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="console-row-meta">Source &nearr;</a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
