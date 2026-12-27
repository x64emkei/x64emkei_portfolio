<?php
$heading = trim((string)($section['title'] ?? 'Certifications & Achievements'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
$certs = $certifications ?? [];
$achs = $achievements ?? [];
?>
<section class="dyn-section dyn-credentials">
    <div class="console-section-head">
        <div>
            <h2 class="console-section-title"><?= e($heading) ?></h2>
            <?php if ($subtitle !== ''): ?><p class="console-section-sub"><?= e($subtitle) ?></p><?php endif; ?>
        </div>
    </div>

    <?php if (empty($certs) && empty($achs)): ?>
        <div class="console-card empty-state-inline">
            No certifications or achievements published yet.
        </div>
    <?php else: ?>
        <?php if (!empty($certs)): ?>
            <div class="<?= $variant === 'list' ? 'console-list' : 'console-cards-2' ?> dyn-cred-block">
                <?php foreach ($certs as $c): ?>
                    <div class="<?= $variant === 'list' ? 'console-row console-row-2col' : 'console-card' ?>">
                        <div>
                            <div class="console-row-title"><?= e($c['title']) ?></div>
                            <div class="console-row-sub dyn-accent-text"><?= e($c['issuer'] ?? '') ?></div>
                            <?php if (!empty($c['credential_url'])): ?>
                                <a href="<?= e($c['credential_url']) ?>" target="_blank" rel="noopener noreferrer" class="console-row-link">Verify &nearr;</a>
                            <?php endif; ?>
                        </div>
                        <div class="console-row-meta"><?= e($c['issue_date'] ?? '') ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($achs)): ?>
            <div class="console-list dyn-cred-block">
                <?php foreach ($achs as $a): ?>
                    <div class="console-row console-row-2col">
                        <div>
                            <div class="console-row-title"><?= e($a['title']) ?></div>
                            <?php if (!empty($a['issuer'])): ?><div class="console-row-sub dyn-accent-text"><?= e($a['issuer']) ?></div><?php endif; ?>
                            <?php if (!empty($a['description'])): ?><div class="console-row-sub"><?= e($a['description']) ?></div><?php endif; ?>
                        </div>
                        <div class="console-row-meta"><?= e($a['award_date'] ?? '') ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>
