<?php
use App\Services\NavigationService;
use App\Services\AuthService;

$navItems = NavigationService::getPublicNavigation();
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$activeNav = $activeNav ?? '';
$isAuthenticated = AuthService::check();
$brandName = (string)($settings['site_brand'] ?? 'x64emkei');
$profileName = (string)($profile['full_name'] ?? 'Michael Benedict Ordenes');
$profileEmail = (string)($profile['email'] ?? '');
?>

<!-- Mobile / Tablet Top Utility Bar (< 1024px) -->
<header class="top-utility-bar" id="topUtilityBar" role="banner">
    <div class="utility-bar-inner">
        <button type="button" class="utility-menu-toggle" id="mobileToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="sidebar">
            <span class="hamburger-bar bar-1"></span>
            <span class="hamburger-bar bar-2"></span>
            <span class="hamburger-bar bar-3"></span>
        </button>

        <a href="<?= e(url('/')) ?>" class="utility-brand" aria-label="<?= e($brandName) ?> Home">
            <span class="brand-mark-square" aria-hidden="true"></span>
            <span class="brand-txt"><?= e($brandName) ?></span>
        </a>

        <div class="utility-actions">
            <button type="button" class="notif-trigger-btn" data-notif-toggle aria-label="View notifications" aria-expanded="false" aria-controls="notificationsPanel">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                    <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                </svg>
                <span class="notif-badge" data-notif-badge hidden>0</span>
            </button>
            <button type="button" class="utility-theme-btn" id="utilityThemeToggle" aria-label="Toggle color theme">
                <svg class="theme-icon icon-sun" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="5"/>
                    <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                    <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
                </svg>
                <svg class="theme-icon icon-moon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                </svg>
            </button>
        </div>
    </div>
</header>

<div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

<!-- Primary 240px Navigation Rail (Exact 5 Locked Categories) -->
<aside class="sidebar" id="sidebar" aria-label="Primary Navigation">
    <div class="drawer-mobile-bar">
        <div class="drawer-brand-row">
            <span class="brand-mark-square" aria-hidden="true"></span>
            <span class="drawer-brand-name"><?= e($brandName) ?></span>
        </div>
        <button type="button" class="drawer-close-btn" id="sidebarCloseBtn" aria-label="Close navigation menu">&times;</button>
    </div>

    <div class="sidebar-brand">
        <a href="<?= e(url('/')) ?>" class="sidebar-brand-main">
            <span class="brand-mark-square" aria-hidden="true"></span>
            <h2 class="brand-title"><?= e($brandName) ?></h2>
        </a>
        <button type="button" class="notif-trigger-btn notif-trigger-desktop" data-notif-toggle aria-label="View notifications" aria-expanded="false" aria-controls="notificationsPanel" title="Updates & Publications">
            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
            </svg>
            <span class="notif-badge" data-notif-badge hidden>0</span>
        </button>
    </div>

    <nav class="sidebar-nav" aria-label="Main Navigation">
        <ul class="nav-list">
            <?php foreach ($navItems as $key => $item):
                $isHome = ($key === 'home');
                $routePath = parse_url(url(ltrim($item['route'], '/')), PHP_URL_PATH) ?: '/';
                $isActiveParent = ($activeNav === $key)
                    || ($isHome && ($currentUri === $routePath || $currentUri === '/' || $currentUri === ''))
                    || (!$isHome && $activeNav === '' && str_starts_with($currentUri, $routePath));
                $itemUrl = url(ltrim($item['route'], '/'));
            ?>
            <li class="nav-item <?= $isActiveParent ? 'is-active-parent' : '' ?>">
                <div class="nav-link-row">
                    <a href="<?= e($itemUrl) ?>"
                       class="nav-link <?= $isActiveParent ? 'active' : '' ?>"
                       <?= $isActiveParent ? 'aria-current="page"' : '' ?>>
                        <?php if ($key === 'home'): ?>
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        <?php elseif ($key === 'about'): ?>
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
                        <?php elseif ($key === 'work'): ?>
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="7" rx="1"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        <?php elseif ($key === 'journal'): ?>
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h10M6 10h10M6 14h6"/></svg>
                        <?php elseif ($key === 'contact'): ?>
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="1"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <?php endif; ?>
                        <span class="nav-label"><?= e($item['label']) ?></span>
                    </a>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>

        <!-- Secondary Publication Link (Part of x64emkei ecosystem) -->
        <div class="sidebar-utility-links">
            <a href="<?= e(url('technojournal')) ?>" class="sidebar-util-item sidebar-tj-link">
                <span class="sidebar-util-left">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                    <span>TechnoJournal</span>
                </span>
                <span class="sidebar-util-meta">&rarr;</span>
            </a>

            <button type="button" class="sidebar-util-item" id="themeToggle" aria-label="Toggle light or dark theme">
                <span class="sidebar-util-left">
                    <span class="theme-icon-container">
                        <svg class="theme-icon icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="5"/>
                            <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                            <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
                        </svg>
                        <svg class="theme-icon icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                        </svg>
                    </span>
                    <span class="theme-label" id="themeLabel">Dark Mode</span>
                </span>
            </button>

            <?php if ($isAuthenticated): ?>
                <a href="<?= e(url('admin/dashboard')) ?>" class="sidebar-util-item">
                    <span class="sidebar-util-left">
                        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        <span>Dashboard</span>
                    </span>
                    <span class="sidebar-util-meta">CMS</span>
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="sidebar-footer">
        <a href="<?= e(url('contact')) ?>" class="sidebar-identity-row">
            <span class="sidebar-avatar" aria-hidden="true">M</span>
            <span class="sidebar-identity-text">
                <span class="sidebar-identity-name"><?= e($profileName) ?></span>
                <?php if ($profileEmail !== ''): ?>
                    <span class="sidebar-identity-sub"><?= e($profileEmail) ?></span>
                <?php endif; ?>
            </span>
        </a>
    </div>
</aside>

<?php require __DIR__ . '/notifications_widget.php'; ?>
