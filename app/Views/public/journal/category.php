<div class="journal-filter-banner">
    <div>
        <span class="journal-kicker">Category</span>
        <h1 class="journal-archive-heading"><?= e($category['name']) ?></h1>
        <?php if (!empty($category['description'])): ?><p class="journal-filter-desc"><?= e($category['description']) ?></p><?php endif; ?>
    </div>
    <a href="<?= e(url('journal')) ?>">&larr; All Journal Entries</a>
</div>

<?php if (empty($articles)): ?>
    <div class="journal-empty">
        <h2>No entries in <?= e($category['name']) ?> yet</h2>
        <p>Check back later or explore another Journal category.</p>
    </div>
<?php else: ?>
    <div class="journal-article-list">
        <?php foreach ($articles as $art):
            $date = !empty($art['published_at']) ? date('F j, Y', strtotime((string)$art['published_at'])) : '';
            $img = trim((string)($art['featured_image'] ?? ''));
        ?>
        <article class="journal-entry-card">
            <div class="journal-entry-content">
                <div class="journal-meta-line">
                    <?php if ($date !== ''): ?><time><?= e($date) ?></time><?php endif; ?>
                    <span><?= (int)($art['reading_time_minutes'] ?? 1) ?> min read</span>
                </div>
                <h2 class="journal-entry-title"><a href="<?= e(url('journal/' . $art['slug'])) ?>"><?= e($art['title']) ?></a></h2>
                <?php if (!empty($art['excerpt'])): ?><p class="journal-entry-excerpt"><?= e($art['excerpt']) ?></p><?php endif; ?>
            </div>
            <?php if ($img !== ''): ?>
                <a href="<?= e(url('journal/' . $art['slug'])) ?>" class="journal-entry-thumb">
                    <img src="<?= e(preg_match('#^https?://#i', $img) ? $img : asset($img)) ?>" alt="<?= e($art['title']) ?>" loading="lazy" decoding="async">
                </a>
            <?php endif; ?>
        </article>
        <?php endforeach; ?>
    </div>
    <?php if (($totalPages ?? 1) > 1): ?>
        <nav class="ed-pagination" aria-label="Category Pagination">
            <?php if ($currentPage > 1): ?>
                <a href="<?= e(url('journal/category/' . $category['slug'] . '?page=' . ($currentPage - 1))) ?>">&larr; Newer</a>
            <?php endif; ?>
            <span>Page <?= (int)$currentPage ?> of <?= (int)$totalPages ?></span>
            <?php if ($currentPage < $totalPages): ?>
                <a href="<?= e(url('journal/category/' . $category['slug'] . '?page=' . ($currentPage + 1))) ?>">Older &rarr;</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
