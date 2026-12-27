<?php
use App\Services\AuthService;
$isAdmin = !empty($isAdmin) && AuthService::check();
$currentArticleId = isset($article['id']) ? (int)$article['id'] : 0;
?>
<?php if ($isAdmin): ?>
<div class="tj-admin-bar" role="region" aria-label="TechnoJournal Management Bar">
    <div class="tj-container tj-admin-bar-inner">
        <div class="tj-admin-bar-left">
            <span class="tj-admin-badge">ADMIN MODE</span>
            <a href="<?= e(url('technojournal/manage')) ?>">Publications</a>
            <a href="<?= e(url('technojournal/manage/create')) ?>">+ New Article</a>
            <?php if ($currentArticleId > 0): ?>
                <a href="<?= e(url('technojournal/manage/edit/' . $currentArticleId)) ?>">Edit This Article</a>
            <?php endif; ?>
            <a href="<?= e(url('technojournal/manage/taxonomies')) ?>">Categories &amp; Tags</a>
        </div>
        <div class="tj-admin-bar-right">
            <a href="<?= e(url('admin/dashboard')) ?>">Admin Dashboard</a>
            <form action="<?= e(url('admin/logout')) ?>" method="POST" style="margin:0;display:inline;">
                <?= csrf_field() ?>
                <button type="submit" class="tj-admin-logout">Sign out</button>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
