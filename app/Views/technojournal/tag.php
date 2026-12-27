<div class="tj-filter-bar">
    <div>
        <span class="tj-kicker">Tag</span>
        <h1 class="tj-page-heading">#<?= e($tag['name']) ?></h1>
    </div>
    <a href="<?= e(url('technojournal')) ?>">&larr; All Publications</a>
</div>

<?php if (empty($articles)): ?>
    <div class="tj-empty-state">
        <h3>No TechnoJournal articles tagged #<?= e($tag['name']) ?></h3>
    </div>
<?php else: ?>
    <div class="tj-card-grid">
        <?php foreach ($articles as $art):
            $date = !empty($art['published_at']) ? date('M j, Y', strtotime((string)$art['published_at'])) : '';
        ?>
        <article class="tj-card">
            <div class="tj-card-body">
                <div class="tj-meta-row">
                    <?php if (!empty($art['category_name'])): ?>
                        <a href="<?= e(url('technojournal/category/' . $art['category_slug'])) ?>" class="tj-cat-badge"><?= e($art['category_name']) ?></a>
                    <?php endif; ?>
                    <span class="tj-date-meta"><?= e($date) ?></span>
                </div>
                <h2 class="tj-card-title"><a href="<?= e(url('technojournal/' . $art['slug'])) ?>"><?= e($art['title']) ?></a></h2>
                <?php if (!empty($art['excerpt'])): ?><p class="tj-card-excerpt"><?= e($art['excerpt']) ?></p><?php endif; ?>
            </div>
            <div class="tj-card-foot">
                <span class="tj-date-meta"><?= (int)($art['reading_time_minutes'] ?? 1) ?> min read</span>
                <a href="<?= e(url('technojournal/' . $art['slug'])) ?>" class="tj-read-cta">Read &rarr;</a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
