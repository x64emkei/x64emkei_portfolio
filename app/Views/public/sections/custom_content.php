<?php
$heading = trim((string)($section['title'] ?? ($section['block_title'] ?? '')));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$renderedBody = $bodyHtml !== '' ? $bodyHtml : ($blockHtml ?? '');
?>
<section class="dyn-section dyn-custom dyn-custom-<?= e($variant) ?>">
    <div class="<?= $variant === 'callout' ? 'console-card dyn-callout-card' : ($variant === 'bordered' ? 'console-card dyn-panel-pad' : '') ?>">
        <?php if ($heading !== ''): ?>
            <h2 class="console-section-title"><?= e($heading) ?></h2>
        <?php endif; ?>
        <?php if ($subtitle !== ''): ?>
            <p class="console-section-sub"><?= e($subtitle) ?></p>
        <?php endif; ?>
        <?php if ($imageSrc !== ''): ?>
            <figure class="prose-figure dyn-custom-fig">
                <img src="<?= e($imageSrc) ?>" alt="<?= e($imageAlt ?: $heading) ?>" loading="lazy" decoding="async">
            </figure>
        <?php endif; ?>
        <?php if ($renderedBody !== ''): ?>
            <div class="prose-content dyn-custom-prose"><?= $renderedBody ?></div>
        <?php endif; ?>
    </div>
</section>
