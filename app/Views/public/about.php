<?php
$activeSub = $activeSub ?? 'biography';
$secHelper = new \App\Renderers\SectionRenderer($sections ?? []);
$secAbout = $secHelper->getSection('about');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About &amp; Dossier // <?= e($profile['full_name'] ?? 'Michael Benedict Ordenes') ?> (x64emkei)</title>
    <?php $seoTitle = 'About & Dossier // ' . ($profile['full_name'] ?? 'Michael Benedict Ordenes'); $seoDesc = $profile['bio_short'] ?? 'About Michael Benedict Ordenes: education, technical skills, experience, and credentials.'; require __DIR__ . '/partials/seo_head.php'; ?>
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
                            <a href="<?= url('about') ?>">About</a>
                            <span>/</span>
                            <span class="current" id="breadcrumbActiveSection">Biography</span>
                        </nav>
                        <h1 class="console-page-title"><?= e($secAbout['title'] ?: 'About Me') ?></h1>
                        <p class="console-page-desc">Background, academic pathway, technical stack, leadership roles, and verified credentials.</p>
                    </div>
                    <div class="console-page-actions">
                        <a href="<?= url('contact#inquiry') ?>" class="btn btn-primary" style="text-decoration: none;">Get in touch</a>
                        <a href="<?= url('journal/ai-manifesto') ?>" class="btn btn-outline" style="text-decoration: none;">AI Principles</a>
                    </div>
                </header>

                <!-- Clean Underline Tab Navigation -->
                <div class="subnav-tabs" role="tablist" aria-label="About sections">
                    <a href="#biography" class="subnav-btn section-anchor-link active" data-target-section="biography" role="tab">Biography</a>
                    <a href="#education" class="subnav-btn section-anchor-link" data-target-section="education" role="tab">Education</a>
                    <a href="#skills" class="subnav-btn section-anchor-link" data-target-section="skills" role="tab">Technical Skills</a>
                    <a href="#experience" class="subnav-btn section-anchor-link" data-target-section="experience" role="tab">Experience &amp; Leadership</a>
                    <a href="#certifications" class="subnav-btn section-anchor-link" data-target-section="certifications" role="tab">Credentials &amp; Honors</a>
                </div>

                <!-- 1. BIOGRAPHY (Non-Card Editorial Flow + Framed Portrait Card) -->
                <section id="biography" class="content-section console-bio-split" data-section-name="Biography">
                    <div>
                        <h2 class="console-section-title" style="font-size: 1.35rem; margin-bottom: 12px;">
                            <?= e($profile['tagline'] ?: 'Curious mind passionate about systems, code, and hardware.') ?>
                        </h2>
                        <div class="console-prose">
                            <?php if (!empty($profile['bio_full'])): ?>
                                <?= nl2br(e($profile['bio_full'])) ?>
                            <?php else: ?>
                                <p>I’m a Computer Science student interested in software development, IT infrastructure, networking, systems administration, and emerging technologies.</p>
                                <p style="margin-top: 12px;">I enjoy turning ideas into functional projects and experimenting with both modern virtualized infrastructure and legacy hardware platforms.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <figure class="console-portrait-frame" style="margin: 0;">
                        <img src="<?= asset($profile['avatar_url'] ?: 'images/me_2.png') ?>" alt="<?= e($profile['full_name']) ?>" loading="lazy" decoding="async">
                        <figcaption class="console-portrait-caption">
                            <span>x64emkei</span>
                            <span><?= e($profile['location'] ?? 'Laguna, PH') ?></span>
                        </figcaption>
                    </figure>
                </section>

                <!-- 2. EDUCATION (Non-Card Hairline Timeline Rows) -->
                <section id="education" class="content-section console-section" data-section-name="Education">
                    <div class="console-section-head">
                        <div>
                            <h2 class="console-section-title">Education</h2>
                            <p class="console-section-sub">Academic background in Computer Science and STEM foundations.</p>
                        </div>
                        <span class="console-count-pill"><?= count($education ?? []) ?: 2 ?> records</span>
                    </div>

                    <div class="console-list">
                        <?php if (empty($education)): ?>
                            <div class="console-row">
                                <div>
                                    <div class="console-row-title">Bachelor of Science in Computer Science</div>
                                    <div class="console-row-sub">Laguna College of Business and Arts</div>
                                </div>
                                <div class="console-row-sub">Undergraduate</div>
                                <div class="console-row-meta">In Progress</div>
                            </div>
                            <div class="console-row">
                                <div>
                                    <div class="console-row-title">Science, Technology, Engineering &amp; Mathematics (STEM)</div>
                                    <div class="console-row-sub">St. Vincent College of Cabuyao</div>
                                </div>
                                <div class="console-row-sub">Senior High School</div>
                                <div class="console-row-meta">Completed</div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($education as $edu):
                                $eduPeriod = trim((string)($edu['period'] ?? (($edu['period_start'] ?? '') . (!empty($edu['period_end']) ? ' – ' . $edu['period_end'] : ''))));
                            ?>
                            <div class="console-row">
                                <div>
                                    <div class="console-row-title"><?= e($edu['degree']) ?></div>
                                    <div class="console-row-sub"><?= e($edu['institution']) ?></div>
                                    <?php if (!empty($edu['description'])): ?>
                                        <div class="console-row-sub" style="color: var(--text-muted);"><?= nl2br(e($edu['description'])) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="console-row-sub"><?= e($edu['field_of_study'] ?? 'Academic Track') ?></div>
                                <div class="console-row-meta"><?= e($eduPeriod) ?></div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- 3. TECHNICAL SKILLS (Non-Card Open Directory Grid) -->
                <section id="skills" class="content-section console-section" data-section-name="Skills">
                    <div class="console-section-head">
                        <div>
                            <h2 class="console-section-title">Technical Skills &amp; Tooling</h2>
                            <p class="console-section-sub">Languages, infrastructure platforms, and operational tooling used across projects and homelabs.</p>
                        </div>
                        <span class="console-count-pill"><span class="status-dot"></span>Active Stack</span>
                    </div>

                    <div class="console-skills-grid">
                        <?php if (empty($skillsGrouped)): ?>
                            <div>
                                <h3 class="console-skill-group-title">Programming &amp; Scripting</h3>
                                <div class="skills-badge-list">
                                    <span class="skill-badge">HTML5</span>
                                    <span class="skill-badge">CSS3 / Grid</span>
                                    <span class="skill-badge">JavaScript (ES6+)</span>
                                    <span class="skill-badge">PHP 8.2+</span>
                                    <span class="skill-badge">Python</span>
                                    <span class="skill-badge">C++</span>
                                    <span class="skill-badge">MySQL / MariaDB</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="console-skill-group-title">Systems &amp; Virtualization</h3>
                                <div class="skills-badge-list">
                                    <span class="skill-badge">Debian / Ubuntu Linux</span>
                                    <span class="skill-badge">Proxmox VE</span>
                                    <span class="skill-badge">Docker Containers</span>
                                    <span class="skill-badge">Tailscale Mesh</span>
                                    <span class="skill-badge">DNS &amp; Routing</span>
                                    <span class="skill-badge">Hardware Diagnostics</span>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($skillsGrouped as $category => $skillList): ?>
                            <div>
                                <h3 class="console-skill-group-title"><?= e($category) ?></h3>
                                <div class="skills-badge-list">
                                    <?php foreach ($skillList as $sk): ?>
                                        <span class="skill-badge"><?= e($sk['name']) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- 4. EXPERIENCE & LEADERSHIP (Non-Card Hairline Rows) -->
                <section id="experience" class="content-section console-section" data-section-name="Experience and Affiliations">
                    <div class="console-section-head">
                        <div>
                            <h2 class="console-section-title">Experience, Leadership &amp; Affiliations</h2>
                            <p class="console-section-sub">Organizational roles, student leadership, and engineering memberships.</p>
                        </div>
                        <span class="console-count-pill"><?= count($experiences ?? []) ?: 4 ?> roles</span>
                    </div>

                    <div class="console-list">
                        <?php if (empty($experiences)): ?>
                            <div class="console-row console-row-2col">
                                <div>
                                    <div class="console-row-title">Alliance of Computer Engineering and Computer Science Students</div>
                                    <div class="console-row-sub">Academic Organization, Secretary</div>
                                </div>
                                <div class="console-row-meta">Active</div>
                            </div>
                            <div class="console-row console-row-2col">
                                <div>
                                    <div class="console-row-title">National Youth Movement for the West Philippine Sea</div>
                                    <div class="console-row-sub">Laguna Chapter Chairperson</div>
                                </div>
                                <div class="console-row-meta">Leadership</div>
                            </div>
                            <div class="console-row console-row-2col">
                                <div>
                                    <div class="console-row-title">FPJ Youth</div>
                                    <div class="console-row-sub">Director for Communications and Publications</div>
                                </div>
                                <div class="console-row-meta">Leadership</div>
                            </div>
                            <div class="console-row console-row-2col">
                                <div>
                                    <div class="console-row-title">International Association of Engineers (IAENG)</div>
                                    <div class="console-row-sub">Professional Organization Member</div>
                                </div>
                                <div class="console-row-meta">Member</div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($experiences as $exp):
                                $expOrg = trim((string)($exp['organization'] ?? $exp['company'] ?? ''));
                                $expRole = trim((string)($exp['title'] ?? $exp['role_title'] ?? $exp['position'] ?? ''));
                                $expPeriod = trim((string)($exp['period'] ?? (($exp['period_start'] ?? '') . (!empty($exp['period_end']) ? ' – ' . $exp['period_end'] : (!empty($exp['period_start']) ? ' – Present' : '')))));
                                $expDesc = trim((string)($exp['description'] ?? ''));
                            ?>
                            <div class="console-row">
                                <div>
                                    <div class="console-row-title"><?= e($expOrg ?: $expRole) ?></div>
                                    <?php if ($expOrg !== '' && $expRole !== ''): ?>
                                        <div class="console-row-sub" style="color: var(--orange); font-weight: 500;"><?= e($expRole) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="console-row-sub"><?= e($expDesc) ?></div>
                                <div class="console-row-meta"><?= e($expPeriod) ?></div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- 5. CERTIFICATIONS (Purposeful Cards) & HONORS (Non-Card Rows) -->
                <section id="certifications" class="content-section console-section" data-section-name="Certifications and Achievements">
                    <div class="console-section-head">
                        <div>
                            <h2 class="console-section-title">Certifications &amp; Credentials</h2>
                            <p class="console-section-sub">Verified professional certifications and academic honors.</p>
                        </div>
                        <span class="console-count-pill"><span class="status-dot"></span>Verified</span>
                    </div>

                    <div class="console-cards-2">
                        <?php if (empty($certifications)): ?>
                            <div class="console-card">
                                <div class="console-row-title">Certified Six Sigma White Belt</div>
                                <div class="console-row-sub">Continuous Quality Improvement &amp; Process Optimization</div>
                            </div>
                            <div class="console-card">
                                <div class="console-row-title">EF SET English Certificate &mdash; C1 Advanced</div>
                                <div class="console-row-sub">Proficient Professional Technical Communication</div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($certifications as $cert):
                                $certDesc = trim((string)($cert['credential_summary'] ?? $cert['description'] ?? ''));
                                $certDate = trim((string)($cert['issue_date'] ?? ''));
                            ?>
                            <div class="console-card">
                                <div style="display: flex; justify-content: space-between; align-items: baseline; gap: 10px;">
                                    <div class="console-row-title"><?= e($cert['title']) ?></div>
                                    <?php if ($certDate !== ''): ?>
                                        <span class="console-row-meta"><?= e($certDate) ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($cert['issuer'])): ?>
                                    <div class="console-row-sub" style="color: var(--orange); font-weight: 500;"><?= e($cert['issuer']) ?></div>
                                <?php endif; ?>
                                <?php if ($certDesc !== ''): ?>
                                    <div class="console-row-sub"><?= e($certDesc) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($cert['credential_url'])): ?>
                                    <div style="margin-top: 10px;">
                                        <a href="<?= e($cert['credential_url']) ?>" target="_blank" rel="noopener noreferrer" class="console-row-link">Verify credential &nearr;</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($achievements)): ?>
                    <div style="margin-top: 32px;">
                        <h3 class="console-section-title" style="font-size: 1rem; margin-bottom: 12px;">Honors &amp; Academic Recognition</h3>
                        <div class="console-list">
                            <?php foreach ($achievements as $ach):
                                $achDate = trim((string)($ach['award_date'] ?? $ach['year'] ?? ''));
                            ?>
                            <div class="console-row console-row-2col">
                                <div>
                                    <div class="console-row-title"><?= e($ach['title']) ?></div>
                                    <div class="console-row-sub"><?= e($ach['description']) ?></div>
                                </div>
                                <?php if ($achDate !== ''): ?>
                                    <div class="console-row-meta"><?= e($achDate) ?></div>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </section>
            </div>
        </div>
        <?php require __DIR__ . '/partials/footer.php'; ?>
    </main>

    <script src="<?= asset('script.js') ?>"></script>
</body>
</html>
