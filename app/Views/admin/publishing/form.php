<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Publishing / <?= e($pubLabel) ?></div>
        <h1 class="admin-page-title"><?= empty($article) ? 'New Article' : 'Edit Article' ?></h1>
    </div>
    <div class="admin-page-actions">
        <a href="<?= e($backUrl) ?>" class="btn-admin btn-admin-outline">&larr; Back to <?= e($pubLabel) ?></a>
    </div>
</header>

<?php require dirname(__DIR__) . '/partials/article_editor.php'; ?>
