<div class="tj-filter-bar">
    <div>
        <span class="tj-kicker">Archive</span>
        <h1 class="tj-page-heading"><?= !empty($selectedMonth) ? e(date('F Y', strtotime($selectedMonth . '-01'))) : 'All TechnoJournal Publications' ?></h1>
    </div>
    <a href="<?= e(url('technojournal')) ?>">&larr; Back to TechnoJournal</a>
</div>

<?php if (!empty($archiveMonths)): ?>
<div class="tj-chip-list" style="margin-bottom:24px;">
    <a href="<?= e(url('technojournal/archive')) ?>" class="tj-chip <?= empty($selectedMonth) ? 'active' : '' ?>">All Months</a>
    <?php foreach ($archiveMonths as $m): ?>
        <a href="<?= e(url('technojournal/archive?month=' . $m['ym'])) ?>" class="tj-chip <?= ($selectedMonth ?? '') === $m['ym'] ? 'active' : '' ?>">
            <?= e($m['label']) ?> (<?= (int)$m['article_count'] ?>)
        </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if (empty($articles)): ?>
    <div class="tj-empty-state">
        <h3>No archived publications yet</h3>
        <p>Published TechnoJournal articles will appear chronologically here.</p>
    </div>
<?php else: ?>
    <div class="console-list">
        <?php foreach ($articles as $art):
            $date = !empty($art['published_at']) ? date('M j, Y', strtotime((string)$art['published_at'])) : '';
        ?>
        <article class="console-row">
            <div>
                <h2 class="console-row-title"><a href="<?= e(url('technojournal/' . $art['slug'])) ?>"><?= e($art['title']) ?></a></h2>
                <?php if (!empty($art['excerpt'])): ?><p class="console-row-sub"><?= e($art['excerpt']) ?></p><?php endif; ?>
            </div>
            <div class="console-row-meta"><?= e($art['category_name'] ?? 'Technology') ?> &middot; <?= (int)($art['reading_time_minutes'] ?? 1) ?> min</div>
            <div class="console-row-meta"><?= e($date) ?></div>
        </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
