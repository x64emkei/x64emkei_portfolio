<?php
/**
 * Dynamic Template-Driven Page View (Home, About, Work, Contact)
 */
$pageTitleHeading = (string)($page['title'] ?? '');
$pageSubtitle = (string)($page['subtitle'] ?? '');
$showPageHeader = ($page['slug'] ?? '') !== 'home';
$hasSections = !empty($sections);
?>
<?php if ($showPageHeader): ?>
<header class="console-page-header">
    <div class="console-page-header-copy">
        <nav class="console-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('/')) ?>">Home</a>
            <span>/</span>
            <span class="current"><?= e($pageTitleHeading) ?></span>
        </nav>
        <h1 class="console-page-title"><?= e($pageTitleHeading) ?></h1>
        <?php if ($pageSubtitle !== ''): ?>
            <p class="console-page-desc"><?= e($pageSubtitle) ?></p>
        <?php endif; ?>
    </div>
</header>
<?php endif; ?>

<?php if (has_flash('success')): ?>
    <div class="console-card flash-banner flash-success" role="status"><?= e(flash('success')) ?></div>
<?php endif; ?>
<?php if (has_flash('error')): ?>
    <div class="console-card flash-banner flash-error" role="alert"><?= e(flash('error')) ?></div>
<?php endif; ?>

<?php if ($hasSections): ?>
    <div class="dynamic-sections-stack">
        <?= $renderedSectionsHtml ?>
    </div>
<?php else: ?>
    <div class="console-card empty-state-card">
        <h2 class="empty-state-title">No sections configured</h2>
        <p class="empty-state-desc">Add and organize sections for this page from the Administration Dashboard under Pages &rarr; <?= e($pageTitleHeading) ?>.</p>
    </div>
<?php endif; ?>
