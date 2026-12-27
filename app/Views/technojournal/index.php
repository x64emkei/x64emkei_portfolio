<?php
$hasSearch = trim((string)($search ?? '')) !== '';
$listArticles = $articles ?? [];
?>
<?php if ($hasSearch): ?>
    <div class="tj-filter-bar">
        <span>Search results for <strong>&ldquo;<?= e($search) ?>&rdquo;</strong> (<?= count($listArticles) ?>)</span>
        <a href="<?= e(url('technojournal')) ?>">Clear search</a>
    </div>
<?php elseif (!empty($featured) && ($currentPage ?? 1) === 1):
    $featImg = trim((string)($featured['featured_image'] ?? ''));
    $featDate = !empty($featured['published_at']) ? date('M j, Y', strtotime((string)$featured['published_at'])) : '';
?>
    <article class="tj-lead-card">
        <?php if ($featImg !== ''): ?>
            <a href="<?= e(url('technojournal/' . $featured['slug'])) ?>" class="tj-lead-media">
                <img src="<?= e(preg_match('#^https?://#i', $featImg) ? $featImg : asset($featImg)) ?>" alt="<?= e($featured['title']) ?>" loading="eager" decoding="async">
            </a>
        <?php endif; ?>
        <div class="tj-lead-body">
            <div class="tj-meta-row">
                <span class="tj-kicker">Featured Publication</span>
                <?php if (!empty($featured['category_name'])): ?>
                    <a href="<?= e(url('technojournal/category/' . $featured['category_slug'])) ?>" class="tj-cat-badge"><?= e($featured['category_name']) ?></a>
                <?php endif; ?>
            </div>
            <h1 class="tj-lead-title">
                <a href="<?= e(url('technojournal/' . $featured['slug'])) ?>"><?= e($featured['title']) ?></a>
            </h1>
            <?php if (!empty($featured['excerpt'])): ?>
                <p class="tj-lead-excerpt"><?= e($featured['excerpt']) ?></p>
            <?php endif; ?>
            <div class="tj-lead-foot">
                <span class="tj-date-meta"><?= e($featDate) ?><?php if ($featDate !== ''): ?> &middot; <?php endif; ?><?= (int)($featured['reading_time_minutes'] ?? 1) ?> min read</span>
                <a href="<?= e(url('technojournal/' . $featured['slug'])) ?>" class="tj-read-cta">Read article &rarr;</a>
            </div>
        </div>
    </article>
<?php endif; ?>

<section class="tj-latest-section" aria-label="Latest Publications">
    <div class="tj-section-head">
        <h2><?= $hasSearch ? 'Matching Publications' : 'Latest Publications' ?></h2>
        <a href="<?= e(url('technojournal/archive')) ?>">View full archive &rarr;</a>
    </div>

    <?php if (empty($listArticles)): ?>
        <div class="tj-empty-state">
            <h3><?= $hasSearch ? 'No matching articles' : 'TechnoJournal is ready for publication' ?></h3>
            <p><?= $hasSearch ? 'Try a different keyword or browse the topic bar above.' : 'Published technical articles, tutorials, systems notes, and experiments will appear here.' ?></p>
        </div>
    <?php else: ?>
        <div class="tj-card-grid">
            <?php foreach ($listArticles as $art):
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
                        <?php if (!empty($art['category_name'])): ?>
                            <a href="<?= e(url('technojournal/category/' . $art['category_slug'])) ?>" class="tj-cat-badge"><?= e($art['category_name']) ?></a>
                        <?php endif; ?>
                        <span class="tj-date-meta"><?= (int)($art['reading_time_minutes'] ?? 1) ?> min</span>
                    </div>
                    <h3 class="tj-card-title">
                        <a href="<?= e(url('technojournal/' . $art['slug'])) ?>"><?= e($art['title']) ?></a>
                    </h3>
                    <?php if (!empty($art['excerpt'])): ?>
                        <p class="tj-card-excerpt"><?= e($art['excerpt']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="tj-card-foot">
                    <time class="tj-date-meta"><?= e($date) ?></time>
                    <a href="<?= e(url('technojournal/' . $art['slug'])) ?>" class="tj-read-cta">Read &rarr;</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <?php if (($totalPages ?? 1) > 1): ?>
            <nav class="ed-pagination" aria-label="TechnoJournal Pagination">
                <?php if ($currentPage > 1): ?>
                    <a href="<?= e(url('technojournal?page=' . ($currentPage - 1))) ?>">&larr; Newer</a>
                <?php endif; ?>
                <span>Page <?= (int)$currentPage ?> of <?= (int)$totalPages ?></span>
                <?php if ($currentPage < $totalPages): ?>
                    <a href="<?= e(url('technojournal?page=' . ($currentPage + 1))) ?>">Older &rarr;</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php if (!empty($tags) || !empty($categories)): ?>
<section class="tj-index-strip">
    <div>
        <h3 class="tj-index-title">Topics &amp; Categories</h3>
        <div class="tj-chip-list">
            <?php foreach (($categories ?? []) as $cat): ?>
                <a href="<?= e(url('technojournal/category/' . $cat['slug'])) ?>" class="tj-chip">
                    <?= e($cat['name']) ?> <span>(<?= (int)($cat['article_count'] ?? 0) ?>)</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php if (!empty($tags)): ?>
    <div>
        <h3 class="tj-index-title">Tags</h3>
        <div class="tj-chip-list">
            <?php foreach ($tags as $t): ?>
                <a href="<?= e(url('technojournal/tag/' . $t['slug'])) ?>" class="tj-chip">#<?= e($t['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</section>
<?php endif; ?>
