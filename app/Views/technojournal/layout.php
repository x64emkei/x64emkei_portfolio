<?php
use App\Services\AuthService;
$isAdmin = !empty($isAdmin) && AuthService::check();
$tjNav = $tjNav ?? 'home';
$categoriesList = $categories ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require dirname(__DIR__) . '/public/partials/seo_head.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('style.css') ?>">
    <link rel="stylesheet" href="<?= asset('technojournal.css') ?>">
    <?php if ($isAdmin): ?>
        <link rel="stylesheet" href="<?= asset('admin.css') ?>">
    <?php endif; ?>
</head>
<body class="tj-body">
    <?php require dirname(__DIR__) . '/public/partials/loading_screen.php'; ?>
    <a class="skip-link" href="#mainContent">Skip to main content</a>

    <?php if ($isAdmin): ?>
        <?php require __DIR__ . '/partials/admin_bar.php'; ?>
    <?php endif; ?>

    <header class="tj-header" role="banner">
        <div class="tj-container">
            <div class="tj-utility-row">
                <a href="<?= e(url('/')) ?>" class="tj-ecosystem-back">
                    <span class="brand-mark-square" aria-hidden="true"></span>
                    <span>&larr; x64emkei</span>
                </a>
                <div class="tj-utility-actions">
                    <a href="<?= e(url('journal')) ?>" class="tj-util-link">Journal</a>
                    <button type="button" class="notif-trigger-btn" data-notif-toggle aria-label="View notifications" aria-expanded="false" aria-controls="notificationsPanel">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                        </svg>
                        <span class="notif-badge" data-notif-badge hidden>0</span>
                    </button>
                    <button type="button" class="utility-theme-btn" id="utilityThemeToggle" aria-label="Toggle color theme">
                        <svg class="theme-icon icon-sun" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/></svg>
                        <svg class="theme-icon icon-moon" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                    </button>
                </div>
            </div>

            <div class="tj-masthead-row">
                <div>
                    <a href="<?= e(url('technojournal')) ?>" class="tj-wordmark">
                        TECHNO<span class="tj-wordmark-accent">JOURNAL</span>
                    </a>
                    <p class="tj-subtitle"><?= e($tjPage['subtitle'] ?? 'Software engineering, systems architecture, AI, networking, and technical research.') ?></p>
                </div>
                <form action="<?= e(url('technojournal')) ?>" method="GET" class="tj-search-form" role="search">
                    <label for="tjSearch" class="sr-only">Search TechnoJournal</label>
                    <input type="search" id="tjSearch" name="q" value="<?= e($search ?? '') ?>" placeholder="Search articles, topics...">
                    <button type="submit">Search</button>
                </form>
            </div>

            <nav class="tj-topics-nav" aria-label="TechnoJournal Topics">
                <a href="<?= e(url('technojournal')) ?>" class="<?= $tjNav === 'home' ? 'active' : '' ?>">Latest</a>
                <a href="<?= e(url('technojournal/archive')) ?>" class="<?= $tjNav === 'archive' ? 'active' : '' ?>">Archive</a>
                <?php foreach ($categoriesList as $cat): ?>
                    <a href="<?= e(url('technojournal/category/' . $cat['slug'])) ?>" class="<?= $tjNav === 'cat-' . $cat['slug'] ? 'active' : '' ?>">
                        <?= e($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <?php require dirname(__DIR__) . '/public/partials/notifications_widget.php'; ?>

    <main class="tj-main" id="mainContent" tabindex="-1">
        <div class="tj-container">
            <?php if (has_flash('success')): ?>
                <div class="console-card flash-banner flash-success" role="status"><?= e(flash('success')) ?></div>
            <?php endif; ?>
            <?php if (has_flash('error')): ?>
                <div class="console-card flash-banner flash-error" role="alert"><?= e(flash('error')) ?></div>
            <?php endif; ?>

            <?= $content ?? '' ?>
        </div>
    </main>

    <footer class="tj-footer" role="contentinfo">
        <div class="tj-container tj-footer-inner">
            <div>
                <div class="tj-footer-brand">TECHNOJOURNAL <span class="tj-footer-by">by x64emkei</span></div>
                <p class="tj-footer-note">Independent technology publication operating within the x64emkei platform.</p>
            </div>
            <div class="tj-footer-links">
                <a href="<?= e(url('/')) ?>">Home</a>
                <a href="<?= e(url('about')) ?>">About</a>
                <a href="<?= e(url('work')) ?>">Work</a>
                <a href="<?= e(url('journal')) ?>">Journal</a>
                <a href="<?= e(url('contact')) ?>">Contact</a>
                <a href="<?= e(url('technojournal/archive')) ?>">Archive</a>
            </div>
        </div>
        <div class="tj-container tj-footer-tech-wrap">
            <?php require dirname(__DIR__) . '/public/partials/tech_stack_footer.php'; ?>
        </div>
    </footer>

    <script src="<?= asset('script.js') ?>"></script>
</body>
</html>
