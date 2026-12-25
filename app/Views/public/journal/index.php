<?php
$secHelper = new \App\Renderers\SectionRenderer($sections ?? []);
$secJournal = $secHelper->getSection('journal');
$activeSub = $activeSub ?? 'blog';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Journal & Articles // x64emkei.dev') ?></title>
    <?php $seoTitle = $pageTitle ?? 'Journal & Articles // x64emkei.dev'; $seoDesc = $metaDesc ?? 'Journal & Articles by Michael Benedict Ordenes'; require dirname(__DIR__) . '/partials/seo_head.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('style.css') ?>">
</head>
<body>
    <a class="skip-link" href="#mainContent">Skip to main content</a>

    <?php require __DIR__ . '/../partials/header_nav.php'; ?>

    <main class="main-content" id="mainContent" tabindex="-1">
        <div class="view-wrapper">
            <div class="page-container" data-initial-section="<?= e($activeSub) ?>">
                <!-- Non-Card Open Console Header -->
                <header class="console-page-header">
                    <div class="console-page-header-copy">
                        <nav class="console-breadcrumb" aria-label="Breadcrumb">
                            <a href="<?= url('/') ?>">Home</a>
                            <span>/</span>
                            <a href="<?= url('journal') ?>">Journal</a>
                            <span>/</span>
                            <span class="current" id="breadcrumbActiveSection">Articles &amp; Guides</span>
                        </nav>
                        <h1 class="console-page-title"><?= e($secJournal['title'] ?: 'Journal') ?></h1>
                        <p class="console-page-desc">Technical essays, systems engineering notes, guides, and reflections on responsible computing.</p>
                    </div>
                    <div class="console-page-actions">
                        <a href="<?= url('journal/ai-manifesto') ?>" class="btn btn-primary" style="text-decoration: none;">Read AI Principles</a>
                    </div>
                </header>

                <!-- Clean Underline Tab Navigation -->
                <div class="subnav-tabs" aria-label="Journal sections">
                    <a href="#blog" class="subnav-btn section-anchor-link active" data-target-section="blog">Articles</a>
                    <a href="#tutorials" class="subnav-btn section-anchor-link" data-target-section="tutorials">Guides</a>
                    <a href="#technical-notes" class="subnav-btn section-anchor-link" data-target-section="technical-notes">Notes</a>
                    <a href="#research" class="subnav-btn section-anchor-link" data-target-section="research">Research</a>
                    <a href="#ai-manifesto" class="subnav-btn section-anchor-link subnav-btn-featured" data-target-section="ai-manifesto">AI Principles</a>
                </div>

                <!-- 1. ARTICLES (Non-Card Tailscale-Style Hairline Index) -->
                <section id="blog" class="content-section console-section" data-section-name="Blog and Articles">
                    <div class="console-section-head">
                        <div>
                            <h2 class="console-section-title">Published Articles</h2>
                            <p class="console-section-sub">Long-form technical writeups and architecture essays.</p>
                        </div>
                        <span class="console-count-pill"><?= count($articles ?? []) ?> articles</span>
                    </div>

                    <?php if (empty($articles)): ?>
                        <div class="console-list">
                            <div class="console-row console-row-2col">
                                <div>
                                    <div class="console-row-title">No published articles yet</div>
                                    <div class="console-row-sub">Articles and technical notes will appear here as soon as they are published.</div>
                                </div>
                                <div class="console-row-meta">Coming soon</div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="console-list">
                            <?php foreach ($articles as $art): ?>
                            <article class="console-row">
                                <div>
                                    <div class="console-row-title">
                                        <a href="<?= url('journal/' . $art['slug']) ?>"><?= e($art['title']) ?></a>
                                    </div>
                                    <?php if (!empty($art['excerpt'])): ?>
                                        <div class="console-row-sub"><?= e($art['excerpt']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                    <span class="console-count-pill"><?= e($art['category'] ?? $art['category_name'] ?? 'Article') ?></span>
                                    <span class="console-row-meta"><?= e($art['reading_time_minutes'] ?? 4) ?> min read</span>
                                </div>
                                <div style="text-align: right;">
                                    <div class="console-row-meta" style="margin-bottom: 4px;"><?= e($art['published_at'] ? date('M d, Y', strtotime($art['published_at'])) : '') ?></div>
                                    <a href="<?= url('journal/' . $art['slug']) ?>" class="console-row-link">Read &rarr;</a>
                                </div>
                            </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- 2, 3, 4. UPCOMING TRACKS (Non-Card Clean 3-Column Divided Shelf) -->
                <div class="console-shelf-grid">
                    <section id="tutorials" class="content-section console-shelf-item" data-section-name="Tutorials">
                        <div>
                            <h2 class="console-section-title" style="font-size: 1rem; margin-bottom: 6px;">Practical Guides</h2>
                            <p class="console-section-sub" style="margin: 0;">Step-by-step Linux hardening, Proxmox virtualization, and deployment walkthroughs.</p>
                        </div>
                        <span class="console-row-meta">Status: Staging</span>
                    </section>

                    <section id="technical-notes" class="content-section console-shelf-item" data-section-name="Technical Notes">
                        <div>
                            <h2 class="console-section-title" style="font-size: 1rem; margin-bottom: 6px;">Field Notes &amp; Snippets</h2>
                            <p class="console-section-sub" style="margin: 0;">Hardware diagnostic logs, network configuration snippets, and lab benchmarks.</p>
                        </div>
                        <span class="console-row-meta">Status: In Audit</span>
                    </section>

                    <section id="research" class="content-section console-shelf-item" data-section-name="Research">
                        <div>
                            <h2 class="console-section-title" style="font-size: 1rem; margin-bottom: 6px;">Computing Preservation</h2>
                            <p class="console-section-sub" style="margin: 0;">Vintage silicon evaluations, hardware restoration notes, and architectural studies.</p>
                        </div>
                        <span class="console-row-meta">Status: Drafting</span>
                    </section>
                </div>

                <!-- 5. FEATURED ESSAY: AI PRINCIPLES (Purposeful Highlight Card) -->
                <section id="ai-manifesto" class="content-section console-section" data-section-name="AI Manifesto">
                    <div class="console-card console-card-featured">
                        <span class="console-row-meta" style="color: var(--orange);">FEATURED ESSAY</span>
                        <h2 class="console-section-title" style="font-size: 1.45rem; margin: 8px 0 10px;">
                            <?= e($manifestoArticle['title'] ?? 'AI Principles') ?>
                        </h2>
                        <p class="console-prose" style="margin: 0 0 20px;">
                            <?= e($manifestoArticle['excerpt'] ?? 'A personal position on AI, human skill, and responsible progress.') ?>
                        </p>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <a href="<?= url('journal/ai-manifesto') ?>" class="btn btn-primary" style="text-decoration: none;">Read Full Article &rarr;</a>
                            <a href="<?= url('contact#inquiry') ?>" class="btn btn-outline" style="text-decoration: none;">Discuss this essay</a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <?php require __DIR__ . '/../partials/footer.php'; ?>
    </main>

    <script src="<?= asset('script.js') ?>"></script>
</body>
</html>
