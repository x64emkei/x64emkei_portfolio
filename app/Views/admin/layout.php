<?php
use App\Services\AuthService;
use App\Services\MetadataService;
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
$operatorInitials = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $operatorName) ?: 'MK', 0, 2));
$adminMeta = MetadataService::forAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminMeta['title']) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Outfit:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('style.css') ?>">
    <link rel="stylesheet" href="<?= asset('admin.css') ?>">
</head>
<body class="admin-body">
    <a class="skip-link" href="#adminMainContent">Skip to main content</a>
    <div class="admin-backdrop" id="adminBackdrop" onclick="toggleAdminDrawer(false)"></div>

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Administration Navigation">
        <div class="admin-brand">
            <a href="<?= e(url('admin/dashboard')) ?>" class="admin-brand-link">
                <span class="brand-mark-square" aria-hidden="true"></span>
                <h2 class="admin-brand-title">x64emkei</h2>
            </a>
            <span class="admin-brand-pill">CMS</span>
            <button type="button" class="admin-mobile-close" onclick="toggleAdminDrawer(false)" aria-label="Close menu">&times;</button>
        </div>

        <nav class="admin-nav-scroll" aria-label="CMS Modules">
            <!-- DASHBOARD -->
            <div class="admin-nav-group">
                <div class="admin-nav-label">Dashboard</div>
                <ul class="admin-nav">
                    <li>
                        <a href="<?= e(url('admin/dashboard')) ?>" class="<?= ($isRoute('admin', true) || $isRoute('admin/dashboard')) ? 'active' : '' ?>">
                            <span>Overview</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- PAGES -->
            <div class="admin-nav-group">
                <div class="admin-nav-label">Pages</div>
                <ul class="admin-nav">
                    <li><a href="<?= e(url('admin/pages')) ?>" class="<?= $isRoute('admin/pages', true) ? 'active' : '' ?>"><span>All Pages</span></a></li>
                    <li><a href="<?= e(url('admin/pages/home')) ?>" class="<?= $isRoute('admin/pages/home', true) ? 'active' : '' ?>"><span>Home</span></a></li>
                    <li><a href="<?= e(url('admin/pages/about')) ?>" class="<?= $isRoute('admin/pages/about', true) ? 'active' : '' ?>"><span>About</span></a></li>
                    <li><a href="<?= e(url('admin/pages/work')) ?>" class="<?= $isRoute('admin/pages/work', true) ? 'active' : '' ?>"><span>Work</span></a></li>
                    <li><a href="<?= e(url('admin/pages/journal')) ?>" class="<?= $isRoute('admin/pages/journal', true) ? 'active' : '' ?>"><span>Journal</span></a></li>
                    <li><a href="<?= e(url('admin/pages/contact')) ?>" class="<?= $isRoute('admin/pages/contact', true) ? 'active' : '' ?>"><span>Contact</span></a></li>
                </ul>
            </div>

            <!-- CONTENT MANAGEMENT -->
            <div class="admin-nav-group">
                <div class="admin-nav-label">Content Management</div>
                <ul class="admin-nav">
                    <li><a href="<?= e(url('admin/projects')) ?>" class="<?= $isRoute('admin/projects') ? 'active' : '' ?>"><span>Projects</span></a></li>
                    <li><a href="<?= e(url('admin/profile')) ?>" class="<?= $isRoute('admin/profile') ? 'active' : '' ?>"><span>Personal Info</span></a></li>
                    <li><a href="<?= e(url('admin/education')) ?>" class="<?= $isRoute('admin/education') ? 'active' : '' ?>"><span>Education</span></a></li>
                    <li><a href="<?= e(url('admin/skills')) ?>" class="<?= $isRoute('admin/skills') ? 'active' : '' ?>"><span>Skills</span></a></li>
                    <li><a href="<?= e(url('admin/experience')) ?>" class="<?= $isRoute('admin/experience') ? 'active' : '' ?>"><span>Experience</span></a></li>
                    <li><a href="<?= e(url('admin/certifications')) ?>" class="<?= $isRoute('admin/certifications') ? 'active' : '' ?>"><span>Certifications</span></a></li>
                    <li><a href="<?= e(url('admin/achievements')) ?>" class="<?= $isRoute('admin/achievements') ? 'active' : '' ?>"><span>Achievements</span></a></li>
                    <li><a href="<?= e(url('admin/blocks')) ?>" class="<?= $isRoute('admin/blocks') ? 'active' : '' ?>"><span>Reusable Content</span></a></li>
                    <li><a href="<?= e(url('admin/tech-stack')) ?>" class="<?= $isRoute('admin/tech-stack') ? 'active' : '' ?>"><span>Technology Stack</span></a></li>
                    <li>
                        <a href="<?= e(url('admin/messages')) ?>" class="<?= $isRoute('admin/messages') ? 'active' : '' ?>">
                            <span>Messages</span>
                            <?php if ($unreadMessagesCount > 0): ?>
                                <span class="admin-badge"><?= (int)$unreadMessagesCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- PUBLISHING -->
            <div class="admin-nav-group">
                <div class="admin-nav-label">Publishing</div>
                <ul class="admin-nav">
                    <li><a href="<?= e(url('admin/publishing/journal')) ?>" class="<?= $isRoute('admin/publishing/journal') ? 'active' : '' ?>"><span>Journal</span></a></li>
                    <li><a href="<?= e(url('admin/publishing/downloads')) ?>" class="<?= $isRoute('admin/publishing/downloads') ? 'active' : '' ?>"><span>Journal Downloads</span></a></li>
                    <li><a href="<?= e(url('admin/publishing/technojournal')) ?>" class="<?= $isRoute('admin/publishing/technojournal') ? 'active' : '' ?>"><span>TechnoJournal</span></a></li>
                    <li><a href="<?= e(url('admin/publishing/taxonomies')) ?>" class="<?= $isRoute('admin/publishing/taxonomies') ? 'active' : '' ?>"><span>Categories &amp; Tags</span></a></li>
                    <li><a href="<?= e(url('technojournal/manage')) ?>"><span>TechnoJournal Studio &nearr;</span></a></li>
                </ul>
            </div>

            <!-- APPEARANCE, MEDIA, NOTIFICATIONS -->
            <div class="admin-nav-group">
                <div class="admin-nav-label">Platform</div>
                <ul class="admin-nav">
                    <li><a href="<?= e(url('admin/appearance')) ?>" class="<?= $isRoute('admin/appearance') ? 'active' : '' ?>"><span>Appearance</span></a></li>
                    <li><a href="<?= e(url('admin/media')) ?>" class="<?= $isRoute('admin/media') ? 'active' : '' ?>"><span>Media Library</span></a></li>
                    <li><a href="<?= e(url('admin/notifications')) ?>" class="<?= $isRoute('admin/notifications') ? 'active' : '' ?>"><span>Notifications</span></a></li>
                </ul>
            </div>

            <!-- SETTINGS -->
            <div class="admin-nav-group">
                <div class="admin-nav-label">Settings</div>
                <ul class="admin-nav">
                    <li><a href="<?= e(url('admin/settings')) ?>" class="<?= $isRoute('admin/settings', true) ? 'active' : '' ?>"><span>Website &amp; SEO</span></a></li>
                    <li><a href="<?= e(url('admin/settings/navigation')) ?>" class="<?= $isRoute('admin/settings/navigation') ? 'active' : '' ?>"><span>Navigation</span></a></li>
                    <li><a href="<?= e(url('admin/social')) ?>" class="<?= $isRoute('admin/social') ? 'active' : '' ?>"><span>Social Links</span></a></li>
                    <li><a href="<?= e(url('admin/account')) ?>" class="<?= $isRoute('admin/account') ? 'active' : '' ?>"><span>Admin Account</span></a></li>
                    <li><a href="<?= e(url('admin/system')) ?>" class="<?= $isRoute('admin/system') ? 'active' : '' ?>"><span>System Health</span></a></li>
                </ul>
            </div>

            <div class="admin-sidebar-utils">
                <ul class="admin-nav">
                    <li><a href="<?= e(url('/')) ?>" target="_blank" rel="noopener noreferrer"><span>View Website &nearr;</span></a></li>
                </ul>
            </div>
        </nav>

        <div class="admin-sidebar-footer">
            <div class="admin-operator-row">
                <span class="admin-operator-avatar" aria-hidden="true"><?= e($operatorInitials) ?></span>
                <span class="admin-operator-meta">
                    <span class="admin-operator-name"><?= e($operatorName) ?></span>
                    <span class="admin-operator-role">Administrator</span>
                </span>
            </div>
            <form action="<?= e(url('admin/logout')) ?>" method="POST" style="margin:0;">
                <?= csrf_field() ?>
                <button type="submit" class="admin-logout-icon-btn" title="Sign out" aria-label="Sign out">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-mobile-bar">
            <div class="admin-mobile-left">
                <button type="button" class="admin-mobile-toggle" id="adminMobileToggle" onclick="toggleAdminDrawer()" aria-label="Toggle menu" aria-expanded="false" aria-controls="adminSidebar">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/>
                    </svg>
                </button>
                <a href="<?= e(url('admin/dashboard')) ?>" class="admin-brand-link">
                    <span class="brand-mark-square" aria-hidden="true"></span>
                    <span class="admin-brand-title">x64emkei</span>
                </a>
                <span class="admin-brand-pill">CMS</span>
            </div>
            <span class="admin-operator-avatar"><?= e($operatorInitials) ?></span>
        </header>

        <main class="admin-content" id="adminMainContent" tabindex="-1">
            <?php if (has_flash('success')): ?>
                <div class="admin-alert admin-alert-success" role="status"><?= e(flash('success')) ?></div>
            <?php endif; ?>
            <?php if (has_flash('error')): ?>
                <div class="admin-alert admin-alert-error" role="alert"><?= e(flash('error')) ?></div>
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
            var nextOpen = typeof forceOpen === 'boolean' ? forceOpen : !sidebar.classList.contains('open');
            sidebar.classList.toggle('open', nextOpen);
            backdrop.classList.toggle('active', nextOpen);
            document.body.style.overflow = nextOpen ? 'hidden' : '';
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') toggleAdminDrawer(false);
        });
    </script>
</body>
</html>
