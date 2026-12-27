<?php
$legalType = $legalType ?? 'privacy';
$titles = [
    'privacy' => 'Privacy Policy',
    'terms' => 'Terms of Use',
    'accessibility' => 'Accessibility',
    'sitemap' => 'Sitemap',
];
$heading = $titles[$legalType] ?? 'Site Information';
?>
<header class="console-page-header">
    <div class="console-page-header-copy">
        <nav class="console-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('/')) ?>">Home</a>
            <span>/</span>
            <span class="current"><?= e($heading) ?></span>
        </nav>
        <h1 class="console-page-title"><?= e($heading) ?></h1>
    </div>
</header>

<div class="subnav-tabs" role="tablist">
    <a href="<?= e(url('privacy')) ?>" class="subnav-btn <?= $legalType === 'privacy' ? 'active' : '' ?>">Privacy Policy</a>
    <a href="<?= e(url('terms')) ?>" class="subnav-btn <?= $legalType === 'terms' ? 'active' : '' ?>">Terms of Use</a>
    <a href="<?= e(url('accessibility')) ?>" class="subnav-btn <?= $legalType === 'accessibility' ? 'active' : '' ?>">Accessibility</a>
    <a href="<?= e(url('sitemap')) ?>" class="subnav-btn <?= $legalType === 'sitemap' ? 'active' : '' ?>">Sitemap</a>
</div>

<?php if ($legalType === 'privacy'): ?>
    <article class="console-card dyn-panel-pad prose-content">
        <h2>Privacy Policy</h2>
        <p>x64emkei respects visitor privacy and operates without third-party advertising trackers or behavioral profiling.</p>
        <h3>Contact Inquiries</h3>
        <p>Messages submitted through the Contact form are stored securely solely so the site owner can read and respond to your inquiry.</p>
        <h3>Local Storage &amp; Logs</h3>
        <p>Dismissed publication notifications and your selected light/dark theme are stored locally in your browser via <code>localStorage</code>. Standard server logs are used strictly for rate limiting and security diagnostics.</p>
    </article>
<?php elseif ($legalType === 'terms'): ?>
    <article class="console-card dyn-panel-pad prose-content">
        <h2>Terms of Use</h2>
        <p>Original articles, notes, and project documentation published on x64emkei belong to the site owner unless otherwise attributed. Linked open-source repositories are governed by their respective licenses.</p>
        <h3>Technical Content Disclaimer</h3>
        <p>Tutorials, configuration examples, and research notes on Journal and TechnoJournal are shared for educational reference. Test carefully before applying commands or configurations to production systems.</p>
    </article>
<?php elseif ($legalType === 'accessibility'): ?>
    <article class="console-card dyn-panel-pad prose-content">
        <h2>Accessibility</h2>
        <p>x64emkei aims to conform to WCAG 2.2 Level AA across desktop, tablet, and mobile devices.</p>
        <ul>
            <li>High-contrast typography in both dark and light modes.</li>
            <li>Keyboard-navigable controls with visible focus outlines.</li>
            <li>Semantic HTML landmarks and skip-to-content navigation.</li>
            <li>Full respect for <code>prefers-reduced-motion</code> preferences.</li>
        </ul>
    </article>
<?php elseif ($legalType === 'sitemap'): ?>
    <section class="console-cards-2">
        <div class="console-card dyn-panel-pad">
            <h2 class="console-section-title">Primary Pages</h2>
            <ul class="sitemap-list">
                <li><a href="<?= e(url('/')) ?>">Home</a></li>
                <li><a href="<?= e(url('about')) ?>">About</a></li>
                <li><a href="<?= e(url('work')) ?>">Work</a></li>
                <li><a href="<?= e(url('journal')) ?>">Journal</a></li>
                <li><a href="<?= e(url('contact')) ?>">Contact</a></li>
            </ul>
        </div>
        <div class="console-card dyn-panel-pad">
            <h2 class="console-section-title">Publications</h2>
            <ul class="sitemap-list">
                <li><a href="<?= e(url('journal')) ?>">Journal</a></li>
                <li><a href="<?= e(url('journal/archive')) ?>">Journal Archive</a></li>
                <li><a href="<?= e(url('journal/downloads')) ?>">Journal Downloads</a></li>
                <li><a href="<?= e(url('technojournal')) ?>">TechnoJournal</a></li>
                <li><a href="<?= e(url('technojournal/archive')) ?>">TechnoJournal Archive</a></li>
            </ul>
        </div>
        <?php if (!empty($projects)): ?>
        <div class="console-card dyn-panel-pad">
            <h2 class="console-section-title">Projects</h2>
            <ul class="sitemap-list">
                <?php foreach ($projects as $p): ?>
                    <li><a href="<?= e(url('project/' . $p['slug'])) ?>"><?= e($p['title']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        <?php if (!empty($journalArticles) || !empty($techArticles)): ?>
        <div class="console-card dyn-panel-pad">
            <h2 class="console-section-title">Published Articles</h2>
            <ul class="sitemap-list">
                <?php foreach (($journalArticles ?? []) as $a): ?>
                    <li><a href="<?= e(url('journal/' . $a['slug'])) ?>">Journal: <?= e($a['title']) ?></a></li>
                <?php endforeach; ?>
                <?php foreach (($techArticles ?? []) as $a): ?>
                    <li><a href="<?= e(url('technojournal/' . $a['slug'])) ?>">TechnoJournal: <?= e($a['title']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
