<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Appearance</div>
        <h1 class="admin-page-title">Templates &amp; Page Structure</h1>
        <p class="admin-page-subtitle">Overview of configured sections, ordering, visibility, reusable templates, and featured items.</p>
    </div>
</header>

<section class="admin-card" style="margin-bottom:24px;">
    <h2 class="admin-card-title" style="margin-bottom:14px;">Page Sections Overview</h2>
    <div class="console-cards-2">
        <?php foreach (($pages ?? []) as $p):
            $secs = $sectionsByPage[(int)$p['id']] ?? [];
            if (in_array($p['slug'], ['journal', 'technojournal'], true)) continue;
        ?>
            <div style="border:1px solid var(--admin-border);padding:14px;background:var(--admin-inset);">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                    <strong><?= e($p['title']) ?></strong>
                    <a href="<?= e(url('admin/pages/' . $p['slug'])) ?>" class="btn-admin btn-admin-outline btn-admin-sm">Edit</a>
                </div>
                <?php if (empty($secs)): ?>
                    <p class="muted-note">No sections configured.</p>
                <?php else: ?>
                    <ol style="margin:0;padding-left:18px;font-size:0.84rem;color:var(--admin-text-secondary);line-height:1.7;">
                        <?php foreach ($secs as $s): ?>
                            <li>
                                <?= e($s['title'] ?: $s['template_type']) ?>
                                <small style="color:var(--admin-text-muted);">(<?= e($s['template_type']) ?>)</small>
                                <?php if (empty($s['is_enabled'])): ?><span class="status-pill status-danger" style="margin-left:4px;">Off</span><?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="admin-card" style="margin-bottom:24px;">
    <h2 class="admin-card-title" style="margin-bottom:14px;">Available Section Templates (<?= count($templates ?? []) ?>)</h2>
    <div class="console-cards-3">
        <?php foreach (($templates ?? []) as $key => $t): ?>
            <div style="border:1px solid var(--admin-border);padding:12px;background:var(--admin-inset);">
                <strong style="display:block;margin-bottom:4px;"><?= e($t['label']) ?></strong>
                <div style="font-size:0.8rem;color:var(--admin-text-muted);"><?= e($t['description']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="admin-card">
    <h2 class="admin-card-title" style="margin-bottom:12px;">Currently Featured Content</h2>
    <div class="console-cards-3">
        <div>
            <h3 style="font-size:0.85rem;margin:0 0 8px;">Projects</h3>
            <?php if (empty($featuredProjects)): ?><p class="muted-note">None featured.</p><?php else: ?>
                <ul class="taxonomy-list"><?php foreach ($featuredProjects as $fp): ?><li><a href="<?= e(url('admin/projects/' . (int)$fp['id'] . '/edit')) ?>"><?= e($fp['title']) ?></a></li><?php endforeach; ?></ul>
            <?php endif; ?>
        </div>
        <div>
            <h3 style="font-size:0.85rem;margin:0 0 8px;">Journal</h3>
            <?php if (empty($featuredJournal)): ?><p class="muted-note">None featured.</p><?php else: ?>
                <ul class="taxonomy-list"><?php foreach ($featuredJournal as $fj): ?><li><a href="<?= e(url('admin/publishing/journal/edit/' . (int)$fj['id'])) ?>"><?= e($fj['title']) ?></a></li><?php endforeach; ?></ul>
            <?php endif; ?>
        </div>
        <div>
            <h3 style="font-size:0.85rem;margin:0 0 8px;">TechnoJournal</h3>
            <?php if (empty($featuredTech)): ?><p class="muted-note">None featured.</p><?php else: ?>
                <ul class="taxonomy-list"><?php foreach ($featuredTech as $ft): ?><li><a href="<?= e(url('technojournal/manage/edit/' . (int)$ft['id'])) ?>"><?= e($ft['title']) ?></a></li><?php endforeach; ?></ul>
            <?php endif; ?>
        </div>
    </div>
</section>
