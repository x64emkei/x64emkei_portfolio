<?php
$heading = trim((string)($section['title'] ?? ''));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$caption = trim((string)($config['image_caption'] ?? ''));
$ctaLabel = trim((string)($config['cta_label'] ?? ''));
$ctaUrl = trim((string)($config['cta_url'] ?? ''));
$resolveLink = static fn(string $u): string => preg_match('#^https?://#i', $u) ? $u : url(ltrim($u, '/'));
$isRight = ($variant === 'image-right');
?>
<section class="dyn-section dyn-image-text">
    <div class="dyn-split-grid <?= $isRight ? 'dyn-split-reverse' : '' ?>">
        <?php if ($imageSrc !== ''): ?>
            <figure class="dyn-split-media">
                <img src="<?= e($imageSrc) ?>" alt="<?= e($imageAlt ?: $heading) ?>" loading="lazy" decoding="async">
                <?php if ($caption !== ''): ?>
                    <figcaption><?= e($caption) ?></figcaption>
                <?php endif; ?>
            </figure>
        <?php endif; ?>
        <div class="dyn-split-body">
            <?php if ($heading !== ''): ?>
                <h2 class="console-section-title"><?= e($heading) ?></h2>
            <?php endif; ?>
            <?php if ($subtitle !== ''): ?>
                <p class="console-section-sub"><?= e($subtitle) ?></p>
            <?php endif; ?>
            <?php if ($bodyHtml !== ''): ?>
                <div class="prose-content dyn-split-prose"><?= $bodyHtml ?></div>
            <?php endif; ?>
            <?php if ($ctaLabel !== '' && $ctaUrl !== ''): ?>
                <div class="dyn-split-cta">
                    <a href="<?= e($resolveLink($ctaUrl)) ?>" class="btn btn-outline btn-sm"><?= e($ctaLabel) ?></a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
