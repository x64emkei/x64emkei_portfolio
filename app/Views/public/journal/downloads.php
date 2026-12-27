<?php
use App\Models\Download;

$items = $downloads ?? [];
$cats = $downloadCategories ?? [];
$activeCat = (string)($selectedCategory ?? '');
$q = (string)($dlSearch ?? '');
?>
<div class="journal-filter-banner">
    <div>
        <span class="journal-kicker">Resources</span>
        <h1 class="journal-archive-heading">Downloads</h1>
        <p class="journal-filter-desc">Documents, guides, templates, checklists, and files associated with Journal entries.</p>
    </div>
    <a href="<?= e(url('journal')) ?>">&larr; Back to Journal</a>
</div>

<div class="journal-dl-toolbar">
    <div class="journal-dl-filters" aria-label="Filter downloads by category">
        <a href="<?= e(url('journal/downloads')) ?>" class="journal-tag <?= $activeCat === '' ? 'active' : '' ?>">All</a>
        <?php foreach ($cats as $c): ?>
            <a href="<?= e(url('journal/downloads?category=' . rawurlencode((string)$c['category']))) ?>" class="journal-tag <?= $activeCat === $c['category'] ? 'active' : '' ?>">
                <?= e($c['category']) ?> (<?= (int)$c['cnt'] ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <form action="<?= e(url('journal/downloads')) ?>" method="GET" class="journal-search-form" role="search">
        <?php if ($activeCat !== ''): ?>
            <input type="hidden" name="category" value="<?= e($activeCat) ?>">
        <?php endif; ?>
        <label for="dlSearch" class="sr-only">Search downloads</label>
        <input type="search" id="dlSearch" name="q" value="<?= e($q) ?>" placeholder="Search files...">
        <button type="submit">Filter</button>
    </form>
</div>

<?php if (empty($items)): ?>
    <div class="journal-empty">
        <h2><?= ($q !== '' || $activeCat !== '') ? 'No matching downloads found' : 'No downloads published yet' ?></h2>
        <p><?= ($q !== '' || $activeCat !== '') ? 'Try clearing the filter or searching another keyword.' : 'Attachments, guides, and resources published for Journal readers will appear here.' ?></p>
    </div>
<?php else: ?>
    <div class="journal-downloads-list">
        <?php foreach ($items as $dl):
            $ext = Download::fileExtension($dl);
            $sizeLabel = ($dl['source_type'] ?? 'upload') === 'external' ? 'External Link' : Download::formatBytes((int)($dl['file_size'] ?? 0));
            $dlUrl = url('journal/downloads/' . (int)$dl['id'] . '/file');
            $isExternal = ($dl['source_type'] ?? 'upload') === 'external';
        ?>
        <article class="journal-dl-card <?= !empty($dl['is_featured']) ? 'is-featured' : '' ?>">
            <div class="journal-dl-body">
                <div class="journal-dl-meta">
                    <span class="journal-dl-type"><?= e($ext) ?></span>
                    <span class="journal-cat-link"><?= e($dl['category'] ?? 'Resource') ?></span>
                    <?php if (!empty($dl['version_label'])): ?>
                        <span><?= e($dl['version_label']) ?></span>
                    <?php endif; ?>
                    <span><?= e($sizeLabel) ?></span>
                    <span><?= (int)($dl['download_count'] ?? 0) ?> downloads</span>
                </div>
                <h2 class="journal-dl-title"><?= e($dl['title']) ?></h2>
                <?php if (!empty($dl['description'])): ?>
                    <p class="journal-dl-desc"><?= e($dl['description']) ?></p>
                <?php endif; ?>
                <?php if (!empty($dl['article_slug']) && !empty($dl['article_title'])): ?>
                    <div class="journal-dl-article-ref">
                        From article: <a href="<?= e(url('journal/' . $dl['article_slug'])) ?>"><?= e($dl['article_title']) ?> &rarr;</a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="journal-dl-action">
                <a href="<?= e($dlUrl) ?>" class="journal-dl-btn" <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                    <?= $isExternal ? 'Open Link &nearr;' : 'Download &darr;' ?>
                </a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
