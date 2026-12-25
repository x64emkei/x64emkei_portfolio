<?php
$activeSub = $activeSub ?? 'portfolio';
$secHelper = new \App\Renderers\SectionRenderer($sections ?? []);
$secPortfolio = $secHelper->getSection('projects');
$secServices = $secHelper->getSection('services');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work, Services &amp; Technical Laboratory // <?= e($profile['full_name'] ?? 'Michael Benedict Ordenes') ?></title>
    <?php $seoTitle = 'Work & Technical Catalog // ' . ($profile['full_name'] ?? 'Michael Benedict Ordenes'); $seoDesc = 'Software projects, engineering services, technical laboratory experiments, and hardware archive.'; require __DIR__ . '/partials/seo_head.php'; ?>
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
                            <a href="<?= url('work') ?>">Work</a>
                            <span>/</span>
                            <span class="current" id="breadcrumbActiveSection">Projects &amp; Services</span>
                        </nav>
                        <h1 class="console-page-title"><?= e($secPortfolio['title'] ?: 'Work & Technical Catalog') ?></h1>
                        <p class="console-page-desc">Software engineering builds, infrastructure services, virtualized lab systems, and preserved hardware.</p>
                    </div>
                    <div class="console-page-actions">
                        <a href="<?= url('contact#inquiry') ?>" class="btn btn-primary" style="text-decoration: none;">Start a conversation</a>
                    </div>
                </header>

                <!-- Clean Underline Tab Navigation -->
                <div class="subnav-tabs" role="tablist" aria-label="Work sections">
                    <a href="#portfolio" class="subnav-btn section-anchor-link active" data-target-section="portfolio" role="tab">Portfolio &amp; Projects</a>
                    <a href="#services" class="subnav-btn section-anchor-link" data-target-section="services" role="tab">Services</a>
                    <a href="#laboratory" class="subnav-btn section-anchor-link" data-target-section="laboratory" role="tab">Technical Lab</a>
                    <a href="#hardware" class="subnav-btn section-anchor-link" data-target-section="hardware" role="tab">Hardware Archive</a>
                </div>

                <!-- 1. PORTFOLIO & PROJECTS (Purposeful Cards) -->
                <section id="portfolio" class="content-section console-section" data-section-name="Portfolio and Projects">
                    <div class="console-section-head">
                        <div>
                            <h2 class="console-section-title"><?= e($secPortfolio['title'] ?: 'Software Projects') ?></h2>
                            <p class="console-section-sub">Selected software systems, architecture experiments, and production repositories.</p>
                        </div>
                        <span class="console-count-pill"><?= count($projects ?? []) ?> projects</span>
                    </div>

                    <?php if (empty($projects)): ?>
                        <div class="console-card" style="padding: 28px;">
                            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;">
                                <div>
                                    <span class="console-count-pill" style="margin-bottom: 10px;">Status: Staging</span>
                                    <h3 class="console-section-title" style="font-size: 1.05rem; margin-bottom: 6px;">Project dossiers are being prepared for release</h3>
                                    <p class="console-section-sub" style="margin: 0;">Source code repositories and architecture writeups are being packaged. Explore the Services, Technical Lab, and Hardware Archive below.</p>
                                </div>
                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                    <a href="#services" class="btn btn-outline btn-sm section-anchor-link" data-target-section="services" style="text-decoration: none;">Services &darr;</a>
                                    <a href="#hardware" class="btn btn-outline btn-sm section-anchor-link" data-target-section="hardware" style="text-decoration: none;">Hardware Archive &darr;</a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="console-cards-3">
                            <?php foreach ($projects as $proj): ?>
                            <article class="console-card" style="display: flex; flex-direction: column; justify-content: space-between; gap: 12px;">
                                <div>
                                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 10px;">
                                        <span class="console-count-pill"><?= e($proj['category'] ?? 'Software') ?></span>
                                        <span class="console-row-meta" style="color: var(--emerald);">&bull; <?= e($proj['operational_status'] ?? 'Active') ?></span>
                                    </div>
                                    <h3 class="console-row-title" style="font-size: 1rem;">
                                        <a href="<?= url('project/' . $proj['slug']) ?>"><?= e($proj['title']) ?></a>
                                    </h3>
                                    <p class="console-row-sub"><?= e($proj['tagline']) ?></p>
                                </div>
                                <div style="padding-top: 10px; border-top: 1px solid var(--border);">
                                    <a href="<?= url('project/' . $proj['slug']) ?>" class="console-row-link">View project &rarr;</a>
                                </div>
                            </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- 2. SERVICES & SPECIALTIES (Non-Card 2-Column Hairline Index) -->
                <section id="services" class="content-section console-section" data-section-name="Services">
                    <div class="console-section-head">
                        <div>
                            <h2 class="console-section-title"><?= e($secServices['title'] ?: 'Services & Specialties') ?></h2>
                            <p class="console-section-sub">Core engineering, Linux infrastructure, virtualization, and hardware capabilities.</p>
                        </div>
                        <span class="console-count-pill"><?= count($services ?? []) ?: 5 ?> disciplines</span>
                    </div>

                    <div class="console-services-list">
                        <?php
                        $serviceIcons = [
                            '<polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline>',
                            '<rect x="2" y="2" width="20" height="8" rx="2"></rect><rect x="2" y="14" width="20" height="8" rx="2"></rect><line x1="6" y1="6" x2="6.01" y2="6"></line><line x1="6" y1="18" x2="6.01" y2="18"></line>',
                            '<path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>',
                            '<rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/>',
                            '<circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline>',
                        ];
                        if (!empty($services)):
                            foreach ($services as $idx => $svc):
                                $iconSvg = $serviceIcons[$idx % count($serviceIcons)];
                                $caps = is_array($svc['capabilities_json'] ?? null)
                                    ? $svc['capabilities_json']
                                    : (json_decode((string)($svc['capabilities_json'] ?? '[]'), true) ?: []);
                        ?>
                            <div class="console-service-item">
                                <div class="console-service-top">
                                    <span class="console-service-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><?= $iconSvg ?></svg>
                                    </span>
                                    <h3 class="console-service-name"><?= e($svc['title']) ?></h3>
                                </div>
                                <p class="console-service-desc"><?= nl2br(e($svc['description'])) ?></p>
                                <?php if (!empty($caps)): ?>
                                    <ul class="console-service-bullets">
                                        <?php foreach ($caps as $cap): ?>
                                            <li><?= e((string)$cap) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php elseif (!empty($svc['features']) || !empty($svc['tagline'])): ?>
                                    <ul class="console-service-bullets">
                                        <li><?= e($svc['features'] ?: $svc['tagline']) ?></li>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; else: ?>
                            <div class="console-service-item">
                                <div class="console-service-top">
                                    <span class="console-service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><?= $serviceIcons[0] ?></svg></span>
                                    <h3 class="console-service-name">Modern Web &amp; Systems Engineering</h3>
                                </div>
                                <p class="console-service-desc">Building performant, responsive web applications and backend systems using PHP 8.2+, clean HTML5/CSS3, and vanilla JavaScript.</p>
                                <ul class="console-service-bullets"><li>Custom CMS &amp; REST APIs</li><li>WCAG 2.2 AA UI</li><li>Defensive Security</li></ul>
                            </div>
                            <div class="console-service-item">
                                <div class="console-service-top">
                                    <span class="console-service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><?= $serviceIcons[1] ?></svg></span>
                                    <h3 class="console-service-name">Linux Server &amp; Cloud Infrastructure</h3>
                                </div>
                                <p class="console-service-desc">Debian/Ubuntu server provisioning, SSH hardening, firewall management, automated backups, and service telemetry.</p>
                                <ul class="console-service-bullets"><li>Server Hardening</li><li>UFW &amp; iptables</li><li>Cron Automation</li></ul>
                            </div>
                            <div class="console-service-item">
                                <div class="console-service-top">
                                    <span class="console-service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><?= $serviceIcons[2] ?></svg></span>
                                    <h3 class="console-service-name">Virtualization &amp; Homelab</h3>
                                </div>
                                <p class="console-service-desc">Proxmox VE clustering, Docker &amp; LXC containerization, and zero-trust Tailscale WireGuard mesh deployments.</p>
                                <ul class="console-service-bullets"><li>Proxmox VE</li><li>Docker Stacks</li><li>Tailscale Mesh</li></ul>
                            </div>
                            <div class="console-service-item">
                                <div class="console-service-top">
                                    <span class="console-service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><?= $serviceIcons[3] ?></svg></span>
                                    <h3 class="console-service-name">Hardware Diagnostics &amp; Restoration</h3>
                                </div>
                                <p class="console-service-desc">Component testing, thermal repasting, BIOS recovery, and preservation of vintage computing platforms.</p>
                                <ul class="console-service-bullets"><li>Bench Diagnostics</li><li>Thermal Service</li><li>Retro Restoration</li></ul>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- 3. TECHNICAL LABORATORY (Two Crisp Highlight Cards) -->
                <section id="laboratory" class="content-section console-section" data-section-name="Technical Laboratory">
                    <div class="console-section-head">
                        <div>
                            <h2 class="console-section-title">Technical Laboratory</h2>
                            <p class="console-section-sub">Self-hosted virtualization cluster and zero-trust mesh networking stack.</p>
                        </div>
                        <span class="console-count-pill"><span class="status-dot"></span>Tailscale &bull; Proxmox VE</span>
                    </div>

                    <div class="console-cards-2">
                        <div class="console-card">
                            <span class="console-row-meta" style="color: var(--orange);">HYPERVISOR CLUSTER</span>
                            <h3 class="console-service-name" style="margin: 6px 0 8px;">Virtualized Compute Cluster</h3>
                            <p class="console-service-desc" style="margin-bottom: 14px;">Dedicated homelab hosting containerized staging environments, local databases, and telemetry nodes under isolated VLAN boundaries.</p>
                            <div class="skills-badge-list">
                                <span class="skill-badge">Proxmox VE 8.x</span>
                                <span class="skill-badge">Debian 12</span>
                                <span class="skill-badge">ZFS Mirror</span>
                            </div>
                        </div>

                        <div class="console-card">
                            <span class="console-row-meta" style="color: var(--orange);">ZERO-TRUST NETWORKING</span>
                            <h3 class="console-service-name" style="margin: 6px 0 8px;">Encrypted Tailscale Mesh</h3>
                            <p class="console-service-desc" style="margin-bottom: 14px;">Private WireGuard mesh interconnecting remote terminals, staging containers, and diagnostic workstations with zero exposed public ports.</p>
                            <div class="skills-badge-list">
                                <span class="skill-badge">Tailscale WireGuard</span>
                                <span class="skill-badge">MagicDNS</span>
                                <span class="skill-badge">ACL Rules</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 4. HARDWARE ARCHIVE (Structured Device Cards) -->
                <section id="hardware" class="content-section console-section" data-section-name="Hardware Archive">
                    <div class="console-section-head">
                        <div>
                            <h2 class="console-section-title">Hardware Archive</h2>
                            <p class="console-section-sub">Preserved vintage systems, sleeper builds, and bare-metal lab nodes.</p>
                        </div>
                        <span class="console-count-pill"><span class="status-dot"></span><?= count($hardwareNodes ?? []) ?> devices</span>
                    </div>

                    <div class="retro-machine-grid">
                        <?php if (!empty($hardwareNodes)): ?>
                            <?php foreach ($hardwareNodes as $idx => $node):
                                $hwCode = trim((string)($node['node_id'] ?? '')) ?: ('DEVICE ' . sprintf('%02d', $idx + 1));
                                $hwName = trim((string)($node['title'] ?? $node['name'] ?? 'Hardware Node'));
                                $hwSub = trim((string)($node['subtitle'] ?? $node['architecture'] ?? 'Hardware'));
                                $hwDesc = trim((string)($node['diagnostics_log'] ?? $node['specs'] ?? $node['description'] ?? ''));
                                $hwStatus = trim((string)($node['tag'] ?? $node['operational_status'] ?? 'Operational'));
                                $hwOem = trim((string)($node['oem'] ?? $node['category'] ?? 'Hardware Lab'));
                            ?>
                            <div class="retro-machine-card">
                                <div class="retro-card-top">
                                    <span class="retro-sys-id"><?= e($hwCode) ?></span>
                                    <span class="retro-form-tag"><?= e($hwSub) ?></span>
                                </div>
                                <div class="retro-machine-content">
                                    <div class="retro-machine-name"><?= e($hwName) ?></div>
                                    <?php if ($hwDesc !== ''): ?>
                                        <div class="retro-machine-desc"><?= e($hwDesc) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="retro-status-bar">
                                    <span class="retro-status-active"><span class="retro-status-dot"></span><?= e($hwStatus) ?></span>
                                    <span class="retro-oem-tag"><?= e($hwOem) ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="console-card" style="grid-column: 1 / -1;">
                                <p class="console-section-sub" style="margin: 0;">No hardware devices published yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        </div>
        <?php require __DIR__ . '/partials/footer.php'; ?>
    </main>

    <script src="<?= asset('script.js') ?>"></script>
</body>
</html>
