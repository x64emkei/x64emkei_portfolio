<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Content Management</div>
        <h1 class="admin-page-title">Content Hub</h1>
        <p class="admin-page-subtitle">Manage reusable website records once and display them across Home, About, Work, and Contact.</p>
    </div>
</header>

<div class="admin-kpi-grid">
    <a href="<?= e(url('admin/projects')) ?>" class="admin-kpi-card"><div class="admin-kpi-top"><span class="admin-kpi-label">Projects</span><span class="admin-kpi-arrow">&rarr;</span></div><div class="admin-kpi-value"><?= (int)($counts['projects'] ?? 0) ?></div><div class="admin-kpi-meta">Work &amp; Featured Home</div></a>
    <a href="<?= e(url('admin/profile')) ?>" class="admin-kpi-card"><div class="admin-kpi-top"><span class="admin-kpi-label">Personal Info</span><span class="admin-kpi-arrow">&rarr;</span></div><div class="admin-kpi-value"><?= (int)($counts['profile'] ?? 0) ?></div><div class="admin-kpi-meta">Name, bio, avatar, contact</div></a>
    <a href="<?= e(url('admin/education')) ?>" class="admin-kpi-card"><div class="admin-kpi-top"><span class="admin-kpi-label">Education</span><span class="admin-kpi-arrow">&rarr;</span></div><div class="admin-kpi-value"><?= (int)($counts['education'] ?? 0) ?></div><div class="admin-kpi-meta">Academic timeline</div></a>
    <a href="<?= e(url('admin/skills')) ?>" class="admin-kpi-card"><div class="admin-kpi-top"><span class="admin-kpi-label">Skills</span><span class="admin-kpi-arrow">&rarr;</span></div><div class="admin-kpi-value"><?= (int)($counts['skills'] ?? 0) ?></div><div class="admin-kpi-meta">Technical competencies</div></a>
    <a href="<?= e(url('admin/experience')) ?>" class="admin-kpi-card"><div class="admin-kpi-top"><span class="admin-kpi-label">Experience</span><span class="admin-kpi-arrow">&rarr;</span></div><div class="admin-kpi-value"><?= (int)($counts['experience'] ?? 0) ?></div><div class="admin-kpi-meta">Roles &amp; leadership</div></a>
    <a href="<?= e(url('admin/certifications')) ?>" class="admin-kpi-card"><div class="admin-kpi-top"><span class="admin-kpi-label">Certifications</span><span class="admin-kpi-arrow">&rarr;</span></div><div class="admin-kpi-value"><?= (int)($counts['certifications'] ?? 0) ?></div><div class="admin-kpi-meta">Verified credentials</div></a>
    <a href="<?= e(url('admin/achievements')) ?>" class="admin-kpi-card"><div class="admin-kpi-top"><span class="admin-kpi-label">Achievements</span><span class="admin-kpi-arrow">&rarr;</span></div><div class="admin-kpi-value"><?= (int)($counts['achievements'] ?? 0) ?></div><div class="admin-kpi-meta">Honors &amp; awards</div></a>
    <a href="<?= e(url('admin/blocks')) ?>" class="admin-kpi-card"><div class="admin-kpi-top"><span class="admin-kpi-label">Reusable Content</span><span class="admin-kpi-arrow">&rarr;</span></div><div class="admin-kpi-value"><?= (int)($counts['blocks'] ?? 0) ?></div><div class="admin-kpi-meta">Shared page blocks</div></a>
    <a href="<?= e(url('admin/tech-stack')) ?>" class="admin-kpi-card"><div class="admin-kpi-top"><span class="admin-kpi-label">Technology Stack</span><span class="admin-kpi-arrow">&rarr;</span></div><div class="admin-kpi-value"><?= (int)($counts['tech_stack'] ?? 0) ?></div><div class="admin-kpi-meta">Built With &amp; credits</div></a>
    <a href="<?= e(url('admin/social')) ?>" class="admin-kpi-card"><div class="admin-kpi-top"><span class="admin-kpi-label">Social Links</span><span class="admin-kpi-arrow">&rarr;</span></div><div class="admin-kpi-value"><?= (int)($counts['social'] ?? 0) ?></div><div class="admin-kpi-meta">Footer &amp; Contact profiles</div></a>
</div>
