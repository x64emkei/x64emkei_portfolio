<?php
$currentYear = date('Y');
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
<!-- MASTER PROFESSIONAL WEBSITE FOOTER -->
<footer class="site-footer" id="siteFooter" role="contentinfo">
    <div class="footer-inner">
        <!-- Main Footer Navigation Grid (5 Balanced Columns) -->
        <div class="footer-grid">
            <!-- Col 1: Identity & Brand -->
            <div class="footer-col footer-col-brand">
                <div class="footer-brand">
                    <span class="footer-brand-sym">&gt;</span>
                    <span class="footer-brand-name">x64emkei<span class="brand-dot">.</span>dev</span>
                </div>
                <p class="footer-brand-desc">
                    Portfolio of <strong>Michael Benedict Ordenes</strong>, a Computer Science student building resilient software, virtualized homelabs, and preserved computing systems.
                </p>
                <div class="footer-telemetry-pill" title="Official Application Timezone: Asia/Manila (GMT+8)">
                    <span class="pht-dot"></span>
                    <span>PST // ASIA/MANILA (UTC+8)</span>
                </div>
            </div>

            <!-- Col 2: Explore Navigation -->
            <div class="footer-col">
                <h4 class="footer-col-title">Explore</h4>
                <ul class="footer-links">
                    <li><a href="<?= url('/') ?>">Home</a></li>
                    <li><a href="<?= url('about') ?>">About</a></li>
                    <li><a href="<?= url('work') ?>">Work</a></li>
                    <li><a href="<?= url('journal') ?>">Journal</a></li>
                    <li><a href="<?= url('contact') ?>">Contact</a></li>
                </ul>
            </div>

            <!-- Col 3: Resources -->
            <div class="footer-col">
                <h4 class="footer-col-title">Resources</h4>
                <ul class="footer-links">
                    <li><a href="<?= url('work#portfolio') ?>">Portfolio &amp; Projects</a></li>
                    <li><a href="<?= url('work#laboratory') ?>">Technical Lab</a></li>
                    <li><a href="<?= url('work#hardware') ?>">Hardware Archive</a></li>
                    <li><a href="<?= url('journal#tutorials') ?>">Tutorials &amp; Guides</a></li>
                    <li><a href="<?= url('journal#ai-manifesto') ?>">AI Principles</a></li>
                </ul>
            </div>

            <!-- Col 4: Connect & Verified Profiles -->
            <div class="footer-col">
                <h4 class="footer-col-title">Connect</h4>
                <ul class="footer-links">
                    <li>
                        <a href="https://github.com/x64_emkei" target="_blank" rel="noopener noreferrer">
                            GitHub &nearr;
                        </a>
                    </li>
                    <li>
                        <a href="https://linkedin.com/in/michael-ordenes/" target="_blank" rel="noopener noreferrer">
                            LinkedIn &nearr;
                        </a>
                    </li>
                    <li>
                        <a href="mailto:mordenes@acm.org">
                            mordenes@acm.org
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('contact#inquiry') ?>">
                            Send Inquiry
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Col 5: Website Information -->
            <div class="footer-col">
                <h4 class="footer-col-title">Site Info</h4>
                <ul class="footer-links">
                    <li><a href="<?= url('privacy') ?>">Privacy Policy</a></li>
                    <li><a href="<?= url('terms') ?>">Terms of Use</a></li>
                    <li><a href="<?= url('accessibility') ?>">Accessibility (WCAG 2.2)</a></li>
                    <li><a href="<?= url('sitemap') ?>">Sitemap</a></li>
                </ul>
            </div>
        </div>

        <!-- Compact Operator Administration Strip -->
        <div class="footer-admin-bar">
            <div class="footer-admin-meta">
                <div class="footer-auth-status">
                    <span class="auth-dot"></span>
                    <span>SYS.SECURE // RBAC ENFORCED</span>
                </div>
                <p class="footer-admin-note">Authorized operator workspace for content, media, and telemetry management.</p>
            </div>
            <a href="<?= url('admin/login') ?>" class="footer-admin-link" aria-label="CMS Admin Login">
                <svg class="admin-lock-icon" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2">
                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <span>Admin Portal</span>
            </a>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="footer-bottom">
            <p class="footer-copyright">
                &copy; <?= $currentYear ?> Michael Benedict Ordenes (x64emkei).
            </p>
            <div class="footer-sub-telemetry">
                <span>PHT: <?= date('Y-m-d') ?> (GMT+8)</span>
                <span class="telemetry-sep">&bull;</span>
                <span>PHP <?= PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION ?></span>
                <span class="telemetry-sep">&bull;</span>
                <a href="#siteFooter" class="footer-back-top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">TOP &uarr;</a>
            </div>
        </div>
    </div>
</footer>
