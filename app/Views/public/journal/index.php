<?php
$hasSearch = trim((string)($search ?? '')) !== '';
$listArticles = $articles ?? [];
?>
<?php if (!$hasSearch && !empty($renderedSectionsHtml)): ?>
    <div class="journal-custom-sections dynamic-sections-stack">
        <?= $renderedSectionsHtml ?>
    </div>
<?php endif; ?>

<?php if ($hasSearch): ?>
    <div class="journal-filter-banner">
        <span>Search results for <strong>&ldquo;<?= e($search) ?>&rdquo;</strong> (<?= count($listArticles) ?>)</span>
        <a href="<?= e(url('journal')) ?>">Clear search</a>
    </div>
<?php elseif (!empty($featured) && ($currentPage ?? 1) === 1):
    $featImg = trim((string)($featured['featured_image'] ?? ''));
    $featDate = !empty($featured['published_at']) ? date('F j, Y', strtotime((string)$featured['published_at'])) : '';
?>
    <article class="journal-featured">
        <?php if ($featImg !== ''): ?>
            <a href="<?= e(url('journal/' . $featured['slug'])) ?>" class="journal-featured-media">
                <img src="<?= e(preg_match('#^https?://#i', $featImg) ? $featImg : asset($featImg)) ?>" alt="<?= e($featured['title']) ?>" loading="eager" decoding="async">
            </a>
        <?php endif; ?>
        <div class="journal-featured-body">
            <div class="journal-meta-line">
                <span class="journal-kicker">Featured</span>
                <?php if (!empty($featured['category_name'])): ?>
                    <a href="<?= e(url('journal/category/' . $featured['category_slug'])) ?>" class="journal-cat-link"><?= e($featured['category_name']) ?></a>
                <?php endif; ?>
                <?php if ($featDate !== ''): ?><time datetime="<?= e(date('c', strtotime((string)$featured['published_at']))) ?>"><?= e($featDate) ?></time><?php endif; ?>
                <span><?= (int)($featured['reading_time_minutes'] ?? 1) ?> min read</span>
            </div>
            <h2 class="journal-featured-title">
                <a href="<?= e(url('journal/' . $featured['slug'])) ?>"><?= e($featured['title']) ?></a>
            </h2>
            <?php if (!empty($featured['excerpt'])): ?>
                <p class="journal-featured-excerpt"><?= e($featured['excerpt']) ?></p>
            <?php endif; ?>
            <a href="<?= e(url('journal/' . $featured['slug'])) ?>" class="journal-read-link">Read entry &rarr;</a>
        </div>
    </article>
<?php endif; ?>

<div class="journal-grid-layout">
    <section class="journal-feed" aria-label="Latest Journal Entries">
        <div class="journal-section-label">
            <?= $hasSearch ? 'Matching Entries' : 'Latest Entries' ?>
        </div>

        <?php if (empty($listArticles)): ?>
            <div class="journal-empty">
                <h2><?= $hasSearch ? 'No matching entries found' : 'The Journal is ready for its first entry' ?></h2>
                <p><?= $hasSearch ? 'Try another search term or browse categories.' : 'Personal reflections, essays, and editorial entries published here will appear in this reading feed.' ?></p>
            </div>
        <?php else: ?>
            <div class="journal-article-list">
                <?php foreach ($listArticles as $art):
                    $img = trim((string)($art['featured_image'] ?? ''));
                    $date = !empty($art['published_at']) ? date('F j, Y', strtotime((string)$art['published_at'])) : '';
                ?>
                <article class="journal-entry-card">
                    <div class="journal-entry-content">
                        <div class="journal-meta-line">
                            <?php if (!empty($art['category_name'])): ?>
                                <a href="<?= e(url('journal/category/' . $art['category_slug'])) ?>" class="journal-cat-link"><?= e($art['category_name']) ?></a>
                            <?php endif; ?>
                            <?php if ($date !== ''): ?><time datetime="<?= e(date('c', strtotime((string)$art['published_at']))) ?>"><?= e($date) ?></time><?php endif; ?>
                            <span><?= (int)($art['reading_time_minutes'] ?? 1) ?> min read</span>
                        </div>
                        <h3 class="journal-entry-title">
                            <a href="<?= e(url('journal/' . $art['slug'])) ?>"><?= e($art['title']) ?></a>
                        </h3>
                        <?php if (!empty($art['excerpt'])): ?>
                            <p class="journal-entry-excerpt"><?= e($art['excerpt']) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($art['tags'])): ?>
                            <div class="journal-tag-list">
                                <?php foreach ($art['tags'] as $t): ?>
                                    <a href="<?= e(url('journal/tag/' . $t['slug'])) ?>" class="journal-tag">#<?= e($t['name']) ?></a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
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
                <nav class="ed-pagination" aria-label="Journal Pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= e(url('journal?page=' . ($currentPage - 1))) ?>">&larr; Newer</a>
                    <?php endif; ?>
                    <span>Page <?= (int)$currentPage ?> of <?= (int)$totalPages ?></span>
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= e(url('journal?page=' . ($currentPage + 1))) ?>">Older &rarr;</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <aside class="journal-sidebar" aria-label="Journal Index">
        <div class="journal-aside-block">
            <h3 class="journal-aside-title">Categories</h3>
            <ul class="journal-aside-list">
                <?php foreach (($categories ?? []) as $cat): ?>
                    <li>
                        <a href="<?= e(url('journal/category/' . $cat['slug'])) ?>">
                            <span><?= e($cat['name']) ?></span>
                            <span class="count"><?= (int)($cat['article_count'] ?? 0) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <?php if (!empty($tags)): ?>
        <div class="journal-aside-block">
            <h3 class="journal-aside-title">Tags</h3>
            <div class="journal-tag-cloud">
                <?php foreach ($tags as $t): ?>
                    <a href="<?= e(url('journal/tag/' . $t['slug'])) ?>" class="journal-tag">#<?= e($t['name']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($archiveMonths)): ?>
        <div class="journal-aside-block">
            <h3 class="journal-aside-title">Archive</h3>
            <ul class="journal-aside-list">
                <?php foreach ($archiveMonths as $m): ?>
                    <li>
                        <a href="<?= e(url('journal/archive?month=' . $m['ym'])) ?>">
                            <span><?= e($m['label']) ?></span>
                            <span class="count"><?= (int)$m['article_count'] ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="journal-aside-block journal-aside-cross">
            <h3 class="journal-aside-title">Resources &amp; Downloads</h3>
            <p>Browse guides, checklists, templates, documents, and attachments linked to Journal articles.</p>
            <a href="<?= e(url('journal/downloads')) ?>" class="journal-read-link">Open Downloads &rarr;</a>
        </div>
    </aside>
</div>
