<?php
$eyebrow = trim((string)($config['eyebrow'] ?? ''));
$statusText = trim((string)($config['status_text'] ?? ''));
$primaryLabel = trim((string)($config['primary_cta_label'] ?? ''));
$primaryUrl = trim((string)($config['primary_cta_url'] ?? ''));
$secondaryLabel = trim((string)($config['secondary_cta_label'] ?? ''));
$secondaryUrl = trim((string)($config['secondary_cta_url'] ?? ''));
$heading = trim((string)($section['title'] ?? 'x64emkei'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$resolveLink = static fn(string $u): string => preg_match('#^https?://#i', $u) ? $u : url(ltrim($u, '/'));
?>
<section class="dyn-section dyn-hero dyn-hero-<?= e($variant) ?>" aria-label="<?= e($heading) ?>">
    <div class="dyn-hero-grid <?= ($variant !== 'split' || $imageSrc === '') ? 'dyn-hero-single' : '' ?>">
        <div class="dyn-hero-copy">
            <?php if ($eyebrow !== '' || $statusText !== ''): ?>
                <div class="dyn-hero-meta">
                    <?php if ($eyebrow !== ''): ?><span><?= e($eyebrow) ?></span><?php endif; ?>
                    <?php if ($eyebrow !== '' && $statusText !== ''): ?><span class="dyn-sep">/</span><?php endif; ?>
                    <?php if ($statusText !== ''): ?><span class="dyn-status"><?= e($statusText) ?></span><?php endif; ?>
                </div>
            <?php endif; ?>

            <h1 class="dyn-hero-title"><?= e($heading) ?></h1>

            <?php if ($subtitle !== ''): ?>
                <p class="dyn-hero-subtitle"><?= e($subtitle) ?></p>
            <?php endif; ?>

            <?php if ($bodyHtml !== ''): ?>
                <div class="dyn-hero-lead prose-content"><?= $bodyHtml ?></div>
            <?php endif; ?>

            <?php if (($primaryLabel !== '' && $primaryUrl !== '') || ($secondaryLabel !== '' && $secondaryUrl !== '')): ?>
                <div class="dyn-hero-actions">
                    <?php if ($primaryLabel !== '' && $primaryUrl !== ''): ?>
                        <a href="<?= e($resolveLink($primaryUrl)) ?>" class="btn btn-primary"><?= e($primaryLabel) ?></a>
                    <?php endif; ?>
                    <?php if ($secondaryLabel !== '' && $secondaryUrl !== ''): ?>
                        <a href="<?= e($resolveLink($secondaryUrl)) ?>" class="btn btn-outline"><?= e($secondaryLabel) ?></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($variant === 'split' && $imageSrc !== ''): ?>
            <figure class="dyn-hero-media">
                <img src="<?= e($imageSrc) ?>" alt="<?= e($imageAlt ?: $heading) ?>" loading="eager" fetchpriority="high" decoding="async">
            </figure>
        <?php endif; ?>
    </div>
</section>
