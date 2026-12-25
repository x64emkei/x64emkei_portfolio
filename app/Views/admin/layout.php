<?php
use App\Services\AuthService;
use App\Models\Message;

$currentUser = AuthService::user();
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/admin/dashboard', PHP_URL_PATH) ?: '/admin/dashboard';
$normalizedPath = rtrim($requestPath, '/') ?: '/';

$unreadMessagesCount = 0;
try {
    $unreadMessagesCount = Message::countUnread();
} catch (\Throwable) {
    $unreadMessagesCount = 0;
}

$isRoute = static function (string $target, bool $exact = false) use ($normalizedPath): bool {
    $targetPath = rtrim(parse_url(url($target), PHP_URL_PATH) ?: '/' . ltrim($target, '/'), '/') ?: '/';
    if ($exact) {
        return $normalizedPath === $targetPath;
    }
    return $normalizedPath === $targetPath || str_starts_with($normalizedPath, $targetPath . '/');
};

$operatorName = (string)($currentUser['username'] ?? 'Admin');
$operatorRole = (string)($currentUser['role'] ?? 'admin');
$operatorInitials = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $operatorName) ?: 'AD', 0, 2));
$resolvedTitle = (string)($pageTitle ?? 'Control Center');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <script>if(location.protocol==='http:'&&location.hostname!=='localhost'&&location.hostname!=='127.0.0.1'){location.replace('https://'+location.host+location.pathname+location.search+location.hash);}</script>
    <title><?= e($resolvedTitle) ?> // x64emkei.dev Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Outfit:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('style.css') ?>">
    <link rel="stylesheet" href="<?= asset('admin.css') ?>">
</head>
<body class="admin-body">
    <a class="skip-link" href="#adminMainContent">Skip to main content</a>

    <!-- Mobile Drawer Backdrop -->
    <div class="admin-backdrop" id="adminBackdrop" onclick="toggleAdminDrawer(false)"></div>

    <!-- 240px Console Sidebar Rail (Mirrors Public Site & Tailscale Reference) -->
    <aside class="admin-sidebar" id="adminSidebar" aria-label="Admin Navigation">
        <div class="admin-brand">
            <a href="<?= e(url('admin/dashboard')) ?>" class="admin-brand-link">
                <svg class="admin-brand-mark" viewBox="0 0 23 23" fill="none" aria-hidden="true">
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
                <h2 class="admin-brand-title">x64emkei.dev</h2>
            </a>
            <span class="admin-brand-pill" title="CMS Telemetry Active">
                <span>CMS</span>
                <span class="admin-eq" aria-hidden="true"><span></span><span></span><span></span></span>
            </span>
            <button type="button" class="admin-mobile-close" onclick="toggleAdminDrawer(false)" aria-label="Close navigation menu">&times;</button>
        </div>

        <nav class="admin-nav-scroll" aria-label="CMS Sections">
            <!-- OVERVIEW -->
            <div class="admin-nav-group">
                <div class="admin-nav-label">Overview</div>
                <ul class="admin-nav">
                    <li>
                        <a href="<?= e(url('admin/dashboard')) ?>" class="<?= ($isRoute('admin', true) || $isRoute('admin/dashboard')) ? 'active' : '' ?>">
                            <span class="admin-nav-item-main">
                                <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                                <span>Dashboard</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= e(url('admin/content')) ?>" class="<?= $isRoute('admin/content', true) ? 'active' : '' ?>">
                            <span class="admin-nav-item-main">
                                <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h12"/></svg>
                                <span>Content Hub</span>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- PUBLISHING & INBOX -->
            <div class="admin-nav-group">
                <div class="admin-nav-label">Publishing &amp; Inbox</div>
                <ul class="admin-nav">
                    <li>
                        <a href="<?= e(url('admin/articles')) ?>" class="<?= $isRoute('admin/articles') ? 'active' : '' ?>">
                            <span class="admin-nav-item-main">
                                <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M8 7h8M8 11h8M8 15h5"/></svg>
                                <span>Journal Articles</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= e(url('admin/media')) ?>" class="<?= $isRoute('admin/media') ? 'active' : '' ?>">
                            <span class="admin-nav-item-main">
                                <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                                <span>Media Library</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= e(url('admin/messages')) ?>" class="<?= $isRoute('admin/messages') ? 'active' : '' ?>">
                            <span class="admin-nav-item-main">
                                <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                <span>Inbox Messages</span>
                            </span>
                            <?php if ($unreadMessagesCount > 0): ?>
                                <span class="admin-badge" aria-label="<?= (int)$unreadMessagesCount ?> unread"><?= (int)$unreadMessagesCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- PORTFOLIO -->
            <div class="admin-nav-group">
                <div class="admin-nav-label">Portfolio</div>
                <ul class="admin-nav">
                    <li><a href="<?= e(url('admin/profile')) ?>" class="<?= $isRoute('admin/profile') ? 'active' : '' ?>"><span>Profile &amp; Bio</span></a></li>
                    <li><a href="<?= e(url('admin/projects')) ?>" class="<?= $isRoute('admin/projects') ? 'active' : '' ?>"><span>Projects Matrix</span></a></li>
                    <li><a href="<?= e(url('admin/hardware')) ?>" class="<?= $isRoute('admin/hardware') ? 'active' : '' ?>"><span>Hardware Lab</span></a></li>
                    <li><a href="<?= e(url('admin/services')) ?>" class="<?= $isRoute('admin/services') ? 'active' : '' ?>"><span>Services</span></a></li>
                    <li><a href="<?= e(url('admin/skills')) ?>" class="<?= $isRoute('admin/skills') ? 'active' : '' ?>"><span>Skills Matrix</span></a></li>
                    <li><a href="<?= e(url('admin/education')) ?>" class="<?= $isRoute('admin/education') ? 'active' : '' ?>"><span>Education</span></a></li>
                    <li><a href="<?= e(url('admin/experience')) ?>" class="<?= $isRoute('admin/experience') ? 'active' : '' ?>"><span>Experience</span></a></li>
                    <li><a href="<?= e(url('admin/certifications')) ?>" class="<?= $isRoute('admin/certifications') ? 'active' : '' ?>"><span>Certifications</span></a></li>
                    <li><a href="<?= e(url('admin/achievements')) ?>" class="<?= $isRoute('admin/achievements') ? 'active' : '' ?>"><span>Achievements</span></a></li>
                    <li><a href="<?= e(url('admin/social')) ?>" class="<?= $isRoute('admin/social') ? 'active' : '' ?>"><span>Social Links</span></a></li>
                </ul>
            </div>

            <!-- SETTINGS -->
            <div class="admin-nav-group">
                <div class="admin-nav-label">Settings</div>
                <ul class="admin-nav">
                    <li><a href="<?= e(url('admin/sections')) ?>" class="<?= $isRoute('admin/sections') ? 'active' : '' ?>"><span>Home Sections</span></a></li>
                    <li><a href="<?= e(url('admin/settings/navigation')) ?>" class="<?= $isRoute('admin/settings/navigation') ? 'active' : '' ?>"><span>Navigation Tree</span></a></li>
                    <li><a href="<?= e(url('admin/settings')) ?>" class="<?= $isRoute('admin/settings', true) ? 'active' : '' ?>"><span>Site Settings</span></a></li>
                    <li><a href="<?= e(url('admin/users')) ?>" class="<?= $isRoute('admin/users') ? 'active' : '' ?>"><span>Operators &amp; RBAC</span></a></li>
                    <li><a href="<?= e(url('admin/system')) ?>" class="<?= $isRoute('admin/system') ? 'active' : '' ?>"><span>System Health</span></a></li>
                </ul>
            </div>

            <!-- BOTTOM RAIL UTILITY LINK -->
            <div class="admin-sidebar-utils">
                <ul class="admin-nav">
                    <li>
                        <a href="<?= e(url('/')) ?>" target="_blank" rel="noopener noreferrer">
                            <span class="admin-nav-item-main">
                                <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                <span>Public Portfolio</span>
                            </span>
                            <span style="color: var(--admin-text-muted);">&nearr;</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Pinned Bottom Account Slot (Mirrors Tailscale User Menu) -->
        <div class="admin-sidebar-footer">
            <div class="admin-operator-row">
                <span class="admin-operator-avatar" aria-hidden="true"><?= e($operatorInitials) ?></span>
                <span class="admin-operator-meta">
                    <span class="admin-operator-name"><?= e($operatorName) ?></span>
                    <span class="admin-operator-role"><?= e($operatorRole) ?></span>
                </span>
            </div>
            <form action="<?= e(url('admin/logout')) ?>" method="POST" style="margin: 0;">
                <?= csrf_field() ?>
                <button type="submit" class="admin-logout-icon-btn" title="Sign Out" aria-label="Sign Out">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace Column -->
    <div class="admin-main">
        <!-- Mobile / Tablet 56px Header (< 1024px Only) -->
        <header class="admin-mobile-bar">
            <div class="admin-mobile-left">
                <button type="button" class="admin-mobile-toggle" id="adminMobileToggle" onclick="toggleAdminDrawer()" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="adminSidebar">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="4" y1="6" x2="20" y2="6"></line>
                        <line x1="4" y1="12" x2="20" y2="12"></line>
                        <line x1="4" y1="18" x2="20" y2="18"></line>
                    </svg>
                </button>
                <a href="<?= e(url('admin/dashboard')) ?>" class="admin-brand-link">
                    <svg class="admin-brand-mark" viewBox="0 0 23 23" fill="none" aria-hidden="true">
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
                    <span class="admin-brand-title">x64emkei.dev</span>
                </a>
                <span class="admin-brand-pill" title="CMS Telemetry Active">
                <span>CMS</span>
                <span class="admin-eq" aria-hidden="true"><span></span><span></span><span></span></span>
            </span>
            </div>

            <span class="admin-operator-avatar" title="<?= e($operatorName) ?> (<?= e($operatorRole) ?>)"><?= e($operatorInitials) ?></span>
        </header>

        <main class="admin-content" id="adminMainContent" tabindex="-1">
            <?php if (has_flash('success')): ?>
                <div class="admin-alert admin-alert-success" role="status">
                    <span>&#10004;</span>
                    <span><?= e(flash('success')) ?></span>
                </div>
            <?php endif; ?>

            <?php if (has_flash('error')): ?>
                <div class="admin-alert admin-alert-error" role="alert">
                    <span>&#9888;</span>
                    <span><?= e(flash('error')) ?></span>
                </div>
            <?php endif; ?>

            <?= $content ?? '' ?>
        </main>
    </div>

    <script>
        function toggleAdminDrawer(forceOpen) {
            var sidebar = document.getElementById('adminSidebar');
            var backdrop = document.getElementById('adminBackdrop');
            var toggleBtn = document.getElementById('adminMobileToggle');
            if (!sidebar || !backdrop) return;
            var isOpen = sidebar.classList.contains('open');
            var nextOpen = typeof forceOpen === 'boolean' ? forceOpen : !isOpen;
            sidebar.classList.toggle('open', nextOpen);
            backdrop.classList.toggle('active', nextOpen);
            document.body.style.overflow = nextOpen ? 'hidden' : '';
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                toggleAdminDrawer(false);
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.admin-nav a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 1024) {
                        toggleAdminDrawer(false);
                    }
                });
            });

            document.querySelectorAll('.admin-table').forEach(function (table) {
                if (table.parentElement && table.parentElement.classList.contains('table-scroll')) return;
                var wrapper = document.createElement('div');
                wrapper.className = 'table-scroll';
                table.parentNode.insertBefore(wrapper, table);
                wrapper.appendChild(table);
            });
        });
    </script>
</body>
</html>
