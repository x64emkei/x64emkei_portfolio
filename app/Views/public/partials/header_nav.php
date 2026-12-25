<?php
use App\Services\NavigationService;
use App\Services\AuthService;

$navItems = NavigationService::getPublicNavigation();
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isAuthenticated = AuthService::check();
$activeNav = $activeNav ?? '';
$activeSub = $activeSub ?? '';
$profileName = (string)($profile['full_name'] ?? 'Michael Benedict Ordenes');
$profileEmail = (string)($profile['email'] ?? 'mordenes@acm.org');
?>

<!-- COMPACT TOP UTILITY BAR (Mobile & Tablet < 1024px — Matches 56px Sidebar Header) -->
<header class="top-utility-bar" id="topUtilityBar" role="banner">
    <div class="utility-bar-inner">
        <button type="button" class="utility-menu-toggle" id="mobileToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="sidebar">
            <span class="hamburger-bar bar-1"></span>
            <span class="hamburger-bar bar-2"></span>
            <span class="hamburger-bar bar-3"></span>
        </button>

        <a href="<?= url('/') ?>" class="utility-brand" aria-label="x64emkei.dev Home">
            <svg class="brand-mark" viewBox="0 0 23 23" fill="none" aria-hidden="true">
                <circle opacity="0.25" cx="3.4" cy="3.25" r="2.7" fill="currentColor"></circle>
                <circle cx="3.4" cy="11.3" r="2.7" fill="currentColor"></circle>
                <circle opacity="0.25" cx="3.4" cy="19.5" r="2.7" fill="currentColor"></circle>
                <circle cx="11.5" cy="11.3" r="2.7" fill="currentColor"></circle>
                <circle cx="11.5" cy="19.5" r="2.7" fill="currentColor"></circle>
                <circle opacity="0.25" cx="11.5" cy="3.25" r="2.7" fill="currentColor"></circle>
                <circle opacity="0.25" cx="19.5" cy="3.25" r="2.7" fill="currentColor"></circle>
                <circle cx="19.5" cy="11.3" r="2.7" fill="currentColor"></circle>
                <circle opacity="0.25" cx="19.5" cy="19.5" r="2.7" fill="currentColor"></circle>
            </svg>
            <span class="brand-txt">x64emkei<span class="brand-dot">.</span>dev</span>
        </a>

        <div class="utility-actions">
            <button type="button" class="utility-theme-btn" id="utilityThemeToggle" aria-label="Toggle theme">
                <svg class="theme-icon icon-sun" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="5"/>
                    <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                    <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                </svg>
                <svg class="theme-icon icon-moon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                </svg>
            </button>
            <a href="<?= url('journal/ai-manifesto') ?>" class="utility-manifesto-btn" title="AI Principles">
                <span class="manifesto-btn-text">AI Principles</span>
            </a>
        </div>
    </div>
</header>

<!-- Mobile Drawer Backdrop -->
<div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

<!-- TAILSCALE-INSPIRED 240px CONSOLE SIDEBAR RAIL & MOBILE DRAWER -->
<aside class="sidebar" id="sidebar" aria-label="Primary Navigation">
    <!-- Mobile Drawer Header (56px) -->
    <div class="drawer-mobile-bar">
        <div class="drawer-brand-row">
            <svg class="brand-mark" viewBox="0 0 23 23" fill="none" aria-hidden="true">
                <circle opacity="0.25" cx="3.4" cy="3.25" r="2.7" fill="currentColor"></circle>
                <circle cx="3.4" cy="11.3" r="2.7" fill="currentColor"></circle>
                <circle opacity="0.25" cx="3.4" cy="19.5" r="2.7" fill="currentColor"></circle>
                <circle cx="11.5" cy="11.3" r="2.7" fill="currentColor"></circle>
                <circle cx="11.5" cy="19.5" r="2.7" fill="currentColor"></circle>
                <circle opacity="0.25" cx="11.5" cy="3.25" r="2.7" fill="currentColor"></circle>
                <circle opacity="0.25" cx="19.5" cy="3.25" r="2.7" fill="currentColor"></circle>
                <circle cx="19.5" cy="11.3" r="2.7" fill="currentColor"></circle>
                <circle opacity="0.25" cx="19.5" cy="19.5" r="2.7" fill="currentColor"></circle>
            </svg>
            <span class="drawer-brand-name">x64emkei<span class="brand-dot">.</span>dev</span>
        </div>
        <button type="button" class="drawer-close-btn" id="sidebarCloseBtn" aria-label="Close navigation menu">
            &times;
        </button>
    </div>

    <!-- Desktop Brand Bar (56px) -->
    <div class="sidebar-brand">
        <a href="<?= url('/') ?>" class="sidebar-brand-main">
            <svg class="brand-mark" viewBox="0 0 23 23" fill="none" aria-hidden="true">
                <circle opacity="0.25" cx="3.4" cy="3.25" r="2.7" fill="currentColor"></circle>
                <circle cx="3.4" cy="11.3" r="2.7" fill="currentColor"></circle>
                <circle opacity="0.25" cx="3.4" cy="19.5" r="2.7" fill="currentColor"></circle>
                <circle cx="11.5" cy="11.3" r="2.7" fill="currentColor"></circle>
                <circle cx="11.5" cy="19.5" r="2.7" fill="currentColor"></circle>
                <circle opacity="0.25" cx="11.5" cy="3.25" r="2.7" fill="currentColor"></circle>
                <circle opacity="0.25" cx="19.5" cy="3.25" r="2.7" fill="currentColor"></circle>
                <circle cx="19.5" cy="11.3" r="2.7" fill="currentColor"></circle>
                <circle opacity="0.25" cx="19.5" cy="19.5" r="2.7" fill="currentColor"></circle>
            </svg>
            <h2 class="brand-title">x64emkei<span class="brand-dot">.</span>dev</h2>
        </a>
        <span class="brand-plan-pill" title="System Online">
            <span class="brand-plan-dot" aria-hidden="true"></span>
            <span>SYS.ON</span>
            <span class="brand-eq" aria-hidden="true"><span></span><span></span><span></span></span>
        </span>
    </div>

    <!-- Scrollable Navigation & Utility Tree -->
    <nav class="sidebar-nav" aria-label="Main Navigation">
        <ul class="nav-list" role="menubar">
            <?php foreach ($navItems as $key => $item):
                $isHome = ($key === 'home');
                $isActiveParent = ($activeNav === $key) ||
                                  ($isHome && ($currentUri === '/' || $currentUri === '')) ||
                                  (!$isHome && str_starts_with($currentUri, $item['route']));
                $hasChildren = !empty($item['children']);
                $itemRoute = url(ltrim($item['route'], '/'));
            ?>
            <li class="nav-item <?= $hasChildren ? 'has-subitems' : '' ?> <?= $isActiveParent ? 'is-active-parent' : '' ?>" role="none">
                <div class="nav-link-row">
                    <a href="<?= $itemRoute ?>"
                       class="nav-link <?= $isActiveParent ? 'active' : '' ?>"
                       data-section="<?= e($key) ?>"
                       role="menuitem">
                        <?php if ($key === 'home'): ?>
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                        <?php elseif ($key === 'about'): ?>
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="8" r="5"/>
                                <path d="M20 21a8 8 0 0 0-16 0"/>
                            </svg>
                        <?php elseif ($key === 'work'): ?>
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect width="20" height="14" x="2" y="7" rx="2" ry="2"/>
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                            </svg>
                        <?php elseif ($key === 'journal'): ?>
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/>
                                <path d="M6 6h10M6 10h10M6 14h6"/>
                            </svg>
                        <?php elseif ($key === 'contact'): ?>
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                        <?php endif; ?>

                        <span class="nav-label"><?= e($item['label']) ?></span>
                    </a>

                    <?php if ($hasChildren): ?>
                    <button type="button"
                            class="subnav-accordion-toggle <?= $isActiveParent ? 'expanded' : '' ?>"
                            aria-label="Expand <?= e($item['label']) ?> sections"
                            aria-expanded="<?= $isActiveParent ? 'true' : 'false' ?>">
                        <svg class="chevron-icon" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <?php endif; ?>
                </div>

                <?php if ($hasChildren): ?>
                <ul class="sidebar-sub-nav <?= $isActiveParent ? 'open' : '' ?>" role="menu">
                    <?php foreach ($item['children'] as $child):
                        $childRoute = url(ltrim($child['route'], '/'));
                        $isChildActive = ($activeSub === $child['id']) || ($currentUri === $child['route']);
                    ?>
                    <li role="none">
                        <a href="<?= $childRoute ?>"
                           class="sidebar-sub-link <?= $isChildActive ? 'child-active' : '' ?>"
                           data-target-section="<?= e($child['id']) ?>"
                           role="menuitem">
                            <span><?= e($child['label']) ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>

        <!-- Bottom Console Utility Links -->
        <div class="sidebar-utility-links">
            <a href="<?= url('journal/ai-manifesto') ?>" class="sidebar-util-item" id="sidebarManifestoBtn">
                <span class="sidebar-util-left">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg>
                    <span>AI Principles</span>
                </span>
                <span class="sidebar-util-meta">v1.0</span>
            </a>

            <button type="button" class="sidebar-util-item" id="themeToggle" aria-label="Toggle light or dark theme">
                <span class="sidebar-util-left">
                    <span class="theme-icon-container">
                        <svg class="theme-icon icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="5"/>
                            <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                            <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                        </svg>
                        <svg class="theme-icon icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                        </svg>
                    </span>
                    <span class="theme-label" id="themeLabel">Dark Mode</span>
                </span>
            </button>

            <div class="sidebar-util-item" id="hudClockContainer" role="button" tabindex="0" title="Local System Time (Click to toggle 12/24H mode)">
                <span class="sidebar-util-left">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>System Time</span>
                </span>
                <span class="sidebar-util-meta" id="liveSysClock">--:--:--</span>
            </div>
        </div>
    </nav>

    <!-- Pinned Identity Footer (Tailscale Account Slot Pattern) -->
    <div class="sidebar-footer">
        <a href="<?= url('contact') ?>" class="sidebar-identity-row" title="Contact <?= e($profileName) ?>">
            <span class="sidebar-avatar" aria-hidden="true">M</span>
            <span class="sidebar-identity-text">
                <span class="sidebar-identity-name"><?= e($profileName) ?></span>
                <span class="sidebar-identity-sub"><?= e($profileEmail) ?></span>
            </span>
        </a>
    </div>
</aside>
