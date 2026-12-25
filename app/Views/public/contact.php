<?php
$activeSub = $activeSub ?? 'information';
$secHelper = new \App\Renderers\SectionRenderer($sections ?? []);
$secContact = $secHelper->getSection('contact');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact &amp; Communication // <?= e($profile['full_name'] ?? 'Michael Benedict Ordenes') ?> (x64emkei)</title>
    <?php $seoTitle = 'Contact // ' . ($profile['full_name'] ?? 'Michael Benedict Ordenes'); $seoDesc = 'Contact Michael Benedict Ordenes for software development, PHP web engineering, and systems collaboration.'; require __DIR__ . '/partials/seo_head.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('style.css') ?>">
</head>
<body>
    <a class="skip-link" href="#mainContent">Skip to main content</a>

    <?php require __DIR__ . '/partials/header_nav.php'; ?>

    <main class="main-content" id="mainContent" tabindex="-1">
        <div class="view-wrapper">
            <div class="page-container" data-initial-section="<?= e($activeSub) ?>">
                <!-- Non-Card Open Console Header -->
                <header class="console-page-header">
                    <div class="console-page-header-copy">
                        <nav class="console-breadcrumb" aria-label="Breadcrumb">
                            <a href="<?= url('/') ?>">Home</a>
                            <span>/</span>
                            <a href="<?= url('contact') ?>">Contact</a>
                            <span>/</span>
                            <span class="current" id="breadcrumbActiveSection">Direct Channels</span>
                        </nav>
                        <h1 class="console-page-title"><?= e($secContact['title'] ?: 'Contact & Consultation') ?></h1>
                        <p class="console-page-desc">Reach out about software architecture, systems administration, homelab builds, or collaboration.</p>
                    </div>
                </header>

                <!-- Clean Underline Tab Navigation -->
                <div class="subnav-tabs" role="tablist" aria-label="Contact sections">
                    <a href="#information" class="subnav-btn section-anchor-link active" data-target-section="information" role="tab">Contact Info</a>
                    <a href="#inquiry" class="subnav-btn section-anchor-link" data-target-section="inquiry" role="tab">Send Inquiry</a>
                    <a href="#social" class="subnav-btn section-anchor-link" data-target-section="social" role="tab">Social &amp; Channels</a>
                </div>

                <?php if (has_flash('success')): ?>
                    <div class="console-card" style="border-left: 3px solid var(--emerald) !important; margin-bottom: 24px; color: var(--emerald);" role="status">
                        &#10004; <?= e(flash('success')) ?>
                    </div>
                <?php endif; ?>

                <?php if (has_flash('error')): ?>
                    <div class="console-card" style="border-left: 3px solid var(--crimson) !important; margin-bottom: 24px; color: var(--crimson);" role="alert">
                        &#9888; <?= e(flash('error')) ?>
                    </div>
                <?php endif; ?>

                <!-- BALANCED SPLIT: NON-CARD CONTACT DIRECTORY (LEFT) + CARD FORM (RIGHT) -->
                <div class="console-contact-split">
                    <!-- 1. CONTACT INFORMATION (Non-Card Editorial Directory) -->
                    <section id="information" class="content-section" data-section-name="information">
                        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
                            <img src="<?= asset($profile['avatar_url'] ?: 'images/me_2.png') ?>" alt="<?= e($profile['full_name']) ?>" loading="lazy" decoding="async" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; object-position: center 20%; border: 1px solid var(--border); flex-shrink: 0;">
                            <div>
                                <h2 class="console-section-title" style="font-size: 1.2rem;"><?= e($profile['full_name'] ?? 'Michael Benedict Ordenes') ?></h2>
                                <div class="console-row-sub" style="margin-top: 2px;">Let&rsquo;s discuss systems, software, or homelab architecture.</div>
                            </div>
                        </div>

                        <div class="console-list">
                            <div class="console-row console-row-2col">
                                <div class="console-row-meta">Primary Email</div>
                                <a href="mailto:<?= e($profile['email'] ?? 'mordenes@acm.org') ?>" class="console-row-link"><?= e($profile['email'] ?? 'mordenes@acm.org') ?></a>
                            </div>
                            <div class="console-row console-row-2col">
                                <div class="console-row-meta">Location</div>
                                <div class="console-row-title" style="font-size: 0.88rem;"><?= e($profile['location'] ?? 'Laguna, Philippines') ?> (UTC+8)</div>
                            </div>
                            <div class="console-row console-row-2col">
                                <div class="console-row-meta">Availability</div>
                                <div class="console-row-title" style="font-size: 0.88rem; color: var(--emerald);">&bull; <?= e($profile['availability_status'] ?? 'Open for Systems & Web Consultation') ?></div>
                            </div>
                        </div>
                    </section>

                    <!-- 2. INQUIRY FORM (Purposeful Framed Card) -->
                    <section id="inquiry" class="content-section console-card" data-section-name="inquiry" style="padding: 24px;">
                        <h2 class="console-section-title" style="font-size: 1.15rem; margin-bottom: 4px;">Send a Message</h2>
                        <p class="console-section-sub" style="margin: 0 0 20px;">Direct inquiries are stored securely and reviewed personally.</p>

                        <form action="<?= url('contact') ?>" method="POST" class="contact-form">
                            <?= csrf_field() ?>

                            <div class="form-group" style="margin-bottom: 14px;">
                                <label for="name" class="public-field-label">Your Name</label>
                                <input type="text" id="name" name="name" required class="public-field-input" placeholder="e.g. Alex Cruz">
                            </div>

                            <div class="form-group" style="margin-bottom: 14px;">
                                <label for="email" class="public-field-label">Email Address</label>
                                <input type="email" id="email" name="email" required class="public-field-input" placeholder="name@domain.com">
                            </div>

                            <div class="form-group" style="margin-bottom: 14px;">
                                <label for="subject" class="public-field-label">Subject</label>
                                <input type="text" id="subject" name="subject" class="public-field-input" placeholder="Project consultation or technical inquiry">
                            </div>

                            <div class="form-group" style="margin-bottom: 18px;">
                                <label for="message" class="public-field-label">Message</label>
                                <textarea id="message" name="message" rows="4" required class="public-field-input" style="resize: vertical;" placeholder="Describe your project, systems scope, or consultation details..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                                <span>Send Message</span>
                            </button>
                        </form>
                    </section>
                </div>

                <!-- 3. SOCIAL & VERIFIED CHANNELS (Non-Card Hairline List) -->
                <section id="social" class="content-section console-section" data-section-name="social">
                    <div class="console-section-head">
                        <div>
                            <h2 class="console-section-title">External Channels &amp; Repositories</h2>
                            <p class="console-section-sub">Verified profiles and direct developer links.</p>
                        </div>
                    </div>

                    <div class="console-list">
                        <div class="console-row console-row-2col">
                            <div>
                                <div class="console-row-title"><a href="https://github.com/x64_emkei" target="_blank" rel="noopener noreferrer">GitHub &mdash; @x64_emkei</a></div>
                                <div class="console-row-sub">Source code, dotfiles, and open-source repositories</div>
                            </div>
                            <a href="https://github.com/x64_emkei" target="_blank" rel="noopener noreferrer" class="console-row-link">Open &nearr;</a>
                        </div>
                        <div class="console-row console-row-2col">
                            <div>
                                <div class="console-row-title"><a href="https://linkedin.com/in/michael-ordenes/" target="_blank" rel="noopener noreferrer">LinkedIn &mdash; Michael Ordenes</a></div>
                                <div class="console-row-sub">Professional profile, academic background, and updates</div>
                            </div>
                            <a href="https://linkedin.com/in/michael-ordenes/" target="_blank" rel="noopener noreferrer" class="console-row-link">Open &nearr;</a>
                        </div>
                        <div class="console-row console-row-2col">
                            <div>
                                <div class="console-row-title">Association for Computing Machinery (ACM)</div>
                                <div class="console-row-sub">Member Directory: mordenes@acm.org</div>
                            </div>
                            <a href="mailto:mordenes@acm.org" class="console-row-link">Email &rarr;</a>
                        </div>
                        <div class="console-row console-row-2col">
                            <div>
                                <div class="console-row-title">Encrypted PGP Key</div>
                                <div class="console-row-sub">Available on demand for verified secure communications</div>
                            </div>
                            <span class="console-row-meta">On Request</span>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <?php require __DIR__ . '/partials/footer.php'; ?>
    </main>

    <script src="<?= asset('script.js') ?>"></script>
</body>
</html>
