<div class="tj-filter-bar">
    <div>
        <span class="tj-kicker">Category</span>
        <h1 class="tj-page-heading"><?= e($category['name']) ?></h1>
        <?php if (!empty($category['description'])): ?><p class="tj-filter-desc"><?= e($category['description']) ?></p><?php endif; ?>
    </div>
    <a href="<?= e(url('technojournal')) ?>">&larr; All Publications</a>
</div>

<?php if (empty($articles)): ?>
    <div class="tj-empty-state">
        <h3>No articles in <?= e($category['name']) ?> yet</h3>
        <p>Explore another topic from the navigation bar above.</p>
    </div>
<?php else: ?>
    <div class="tj-card-grid">
        <?php foreach ($articles as $art):
            $img = trim((string)($art['featured_image'] ?? ''));
            $date = !empty($art['published_at']) ? date('M j, Y', strtotime((string)$art['published_at'])) : '';
        ?>
        <article class="tj-card">
            <?php if ($img !== ''): ?>
                <a href="<?= e(url('technojournal/' . $art['slug'])) ?>" class="tj-card-media">
                    <img src="<?= e(preg_match('#^https?://#i', $img) ? $img : asset($img)) ?>" alt="<?= e($art['title']) ?>" loading="lazy" decoding="async">
                </a>
            <?php endif; ?>
            <div class="tj-card-body">
                <div class="tj-meta-row">
                    <span class="tj-date-meta"><?= e($date) ?></span>
                    <span class="tj-date-meta"><?= (int)($art['reading_time_minutes'] ?? 1) ?> min</span>
                </div>
                <h2 class="tj-card-title"><a href="<?= e(url('technojournal/' . $art['slug'])) ?>"><?= e($art['title']) ?></a></h2>
                <?php if (!empty($art['excerpt'])): ?><p class="tj-card-excerpt"><?= e($art['excerpt']) ?></p><?php endif; ?>
            </div>
            <div class="tj-card-foot">
                <a href="<?= e(url('technojournal/' . $art['slug'])) ?>" class="tj-read-cta">Read &rarr;</a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
