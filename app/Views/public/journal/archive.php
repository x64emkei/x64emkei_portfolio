<div class="journal-filter-banner">
    <div>
        <span class="journal-kicker">Archive</span>
        <h1 class="journal-archive-heading"><?= !empty($selectedMonth) ? e(date('F Y', strtotime($selectedMonth . '-01'))) : 'All Published Journal Entries' ?></h1>
    </div>
    <a href="<?= e(url('journal')) ?>">&larr; Back to Journal</a>
</div>

<?php if (!empty($archiveMonths)): ?>
<div class="journal-archive-months">
    <a href="<?= e(url('journal/archive')) ?>" class="journal-tag <?= empty($selectedMonth) ? 'active' : '' ?>">All Months</a>
    <?php foreach ($archiveMonths as $m): ?>
        <a href="<?= e(url('journal/archive?month=' . $m['ym'])) ?>" class="journal-tag <?= ($selectedMonth ?? '') === $m['ym'] ? 'active' : '' ?>">
            <?= e($m['label']) ?> (<?= (int)$m['article_count'] ?>)
        </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if (empty($articles)): ?>
    <div class="journal-empty">
        <h2>No archived entries yet</h2>
        <p>Published Journal entries will be indexed chronologically here.</p>
    </div>
<?php else: ?>
    <div class="console-list">
        <?php foreach ($articles as $art):
            $date = !empty($art['published_at']) ? date('M j, Y', strtotime((string)$art['published_at'])) : '';
        ?>
        <article class="console-row">
            <div>
                <h2 class="console-row-title"><a href="<?= e(url('journal/' . $art['slug'])) ?>"><?= e($art['title']) ?></a></h2>
                <?php if (!empty($art['excerpt'])): ?><p class="console-row-sub"><?= e($art['excerpt']) ?></p><?php endif; ?>
            </div>
            <div class="console-row-meta"><?= e($art['category_name'] ?? 'Journal') ?></div>
            <div class="console-row-meta"><?= e($date) ?></div>
        </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
