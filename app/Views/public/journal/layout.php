<?php
$journalNav = $journalNav ?? 'latest';
$allCategories = $categories ?? [];
$editorialSlugs = ['reflections', 'essays', 'experiences', 'announcements', 'notes'];
$editorialCats = [];
$techCats = [];
foreach ($allCategories as $catItem) {
    if (in_array((string)($catItem['slug'] ?? ''), $editorialSlugs, true)) {
        $editorialCats[] = $catItem;
    } else {
        $techCats[] = $catItem;
    }
}
$activeCatSlug = (string)($category['slug'] ?? '');
$activeCatName = (string)($category['name'] ?? '');
$isTopicActive = ($journalNav === 'category' || $activeCatSlug !== '');
$recentArchiveMonths = array_slice($archiveMonths ?? [], 0, 8);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <?php require dirname(__DIR__) . '/partials/seo_head.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('style.css') ?>">
    <link rel="stylesheet" href="<?= asset('editorial.css') ?>">
    <link rel="stylesheet" href="<?= asset('mobile.css') ?>" media="(max-width: 1023px)">
</head>
<body class="editorial-body journal-body">
    <?php $loaderVariant = 'journal'; require dirname(__DIR__) . '/partials/loading_screen.php'; ?>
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
            </div>
        </div>
    </header>

    <?php require dirname(__DIR__) . '/partials/notifications_widget.php'; ?>

    <!-- Unified Journal Masthead & Secondary Publication Nav -->
    <div class="journal-masthead">
        <div class="journal-container">
            <div class="journal-masthead-brand">
                <div class="journal-masthead-head-row">
                    <a href="<?= e(url('journal')) ?>" class="journal-wordmark"><?= e($journalPage['title'] ?? 'Journal') ?></a>
                    <button type="button"
                            class="journal-alert-btn"
                            data-journal-browser-notif
                            aria-pressed="false"
                            title="Get browser notifications when new Journal articles are published">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                        </svg>
                        <span data-journal-notif-label>Article Alerts</span>
                    </button>
                </div>
                <p class="journal-tagline"><?= e($journalPage['subtitle'] ?? 'Personal reflections, software engineering, systems architecture, AI, networking, and technical writing.') ?></p>
            </div>
            <nav class="journal-subnav" aria-label="Journal Sections">
                <div class="journal-subnav-links">
                    <a href="<?= e(url('journal')) ?>" class="journal-nav-item <?= $journalNav === 'latest' && $activeCatSlug === '' ? 'active' : '' ?>">Latest</a>

                    <!-- Focused Topics Dropdown -->
                    <div class="journal-dropdown">
                        <button type="button"
                                class="journal-nav-item journal-drop-trigger <?= $isTopicActive ? 'active' : '' ?>"
                                data-journal-dropdown
                                aria-expanded="false"
                                aria-controls="journalTopicsMenu">
                            <span><?= $activeCatName !== '' ? 'Topic: ' . e($activeCatName) : 'Topics' ?></span>
                            <span class="journal-drop-caret" aria-hidden="true">&#9662;</span>
                        </button>
                        <div class="journal-drop-panel journal-drop-mega" id="journalTopicsMenu" hidden>
                            <div class="journal-drop-columns">
                                <?php if (!empty($editorialCats)): ?>
                                <div class="journal-drop-col">
                                    <div class="journal-drop-group-title">Personal &amp; Editorial</div>
                                    <ul class="journal-drop-list">
                                        <?php foreach ($editorialCats as $cat): ?>
                                            <li>
                                                <a href="<?= e(url('journal/category/' . $cat['slug'])) ?>"
                                                   class="journal-drop-item <?= $activeCatSlug === $cat['slug'] ? 'active' : '' ?>">
                                                    <span><?= e($cat['name']) ?></span>
                                                    <span class="journal-drop-count"><?= (int)($cat['article_count'] ?? 0) ?></span>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php endif; ?>

                                <?php if (!empty($techCats)): ?>
                                <div class="journal-drop-col">
                                    <div class="journal-drop-group-title">Technology &amp; Systems</div>
                                    <ul class="journal-drop-list">
                                        <?php foreach ($techCats as $cat): ?>
                                            <li>
                                                <a href="<?= e(url('journal/category/' . $cat['slug'])) ?>"
                                                   class="journal-drop-item <?= $activeCatSlug === $cat['slug'] ? 'active' : '' ?>">
                                                    <span><?= e($cat['name']) ?></span>
                                                    <span class="journal-drop-count"><?= (int)($cat['article_count'] ?? 0) ?></span>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Focused Archive Dropdown -->
                    <div class="journal-dropdown">
                        <button type="button"
                                class="journal-nav-item journal-drop-trigger <?= $journalNav === 'archive' ? 'active' : '' ?>"
                                data-journal-dropdown
                                aria-expanded="false"
                                aria-controls="journalArchiveMenu">
                            <span>Archive</span>
                            <span class="journal-drop-caret" aria-hidden="true">&#9662;</span>
                        </button>
                        <div class="journal-drop-panel journal-drop-compact" id="journalArchiveMenu" hidden>
                            <div class="journal-drop-group-title">Browse by Date</div>
                            <ul class="journal-drop-list">
                                <li>
                                    <a href="<?= e(url('journal/archive')) ?>" class="journal-drop-item <?= $journalNav === 'archive' ? 'active' : '' ?>">
                                        <span>All Archive Entries</span>
                                        <span class="journal-drop-count">&rarr;</span>
                                    </a>
                                </li>
                                <?php if (!empty($recentArchiveMonths)): ?>
                                    <?php foreach ($recentArchiveMonths as $m): ?>
                                        <li>
                                            <a href="<?= e(url('journal/archive?month=' . $m['ym'])) ?>" class="journal-drop-item">
                                                <span><?= e($m['label']) ?></span>
                                                <span class="journal-drop-count"><?= (int)$m['article_count'] ?></span>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li class="journal-drop-empty">No archived months yet.</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>

                    <a href="<?= e(url('journal/downloads')) ?>" class="journal-nav-item <?= $journalNav === 'downloads' ? 'active' : '' ?>">Downloads</a>
                </div>
                <form action="<?= e(url('journal')) ?>" method="GET" class="journal-search-form" role="search">
                    <label for="journalSearch" class="sr-only">Search Journal</label>
                    <input type="search" id="journalSearch" name="q" value="<?= e($search ?? '') ?>" placeholder="Search articles...">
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
    <?php require dirname(__DIR__) . '/partials/floating_contact.php'; ?>
    <?php require dirname(__DIR__) . '/partials/mobile_bottom_nav.php'; ?>
    <script src="<?= asset('script.js') ?>"></script>
</body>
</html>
