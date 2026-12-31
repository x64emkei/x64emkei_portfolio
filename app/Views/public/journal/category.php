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
    <div class="journal-feed-toolbar">
        <div class="journal-feed-heading">
            <span class="journal-section-title"><?= e($category['name']) ?></span>
            <span class="journal-count-pill"><?= count($articles) ?></span>
        </div>
        <div class="journal-view-switcher" role="group" aria-label="Article display layout">
            <button type="button" class="journal-view-btn active" data-journal-view="list" aria-pressed="true" title="Editorial list view">
                <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><line x1="2" y1="4" x2="14" y2="4"/><line x1="2" y1="8" x2="14" y2="8"/><line x1="2" y1="12" x2="10" y2="12"/></svg>
                <span>List</span>
            </button>
            <button type="button" class="journal-view-btn" data-journal-view="grid" aria-pressed="false" title="Card grid view">
                <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="2" y="2" width="5" height="5"/><rect x="9" y="2" width="5" height="5"/><rect x="2" y="9" width="5" height="5"/><rect x="9" y="9" width="5" height="5"/></svg>
                <span>Grid</span>
            </button>
            <button type="button" class="journal-view-btn" data-journal-view="compact" aria-pressed="false" title="Compact index view">
                <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><line x1="2" y1="3.5" x2="14" y2="3.5"/><line x1="2" y1="6.5" x2="14" y2="6.5"/><line x1="2" y1="9.5" x2="14" y2="9.5"/><line x1="2" y1="12.5" x2="14" y2="12.5"/></svg>
                <span>Compact</span>
            </button>
        </div>
    </div>

    <div class="journal-article-list" data-journal-feed data-view="list">
        <?php foreach ($articles as $art):
            $date = !empty($art['published_at']) ? date('F j, Y', strtotime((string)$art['published_at'])) : '';
            $img = trim((string)($art['featured_image'] ?? ''));
        ?>
        <article class="journal-entry-card">
            <div class="journal-entry-content">
                <div class="journal-meta-line">
                    <?php if ($date !== ''): ?><time datetime="<?= e(date('c', strtotime((string)$art['published_at']))) ?>"><?= e($date) ?></time><?php endif; ?>
                    <span><?= (int)($art['reading_time_minutes'] ?? 1) ?> min read</span>
                </div>
                <h2 class="journal-entry-title"><a href="<?= e(url('journal/' . $art['slug'])) ?>"><?= e($art['title']) ?></a></h2>
                <?php if (!empty($art['excerpt'])): ?><p class="journal-entry-excerpt"><?= e($art['excerpt']) ?></p><?php endif; ?>
                <div class="journal-entry-footer">
                    <a href="<?= e(url('journal/' . $art['slug'])) ?>" class="journal-read-link">Read entry &rarr;</a>
                </div>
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
