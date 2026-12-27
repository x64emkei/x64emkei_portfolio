<?php
use App\Models\TechStackItem;
use App\Models\SiteSetting;
use App\Services\TechIconRegistry;

try {
    $stackItems = TechStackItem::getEnabled();
    $stackHeading = trim((string)(SiteSetting::get('tech_stack_heading') ?? 'Built With')) ?: 'Built With';
    $stackIntro = trim((string)(SiteSetting::get('tech_stack_intro') ?? 'Built with a combination of technologies, tools, and open-source software.'));
} catch (\Throwable) {
    $stackItems = [];
    $stackHeading = 'Built With';
    $stackIntro = '';
}
?>
<?php if (!empty($stackItems)): ?>
<section class="footer-tech-credits" aria-label="<?= e($stackHeading) ?>">
    <div class="footer-tech-head">
        <span class="footer-tech-heading"><?= e($stackHeading) ?></span>
        <?php if ($stackIntro !== ''): ?>
            <p class="footer-tech-intro"><?= e($stackIntro) ?></p>
        <?php endif; ?>
    </div>
    <ul class="footer-tech-list">
        <?php foreach ($stackItems as $tech):
            $isHl = !empty($tech['is_highlighted']);
            $iconHtml = TechIconRegistry::render($tech);
            $url = trim((string)($tech['official_url'] ?? ''));
            $titleAttr = trim((string)($tech['name'] . (!empty($tech['description']) ? ' — ' . $tech['description'] : '')));
        ?>
        <li class="footer-tech-entry">
            <?php if ($url !== ''): ?>
                <a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer" class="footer-tech-item <?= $isHl ? 'is-highlighted' : '' ?>" title="<?= e($titleAttr) ?>">
                    <?= $iconHtml ?>
                    <span><?= e($tech['name']) ?></span>
                </a>
            <?php else: ?>
                <span class="footer-tech-item <?= $isHl ? 'is-highlighted' : '' ?>" title="<?= e($titleAttr) ?>">
                    <?= $iconHtml ?>
                    <span><?= e($tech['name']) ?></span>
                </span>
            <?php endif; ?>
        </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>
