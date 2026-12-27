<?php
$currentYear = date('Y');
$brandName = (string)($settings['site_brand'] ?? 'x64emkei');
$footerEmail = (string)($profile['email'] ?? ($settings['contact_email'] ?? ''));
$footerLinks = [];
try {
    $footerLinks = \App\Models\SocialLink::getPublished();
} catch (\Throwable) {
    $footerLinks = [];
}
?>
<?php if (!empty($birthday['active'])): ?>
<aside class="birthday-signal" aria-label="Birthday greeting" data-birthday-signal>
    <span class="birthday-signal-copy"><strong><?= e($birthday['greeting']) ?></strong> <?= e($birthday['headline']) ?></span>
    <?php if (!empty($birthday['poke_enabled'])): ?>
        <button class="birthday-poke" type="button" data-birthday-poke>Send a birthday poke</button>
    <?php endif; ?>
    <span class="birthday-response" aria-live="polite" data-birthday-response></span>
</aside>
<?php endif; ?>

<footer class="site-footer" id="siteFooter" role="contentinfo">
    <div class="footer-inner">
        <div class="footer-grid">
            <div class="footer-col footer-col-brand">
                <div class="footer-brand">
                    <span class="brand-mark-square" aria-hidden="true"></span>
                    <span class="footer-brand-name"><?= e($brandName) ?></span>
                </div>
                <p class="footer-brand-desc">
                    <?= e((string)($settings['site_tagline'] ?? 'Personal portfolio, engineering journal, and technology publication.')) ?>
                </p>
            </div>

            <div class="footer-col">
                <h4 class="footer-col-title">Navigation</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('/')) ?>">Home</a></li>
                    <li><a href="<?= e(url('about')) ?>">About</a></li>
                    <li><a href="<?= e(url('work')) ?>">Work</a></li>
                    <li><a href="<?= e(url('journal')) ?>">Journal</a></li>
                    <li><a href="<?= e(url('contact')) ?>">Contact</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4 class="footer-col-title">Publications</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('journal')) ?>">Journal</a></li>
                    <li><a href="<?= e(url('journal/archive')) ?>">Journal Archive</a></li>
                    <li><a href="<?= e(url('journal/downloads')) ?>">Journal Downloads</a></li>
                    <li><a href="<?= e(url('technojournal')) ?>">TechnoJournal</a></li>
                    <li><a href="<?= e(url('technojournal/archive')) ?>">Tech Archive</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4 class="footer-col-title">Connect</h4>
                <ul class="footer-links">
                    <?php if ($footerEmail !== ''): ?>
                        <li><a href="mailto:<?= e($footerEmail) ?>"><?= e($footerEmail) ?></a></li>
                    <?php endif; ?>
                    <?php foreach ($footerLinks as $sl): ?>
                        <li><a href="<?= e($sl['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($sl['platform']) ?> &nearr;</a></li>
                    <?php endforeach; ?>
                    <li><a href="<?= e(url('contact')) ?>">Send Message</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4 class="footer-col-title">Information</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('privacy')) ?>">Privacy Policy</a></li>
                    <li><a href="<?= e(url('terms')) ?>">Terms of Use</a></li>
                    <li><a href="<?= e(url('accessibility')) ?>">Accessibility</a></li>
                    <li><a href="<?= e(url('sitemap')) ?>">Sitemap</a></li>
                </ul>
            </div>
        </div>

        <?php require __DIR__ . '/tech_stack_footer.php'; ?>

        <div class="footer-bottom">
            <p class="footer-copyright">&copy; <?= $currentYear ?> <?= e($brandName) ?>.</p>
            <div class="footer-sub-telemetry">
                <a href="#siteFooter" class="footer-back-top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">Top &uarr;</a>
            </div>
        </div>
    </div>
</footer>
