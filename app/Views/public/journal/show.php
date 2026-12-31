<?php
$pubDate = !empty($article['published_at']) ? date('F j, Y', strtotime((string)$article['published_at'])) : date('F j, Y', strtotime((string)($article['created_at'] ?? 'now')));
$featImg = trim((string)($article['featured_image'] ?? ''));
$isPreview = !empty($isPreview);
$activeTopics = array_values(array_filter($categories ?? [], static fn(array $c): bool => (int)($c['article_count'] ?? 0) > 0));
if (empty($activeTopics)) {
    $activeTopics = array_slice($categories ?? [], 0, 6);
}
?>
<?php if ($isPreview): ?>
    <div class="preview-banner" role="status">
        <strong>Preview Mode:</strong> This entry is currently <span><?= e(strtoupper((string)$article['status'])) ?></span> (<?= e((string)($article['visibility'] ?? 'public')) ?>) and is not visible to public visitors.
        <a href="<?= e(url('admin/publishing/journal/edit/' . (int)$article['id'])) ?>">Edit Entry</a>
    </div>
<?php endif; ?>

<div class="journal-article-layout">
    <!-- Primary Reading Column -->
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

            <div class="journal-edition-bar" role="region" aria-label="Save or print article">
                <span class="journal-edition-label">Newsletter Edition</span>
                <div class="journal-edition-actions">
                    <a href="<?= e(url('api/journal/' . $article['slug'] . '/newsletter?print=1')) ?>"
                       class="journal-edition-btn journal-edition-btn-primary"
                       target="_blank"
                       rel="noopener">
                        Print / Save PDF
                    </a>
                    <a href="<?= e(url('api/journal/' . $article['slug'] . '/newsletter?download=1')) ?>"
                       class="journal-edition-btn">
                        Save Offline &darr;
                    </a>
                </div>
            </div>
        </header>

        <?php if ($featImg !== ''): ?>
            <figure class="prose-figure journal-reader-cover">
                <img src="<?= e(preg_match('#^https?://#i', $featImg) ? $featImg : asset($featImg)) ?>" alt="<?= e($article['title']) ?>" loading="eager" decoding="async">
                <?php if (!empty($article['featured_image_caption'])): ?>
                    <figcaption><?= e($article['featured_image_caption']) ?></figcaption>
                <?php endif; ?>
            </figure>
        <?php endif; ?>

        <div class="prose-content journal-reader-prose" data-article-prose>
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
            <a href="<?= e(url('journal/archive')) ?>">Browse Archive &rarr;</a>
        </nav>
    </article>

    <!-- Companion Column: Sections, Continue Reading & Other Sections -->
    <aside class="journal-article-rail" aria-label="Continue reading and Journal sections">
        <!-- Auto-populated Section Outline (hidden automatically if article has no subheadings) -->
        <div class="journal-aside-block journal-toc-block" data-article-toc-wrap hidden>
            <h2 class="journal-aside-title">In This Article</h2>
            <nav aria-label="Article sections">
                <ol class="journal-toc-list" data-article-toc></ol>
            </nav>
        </div>

        <!-- Continue Reading -->
        <div class="journal-aside-block">
            <h2 class="journal-aside-title">Continue Reading</h2>
            <?php if (!empty($related)): ?>
                <div class="journal-continue-list">
                    <?php foreach ($related as $rel):
                        $relDate = !empty($rel['published_at']) ? date('M j, Y', strtotime((string)$rel['published_at'])) : '';
                    ?>
                    <a href="<?= e(url('journal/' . $rel['slug'])) ?>" class="journal-continue-item">
                        <span class="journal-continue-meta">
                            <?= e($rel['category_name'] ?? 'Journal') ?>
                            <?php if ($relDate !== ''): ?> &bull; <?= e($relDate) ?><?php endif; ?>
                        </span>
                        <span class="journal-continue-title"><?= e($rel['title']) ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="journal-aside-desc" style="margin-bottom:10px;">More entries will appear here as new Journal articles are published.</p>
                <a href="<?= e(url('journal')) ?>" class="journal-read-link">Explore Journal &rarr;</a>
            <?php endif; ?>
        </div>

        <!-- Other Sections / Topics -->
        <?php if (!empty($activeTopics)): ?>
        <div class="journal-aside-block">
            <h2 class="journal-aside-title">Other Sections</h2>
            <ul class="journal-aside-list">
                <?php foreach ($activeTopics as $cat): ?>
                    <li>
                        <a href="<?= e(url('journal/category/' . $cat['slug'])) ?>">
                            <span><?= e($cat['name']) ?></span>
                            <span class="count"><?= (int)($cat['article_count'] ?? 0) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <!-- Archive & Resources -->
        <div class="journal-aside-block journal-aside-cross">
            <h2 class="journal-aside-title">Archive &amp; Downloads</h2>
            <p>Browse past publications by month or access downloadable files linked to Journal entries.</p>
            <div class="journal-rail-links">
                <a href="<?= e(url('journal/archive')) ?>" class="journal-read-link">Archive &rarr;</a>
                <a href="<?= e(url('journal/downloads')) ?>" class="journal-read-link">Downloads &rarr;</a>
            </div>
        </div>
    </aside>
</div>
