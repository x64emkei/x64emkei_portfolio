<?php
$heading = trim((string)($section['title'] ?? 'Contact Information'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$showEmail = $config['show_email'] ?? true;
$showLocation = $config['show_location'] ?? true;
$showSocial = $config['show_social'] ?? true;
$ctaLabel = trim((string)($config['cta_label'] ?? ''));
$ctaUrl = trim((string)($config['cta_url'] ?? ''));
$resolveLink = static fn(string $u): string => preg_match('#^https?://#i', $u) ? $u : url(ltrim($u, '/'));
$email = (string)($profile['email'] ?? ($settings['contact_email'] ?? ''));
$location = (string)($profile['location'] ?? '');
$availability = (string)($profile['availability_status'] ?? '');
$links = $socialLinks ?? [];
?>
<section class="dyn-section dyn-contact-info dyn-contact-<?= e($variant) ?>">
    <div class="console-section-head">
        <div>
            <h2 class="console-section-title"><?= e($heading) ?></h2>
            <?php if ($subtitle !== ''): ?><p class="console-section-sub"><?= e($subtitle) ?></p><?php endif; ?>
        </div>
        <?php if ($ctaLabel !== '' && $ctaUrl !== ''): ?>
            <a href="<?= e($resolveLink($ctaUrl)) ?>" class="console-row-link"><?= e($ctaLabel) ?> &rarr;</a>
        <?php endif; ?>
    </div>

    <div class="console-list">
        <?php if ($showEmail && $email !== ''): ?>
            <div class="console-row console-row-2col">
                <span class="console-row-meta">Email</span>
                <a href="mailto:<?= e($email) ?>" class="console-row-link"><?= e($email) ?></a>
            </div>
        <?php endif; ?>
        <?php if ($showLocation && $location !== ''): ?>
            <div class="console-row console-row-2col">
                <span class="console-row-meta">Location</span>
                <span class="console-row-title"><?= e($location) ?></span>
            </div>
        <?php endif; ?>
        <?php if ($availability !== ''): ?>
            <div class="console-row console-row-2col">
                <span class="console-row-meta">Status</span>
                <span class="console-row-title dyn-status-text"><?= e($availability) ?></span>
            </div>
        <?php endif; ?>
        <?php if ($showSocial && !empty($links)): ?>
            <?php foreach ($links as $sl): ?>
                <div class="console-row console-row-2col">
                    <span class="console-row-meta"><?= e($sl['platform']) ?></span>
                    <a href="<?= e($sl['url']) ?>" target="_blank" rel="noopener noreferrer" class="console-row-link"><?= e($sl['label'] ?? $sl['url']) ?> &nearr;</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
