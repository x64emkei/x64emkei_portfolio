<?php
$heading = trim((string)($section['title'] ?? 'Recent Articles'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$items = $articles ?? [];
$source = (string)($articleSource ?? ($config['source'] ?? 'journal'));
$ctaLabel = trim((string)($config['cta_label'] ?? ''));
$ctaUrl = trim((string)($config['cta_url'] ?? ''));
if ($ctaLabel === '') {
    $ctaLabel = $source === 'technojournal' ? 'Open TechnoJournal' : 'Visit Journal';
}
if ($ctaUrl === '') {
    $ctaUrl = $source === 'technojournal' ? '/technojournal' : '/journal';
}
$resolveLink = static fn(string $u): string => preg_match('#^https?://#i', $u) ? $u : url(ltrim($u, '/'));
?>
<section class="dyn-section dyn-article-listing">
    <div class="console-section-head">
        <div>
            <h2 class="console-section-title"><?= e($heading) ?></h2>
            <?php if ($subtitle !== ''): ?><p class="console-section-sub"><?= e($subtitle) ?></p><?php endif; ?>
        </div>
        <a href="<?= e($resolveLink($ctaUrl)) ?>" class="console-row-link"><?= e($ctaLabel) ?> &rarr;</a>
    </div>

    <?php if (empty($items)): ?>
        <div class="console-card empty-state-inline">
            No articles published in <?= e($source === 'technojournal' ? 'TechnoJournal' : ($source === 'both' ? 'Journal or TechnoJournal' : 'Journal')) ?> yet.
        </div>
    <?php elseif ($variant === 'cards'): ?>
        <div class="console-cards-3">
            <?php foreach ($items as $art):
                $pub = (string)($art['publication'] ?? 'journal');
                $artUrl = url(($pub === 'technojournal' ? 'technojournal/' : 'journal/') . $art['slug']);
                $pubDate = !empty($art['published_at']) ? date('M j, Y', strtotime((string)$art['published_at'])) : '';
                $img = trim((string)($art['featured_image'] ?? ''));
            ?>
            <article class="console-card dyn-project-card">
                <?php if ($img !== ''): ?>
                    <a href="<?= e($artUrl) ?>" class="dyn-card-thumb">
                        <img src="<?= e(preg_match('#^https?://#i', $img) ? $img : asset($img)) ?>" alt="<?= e($art['title']) ?>" loading="lazy" decoding="async">
                    </a>
                <?php endif; ?>
                <div class="dyn-card-body">
                    <div class="dyn-card-meta-row">
                        <span class="console-count-pill"><?= e($art['category_name'] ?? ($pub === 'technojournal' ? 'TechnoJournal' : 'Journal')) ?></span>
                        <?php if ($pubDate !== ''): ?><span class="console-row-meta"><?= e($pubDate) ?></span><?php endif; ?>
                    </div>
                    <h3 class="console-row-title"><a href="<?= e($artUrl) ?>"><?= e($art['title']) ?></a></h3>
                    <?php if (!empty($art['excerpt'])): ?><p class="console-row-sub"><?= e($art['excerpt']) ?></p><?php endif; ?>
                </div>
                <div class="dyn-card-foot">
                    <span class="console-row-meta"><?= (int)($art['reading_time_minutes'] ?? 1) ?> min read</span>
                    <a href="<?= e($artUrl) ?>" class="console-row-link">Read &rarr;</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="console-list">
            <?php foreach ($items as $art):
                $pub = (string)($art['publication'] ?? 'journal');
                $artUrl = url(($pub === 'technojournal' ? 'technojournal/' : 'journal/') . $art['slug']);
                $pubDate = !empty($art['published_at']) ? date('M j, Y', strtotime((string)$art['published_at'])) : '';
            ?>
            <article class="console-row">
                <div>
                    <h3 class="console-row-title"><a href="<?= e($artUrl) ?>"><?= e($art['title']) ?></a></h3>
                    <?php if (!empty($art['excerpt'])): ?><p class="console-row-sub"><?= e($art['excerpt']) ?></p><?php endif; ?>
                </div>
                <div class="console-row-meta">
                    <?= e($art['category_name'] ?? ($pub === 'technojournal' ? 'TechnoJournal' : 'Journal')) ?>
                    <?php if ($pubDate !== ''): ?> &middot; <?= e($pubDate) ?><?php endif; ?>
                </div>
                <a href="<?= e($artUrl) ?>" class="console-row-link">Read &rarr;</a>
            </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
