<?php
$pubDate = !empty($article['published_at']) ? date('F j, Y', strtotime((string)$article['published_at'])) : date('F j, Y', strtotime((string)($article['created_at'] ?? 'now')));
$featImg = trim((string)($article['featured_image'] ?? ''));
$isPreview = !empty($isPreview);
?>
<?php if ($isPreview): ?>
    <div class="preview-banner" role="status">
        <strong>Preview Mode:</strong> This entry is currently <span><?= e(strtoupper((string)$article['status'])) ?></span> (<?= e((string)($article['visibility'] ?? 'public')) ?>) and is not visible to public visitors.
        <a href="<?= e(url('admin/publishing/journal/edit/' . (int)$article['id'])) ?>">Edit Entry</a>
    </div>
<?php endif; ?>

<article class="journal-article-reader">
    <header class="journal-reader-header">
        <div class="journal-meta-line">
            <?php if (!empty($article['category_name'])): ?>
                <a href="<?= e(url('journal/category/' . $article['category_slug'])) ?>" class="journal-cat-link"><?= e($article['category_name']) ?></a>
            <?php endif; ?>
            <time datetime="<?= e(date('c', strtotime((string)($article['published_at'] ?? $article['created_at'] ?? 'now')))) ?>"><?= e($pubDate) ?></time>
            <span><?= (int)($article['reading_time_minutes'] ?? 1) ?> min read</span>
        </div>
        <h1 class="journal-reader-title"><?= e($article['title']) ?></h1>
        <?php if (!empty($article['excerpt'])): ?>
            <p class="journal-reader-lead"><?= e($article['excerpt']) ?></p>
        <?php endif; ?>
    </header>

    <?php if ($featImg !== ''): ?>
        <figure class="prose-figure journal-reader-cover">
            <img src="<?= e(preg_match('#^https?://#i', $featImg) ? $featImg : asset($featImg)) ?>" alt="<?= e($article['title']) ?>" loading="eager" decoding="async">
            <?php if (!empty($article['featured_image_caption'])): ?>
                <figcaption><?= e($article['featured_image_caption']) ?></figcaption>
            <?php endif; ?>
        </figure>
    <?php endif; ?>

    <div class="prose-content journal-reader-prose">
        <?= $articleContentHtml ?? '' ?>
    </div>

    <?php if (!empty($articleDownloads)): ?>
        <section class="journal-article-downloads" aria-label="Downloads and attachments">
            <div class="journal-dl-section-head">
                <h2 class="journal-section-label" style="margin:0;border:0;padding:0;">Downloads &amp; Attachments</h2>
                <a href="<?= e(url('journal/downloads')) ?>" class="journal-cat-link">All downloads &rarr;</a>
            </div>
            <div class="journal-downloads-list">
                <?php foreach ($articleDownloads as $dl):
                    $ext = \App\Models\Download::fileExtension($dl);
                    $sizeLabel = ($dl['source_type'] ?? 'upload') === 'external' ? 'External Link' : \App\Models\Download::formatBytes((int)($dl['file_size'] ?? 0));
                    $dlUrl = url('journal/downloads/' . (int)$dl['id'] . '/file');
                    $isExternal = ($dl['source_type'] ?? 'upload') === 'external';
                ?>
                <div class="journal-dl-card">
                    <div class="journal-dl-body">
                        <div class="journal-dl-meta">
                            <span class="journal-dl-type"><?= e($ext) ?></span>
                            <span><?= e($dl['category'] ?? 'Resource') ?></span>
                            <?php if (!empty($dl['version_label'])): ?><span><?= e($dl['version_label']) ?></span><?php endif; ?>
                            <span><?= e($sizeLabel) ?></span>
                        </div>
                        <div class="journal-dl-title"><?= e($dl['title']) ?></div>
                        <?php if (!empty($dl['description'])): ?>
                            <p class="journal-dl-desc"><?= e($dl['description']) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="journal-dl-action">
                        <a href="<?= e($dlUrl) ?>" class="journal-dl-btn" <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                            <?= $isExternal ? 'Open &nearr;' : 'Download &darr;' ?>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($article['tags'])): ?>
        <div class="journal-reader-tags">
            <?php foreach ($article['tags'] as $t): ?>
                <a href="<?= e(url('journal/tag/' . $t['slug'])) ?>" class="journal-tag">#<?= e($t['name']) ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <nav class="journal-reader-nav" aria-label="Article navigation">
        <a href="<?= e(url('journal')) ?>">&larr; Back to Journal</a>
        <a href="<?= e(url('/')) ?>">Return to x64emkei</a>
    </nav>
</article>

<?php if (!empty($related)): ?>
<section class="journal-related">
    <h2 class="journal-section-label">Related Entries</h2>
    <div class="console-cards-3">
        <?php foreach ($related as $rel): ?>
            <article class="console-card dyn-project-card">
                <div class="dyn-card-body">
                    <span class="journal-cat-link"><?= e($rel['category_name'] ?? 'Journal') ?></span>
                    <h3 class="journal-related-title"><a href="<?= e(url('journal/' . $rel['slug'])) ?>"><?= e($rel['title']) ?></a></h3>
                </div>
                <div class="dyn-card-foot">
                    <a href="<?= e(url('journal/' . $rel['slug'])) ?>" class="console-row-link">Read &rarr;</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
