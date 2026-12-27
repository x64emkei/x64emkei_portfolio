<?php
$heading = trim((string)($section['title'] ?? 'Gallery'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$items = $galleryItems ?? [];
?>
<section class="dyn-section dyn-gallery">
    <div class="console-section-head">
        <div>
            <h2 class="console-section-title"><?= e($heading) ?></h2>
            <?php if ($subtitle !== ''): ?><p class="console-section-sub"><?= e($subtitle) ?></p><?php endif; ?>
        </div>
    </div>

    <?php if (empty($items)): ?>
        <div class="console-card empty-state-inline">
            No images selected for this gallery yet. Choose images from the Media Library in the Page Builder.
        </div>
    <?php else: ?>
        <div class="dyn-gallery-grid <?= $variant === 'grid-2' ? 'dyn-gallery-2' : 'dyn-gallery-3' ?>">
            <?php foreach ($items as $m): ?>
                <figure class="dyn-gallery-item">
                    <img src="<?= e(asset((string)$m['file_path'])) ?>" alt="<?= e($m['alt_text'] ?: $m['original_name']) ?>" loading="lazy" decoding="async">
                    <?php if (!empty($m['caption'])): ?>
                        <figcaption><?= e($m['caption']) ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
