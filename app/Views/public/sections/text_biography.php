<?php
$heading = trim((string)($section['title'] ?? 'Biography'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$useProfileBio = !empty($config['use_profile_bio']);
$showAvatar = !empty($config['show_avatar']);
$bioImg = $imageSrc;
if ($bioImg === '' && $showAvatar && !empty($profile['avatar_url'])) {
    $bioImg = asset((string)$profile['avatar_url']);
}
$contentHtml = $bodyHtml;
if ($contentHtml === '' && $useProfileBio) {
    $bioText = trim((string)($profile['bio_full'] ?? '')) ?: trim((string)($profile['bio_short'] ?? ''));
    $contentHtml = \App\Services\MarkdownRenderer::render($bioText);
}
?>
<section class="dyn-section dyn-bio dyn-bio-<?= e($variant) ?>">
    <div class="console-section-head">
        <div>
            <h2 class="console-section-title"><?= e($heading) ?></h2>
            <?php if ($subtitle !== ''): ?><p class="console-section-sub"><?= e($subtitle) ?></p><?php endif; ?>
        </div>
    </div>

    <div class="<?= ($variant === 'split' && $bioImg !== '') ? 'console-bio-split dyn-bio-no-border' : '' ?> <?= $variant === 'panel' ? 'console-card dyn-panel-pad' : '' ?>">
        <div class="console-prose prose-content">
            <?= $contentHtml !== '' ? $contentHtml : '<p class="muted-note">No biography content has been added yet.</p>' ?>
        </div>
        <?php if ($variant === 'split' && $bioImg !== ''): ?>
            <figure class="console-portrait-frame">
                <img src="<?= e($bioImg) ?>" alt="<?= e($profile['full_name'] ?? $heading) ?>" loading="lazy" decoding="async">
                <?php if (!empty($profile['location'])): ?>
                    <figcaption class="console-portrait-caption">
                        <span>x64emkei</span>
                        <span><?= e($profile['location']) ?></span>
                    </figcaption>
                <?php endif; ?>
            </figure>
        <?php endif; ?>
    </div>
</section>
