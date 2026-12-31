<?php
/**
 * Dedicated Mobile Bottom Tab Bar (<= 768px)
 * Preserves the exact 5 locked primary navigation categories:
 * Home, About, Work, Journal, Contact.
 */
use App\Services\NavigationService;

$mobileNavItems = NavigationService::getPublicNavigation();
$mobileCurrentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$mobileActiveNav = $activeNav ?? (isset($journalNav) ? 'journal' : '');
?>
<nav class="mobile-bottom-nav" id="mobileBottomNav" aria-label="Mobile Primary Navigation">
    <?php foreach ($mobileNavItems as $key => $item):
        $isHome = ($key === 'home');
        $routePath = parse_url(url(ltrim($item['route'], '/')), PHP_URL_PATH) ?: '/';
        $isActive = ($mobileActiveNav === $key)
            || ($isHome && ($mobileCurrentUri === $routePath || $mobileCurrentUri === '/' || $mobileCurrentUri === ''))
            || (!$isHome && $mobileActiveNav === '' && str_starts_with($mobileCurrentUri, $routePath));
        $itemUrl = url(ltrim($item['route'], '/'));
    ?>
    <a href="<?= e($itemUrl) ?>"
       class="mobile-tab-item <?= $isActive ? 'active' : '' ?>"
       <?= $isActive ? 'aria-current="page"' : '' ?>>
        <span class="mobile-tab-indicator" aria-hidden="true"></span>
        <?php if ($key === 'home'): ?>
            <svg class="mobile-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        <?php elseif ($key === 'about'): ?>
            <svg class="mobile-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
        <?php elseif ($key === 'work'): ?>
            <svg class="mobile-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect width="20" height="14" x="2" y="7" rx="1"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        <?php elseif ($key === 'journal'): ?>
            <svg class="mobile-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h10M6 10h10M6 14h6"/></svg>
        <?php elseif ($key === 'contact'): ?>
            <svg class="mobile-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="1"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
        <?php endif; ?>
        <span class="mobile-tab-label"><?= e($item['label']) ?></span>
    </a>
    <?php endforeach; ?>
</nav>
