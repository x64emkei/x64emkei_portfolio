<div class="tj-manage-head">
    <div>
        <span class="tj-kicker">TechnoJournal Management</span>
        <h1 class="tj-page-heading"><?= empty($article) ? 'Create New Article' : 'Edit Article' ?></h1>
    </div>
    <a href="<?= e($backUrl) ?>" class="btn-admin btn-admin-outline">&larr; Back to Publications</a>
</div>

<?php require dirname(__DIR__, 2) . '/admin/partials/article_editor.php'; ?>
