<?php
$heading = trim((string)($section['title'] ?? 'Skills & Competencies'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$grouped = $skillsGrouped ?? [];
?>
<section class="dyn-section dyn-skills">
    <div class="console-section-head">
        <div>
            <h2 class="console-section-title"><?= e($heading) ?></h2>
            <?php if ($subtitle !== ''): ?><p class="console-section-sub"><?= e($subtitle) ?></p><?php endif; ?>
        </div>
    </div>

    <?php if (empty($grouped)): ?>
        <div class="console-card empty-state-inline">
            No skills added yet. Manage skills in the Administration Dashboard under Content Management &rarr; Skills.
        </div>
    <?php else: ?>
        <div class="console-skills-grid <?= $variant === 'compact' ? 'dyn-skills-compact' : '' ?>">
            <?php foreach ($grouped as $category => $skillList): ?>
                <div class="dyn-skill-group">
                    <h3 class="console-skill-group-title"><?= e((string)$category) ?></h3>
                    <div class="skills-badge-list">
                        <?php foreach ($skillList as $sk): ?>
                            <span class="skill-badge"><?= e((string)$sk['name']) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
