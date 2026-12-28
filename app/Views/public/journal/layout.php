<?php
use App\Services\AuthService;
$journalNav = $journalNav ?? 'latest';
$isAuthenticated = AuthService::check();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require dirname(__DIR__) . '/partials/seo_head.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('style.css') ?>">
    <link rel="stylesheet" href="<?= asset('editorial.css') ?>">
</head>
<body class="editorial-body journal-body">
    <?php require dirname(__DIR__) . '/partials/loading_screen.php'; ?>
    <a class="skip-link" href="#mainContent">Skip to main content</a>

    <!-- Top x64emkei Ecosystem Bar (Preserves exact 5 primary navigation categories) -->
    <header class="ed-top-bar" role="banner">
        <div class="ed-top-inner">
            <a href="<?= e(url('/')) ?>" class="ed-brand">
                <span class="brand-mark-square" aria-hidden="true"></span>
                <span>x64emkei</span>
            </a>

            <nav class="ed-primary-nav" aria-label="Primary Navigation">
                <a href="<?= e(url('/')) ?>">Home</a>
                <a href="<?= e(url('about')) ?>">About</a>
                <a href="<?= e(url('work')) ?>">Work</a>
                <a href="<?= e(url('journal')) ?>" class="active" aria-current="page">Journal</a>
                <a href="<?= e(url('contact')) ?>">Contact</a>
            </nav>

            <div class="ed-top-actions">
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
                <a href="<?= e(url('technojournal')) ?>" class="ed-cross-link">TechnoJournal &rarr;</a>
            </div>
        </div>
    </header>

    <?php require dirname(__DIR__) . '/partials/notifications_widget.php'; ?>

    <!-- Journal Masthead & Secondary Publication Nav -->
    <div class="journal-masthead">
        <div class="journal-container">
            <div class="journal-masthead-top">
                <a href="<?= e(url('/')) ?>" class="ed-return-link">&larr; Back to x64emkei</a>
                <?php if ($isAuthenticated): ?>
                    <a href="<?= e(url('admin/publishing/journal')) ?>" class="ed-admin-pill">Manage Journal</a>
                <?php endif; ?>
            </div>
            <div class="journal-masthead-brand">
                <a href="<?= e(url('journal')) ?>" class="journal-wordmark"><?= e($journalPage['title'] ?? 'Journal') ?></a>
                <p class="journal-tagline"><?= e($journalPage['subtitle'] ?? 'Personal reflections, essays, experiences, and editorial writing.') ?></p>
            </div>
            <nav class="journal-subnav" aria-label="Journal Sections">
                <div class="journal-subnav-links">
                    <a href="<?= e(url('journal')) ?>" class="<?= $journalNav === 'latest' ? 'active' : '' ?>">Latest</a>
                    <a href="<?= e(url('journal/archive')) ?>" class="<?= $journalNav === 'archive' ? 'active' : '' ?>">Archive</a>
                    <a href="<?= e(url('journal/downloads')) ?>" class="<?= $journalNav === 'downloads' ? 'active' : '' ?>">Downloads</a>
                    <?php foreach (array_slice($categories ?? [], 0, 5) as $cat): ?>
                        <a href="<?= e(url('journal/category/' . $cat['slug'])) ?>" class="<?= ($category['slug'] ?? '') === $cat['slug'] ? 'active' : '' ?>"><?= e($cat['name']) ?></a>
                    <?php endforeach; ?>
                </div>
                <form action="<?= e(url('journal')) ?>" method="GET" class="journal-search-form" role="search">
                    <label for="journalSearch" class="sr-only">Search Journal</label>
                    <input type="search" id="journalSearch" name="q" value="<?= e($search ?? '') ?>" placeholder="Search entries...">
                    <button type="submit">Search</button>
                </form>
            </nav>
        </div>
    </div>

    <main class="journal-main" id="mainContent" tabindex="-1">
        <div class="journal-container">
            <?= $content ?? '' ?>
        </div>
    </main>

    <?php require dirname(__DIR__) . '/partials/footer.php'; ?>
    <script src="<?= asset('script.js') ?>"></script>
</body>
</html>
