<div class="journal-filter-banner">
    <div>
        <span class="journal-kicker">Tag</span>
        <h1 class="journal-archive-heading">#<?= e($tag['name']) ?></h1>
    </div>
    <a href="<?= e(url('journal')) ?>">&larr; All Journal Entries</a>
</div>

<?php if (empty($articles)): ?>
    <div class="journal-empty">
        <h2>No Journal entries tagged #<?= e($tag['name']) ?></h2>
        <p>Explore other categories or return to the main Journal feed.</p>
    </div>
<?php else: ?>
    <div class="journal-article-list">
        <?php foreach ($articles as $art):
            $date = !empty($art['published_at']) ? date('F j, Y', strtotime((string)$art['published_at'])) : '';
        ?>
        <article class="journal-entry-card">
            <div class="journal-entry-content">
                <div class="journal-meta-line">
                    <?php if (!empty($art['category_name'])): ?>
                        <a href="<?= e(url('journal/category/' . $art['category_slug'])) ?>" class="journal-cat-link"><?= e($art['category_name']) ?></a>
                    <?php endif; ?>
                    <?php if ($date !== ''): ?><time><?= e($date) ?></time><?php endif; ?>
                    <span><?= (int)($art['reading_time_minutes'] ?? 1) ?> min read</span>
                </div>
                <h2 class="journal-entry-title"><a href="<?= e(url('journal/' . $art['slug'])) ?>"><?= e($art['title']) ?></a></h2>
                <?php if (!empty($art['excerpt'])): ?><p class="journal-entry-excerpt"><?= e($art['excerpt']) ?></p><?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
