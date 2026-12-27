<?php
$pubDate = !empty($article['published_at']) ? date('F j, Y', strtotime((string)$article['published_at'])) : date('F j, Y', strtotime((string)($article['created_at'] ?? 'now')));
$featImg = trim((string)($article['featured_image'] ?? ''));
$isPreview = !empty($isPreview);
?>
<?php if ($isPreview): ?>
    <div class="preview-banner" role="status">
        <div>
            <strong>Preview Mode:</strong> Status is <span><?= e(strtoupper((string)$article['status'])) ?></span> (<?= e((string)($article['visibility'] ?? 'public')) ?>). Not visible publicly.
        </div>
        <div class="preview-banner-actions">
            <a href="<?= e(url('technojournal/manage/edit/' . (int)$article['id'])) ?>">Edit</a>
            <?php if (($article['status'] ?? '') !== 'published'): ?>
                <form action="<?= e(url('technojournal/manage/publish/' . (int)$article['id'])) ?>" method="POST" style="display:inline;margin:0;">
                    <?= csrf_field() ?>
                    <button type="submit" class="preview-publish-btn">Publish Now</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<article class="tj-reader">
    <header class="tj-reader-header">
        <div class="tj-meta-row">
            <?php if (!empty($article['category_name'])): ?>
                <a href="<?= e(url('technojournal/category/' . $article['category_slug'])) ?>" class="tj-cat-badge"><?= e($article['category_name']) ?></a>
            <?php endif; ?>
            <time class="tj-date-meta" datetime="<?= e(date('c', strtotime((string)($article['published_at'] ?? $article['created_at'] ?? 'now')))) ?>"><?= e($pubDate) ?></time>
            <span class="tj-date-meta"><?= (int)($article['reading_time_minutes'] ?? 1) ?> min read</span>
        </div>
        <h1 class="tj-reader-title"><?= e($article['title']) ?></h1>
        <?php if (!empty($article['excerpt'])): ?>
            <p class="tj-reader-lead"><?= e($article['excerpt']) ?></p>
        <?php endif; ?>
    </header>

    <?php if ($featImg !== ''): ?>
        <figure class="prose-figure tj-reader-cover">
            <img src="<?= e(preg_match('#^https?://#i', $featImg) ? $featImg : asset($featImg)) ?>" alt="<?= e($article['title']) ?>" loading="eager" decoding="async">
            <?php if (!empty($article['featured_image_caption'])): ?>
                <figcaption><?= e($article['featured_image_caption']) ?></figcaption>
            <?php endif; ?>
        </figure>
    <?php endif; ?>

    <div class="prose-content tj-reader-prose">
        <?= $articleContentHtml ?? '' ?>
    </div>

    <?php if (!empty($article['tags'])): ?>
        <div class="tj-reader-tags">
            <?php foreach ($article['tags'] as $t): ?>
                <a href="<?= e(url('technojournal/tag/' . $t['slug'])) ?>" class="tj-chip">#<?= e($t['name']) ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <nav class="tj-reader-nav" aria-label="Article navigation">
        <a href="<?= e(url('technojournal')) ?>">&larr; Back to TechnoJournal</a>
        <a href="<?= e(url('/')) ?>">Return to x64emkei</a>
    </nav>
</article>

<?php if (!empty($related)): ?>
<section class="tj-related">
    <h2 class="tj-index-title">Related Publications</h2>
    <div class="tj-card-grid">
        <?php foreach ($related as $rel): ?>
            <article class="tj-card">
                <div class="tj-card-body">
                    <span class="tj-cat-badge"><?= e($rel['category_name'] ?? 'Technology') ?></span>
                    <h3 class="tj-card-title"><a href="<?= e(url('technojournal/' . $rel['slug'])) ?>"><?= e($rel['title']) ?></a></h3>
                </div>
                <div class="tj-card-foot">
                    <a href="<?= e(url('technojournal/' . $rel['slug'])) ?>" class="tj-read-cta">Read &rarr;</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
