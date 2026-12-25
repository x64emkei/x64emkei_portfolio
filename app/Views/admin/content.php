<header class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Content Hub</h1>
        <p class="admin-page-subtitle">Direct access to every portfolio section, publishing archive, and public route editor.</p>
    </div>
    <div class="admin-page-actions">
        <a href="<?= e(url('admin/projects/create')) ?>" class="btn-admin btn-admin-primary">+ New project</a>
        <a href="<?= e(url('admin/articles/create')) ?>" class="btn-admin btn-admin-outline">+ New article</a>
    </div>
</header>

<!-- NON-CARD: Clean Hairline Directory Grouped by Public Route -->
<section class="admin-section">
    <div class="admin-section-head">
        <h2 class="admin-section-title">About &amp; Dossier</h2>
        <a href="<?= e(url('/about')) ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin-outline btn-admin-sm">View public &nearr;</a>
    </div>
    <div class="admin-directory-list">
        <a href="<?= e(url('admin/profile')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Biography &amp; Profile</div><div class="admin-directory-route">/about#biography</div></div>
            <div class="admin-directory-desc">Bio narrative, headline title, availability, and avatar</div>
            <span class="admin-count-pill">Edit &rarr;</span>
        </a>
        <a href="<?= e(url('admin/education')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Education</div><div class="admin-directory-route">/about#education</div></div>
            <div class="admin-directory-desc">Degrees, institutions, timelines, and academic honors</div>
            <span class="admin-count-pill"><?= (int)($counts['education'] ?? 0) ?> records</span>
        </a>
        <a href="<?= e(url('admin/skills')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Skills Matrix</div><div class="admin-directory-route">/about#skills</div></div>
            <div class="admin-directory-desc">Languages, frameworks, infrastructure, and proficiency levels</div>
            <span class="admin-count-pill"><?= (int)($counts['skills'] ?? 0) ?> skills</span>
        </a>
        <a href="<?= e(url('admin/experience')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Experience &amp; Leadership</div><div class="admin-directory-route">/about#experience</div></div>
            <div class="admin-directory-desc">Roles, organizations, and community affiliations</div>
            <span class="admin-count-pill"><?= (int)($counts['experience'] ?? 0) ?> roles</span>
        </a>
        <a href="<?= e(url('admin/certifications')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Certifications</div><div class="admin-directory-route">/about#certifications</div></div>
            <div class="admin-directory-desc">Verified technical credentials and issuing bodies</div>
            <span class="admin-count-pill"><?= (int)($counts['certifications'] ?? 0) ?> certs</span>
        </a>
        <a href="<?= e(url('admin/achievements')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Honors &amp; Achievements</div><div class="admin-directory-route">/about#certifications</div></div>
            <div class="admin-directory-desc">Academic distinctions, competitions, and recognitions</div>
            <span class="admin-count-pill"><?= (int)($counts['achievements'] ?? 0) ?> awards</span>
        </a>
    </div>
</section>

<section class="admin-section">
    <div class="admin-section-head">
        <h2 class="admin-section-title">Work, Services &amp; Hardware Lab</h2>
        <a href="<?= e(url('/work')) ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin-outline btn-admin-sm">View public &nearr;</a>
    </div>
    <div class="admin-directory-list">
        <a href="<?= e(url('admin/projects')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Projects Matrix</div><div class="admin-directory-route">/work#portfolio</div></div>
            <div class="admin-directory-desc">Repositories, live URLs, benchmarks, and featured builds</div>
            <span class="admin-count-pill"><?= (int)($counts['projects'] ?? 0) ?> projects</span>
        </a>
        <a href="<?= e(url('admin/services')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Engineering Services</div><div class="admin-directory-route">/work#services</div></div>
            <div class="admin-directory-desc">Consulting, systems engineering, and web architecture</div>
            <span class="admin-count-pill"><?= (int)($counts['services'] ?? 0) ?> services</span>
        </a>
        <a href="<?= e(url('admin/hardware')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Hardware Archive</div><div class="admin-directory-route">/work#hardware</div></div>
            <div class="admin-directory-desc">Vintage computing systems, restoration logs, and homelab nodes</div>
            <span class="admin-count-pill"><?= (int)($counts['hardware'] ?? 0) ?> devices</span>
        </a>
    </div>
</section>

<section class="admin-section">
    <div class="admin-section-head">
        <h2 class="admin-section-title">Journal, Contact &amp; Site Structure</h2>
        <a href="<?= e(url('/journal')) ?>" target="_blank" rel="noopener noreferrer" class="btn-admin btn-admin-outline btn-admin-sm">View journal &nearr;</a>
    </div>
    <div class="admin-directory-list">
        <a href="<?= e(url('admin/articles')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Journal Articles</div><div class="admin-directory-route">/journal</div></div>
            <div class="admin-directory-desc">Create, edit, categorize, and publish Markdown posts</div>
            <span class="admin-count-pill"><?= (int)($counts['articles'] ?? 0) ?> articles</span>
        </a>
        <a href="<?= e(url('admin/messages')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Inbox Messages</div><div class="admin-directory-route">/contact#inquiry</div></div>
            <div class="admin-directory-desc">Review, mark read, and manage incoming inquiries</div>
            <span class="admin-count-pill"><?= (int)($counts['messages'] ?? 0) ?> messages</span>
        </a>
        <a href="<?= e(url('admin/social')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Social Links</div><div class="admin-directory-route">/contact#social</div></div>
            <div class="admin-directory-desc">GitHub, LinkedIn, ACM, and direct communication links</div>
            <span class="admin-count-pill"><?= (int)($counts['social'] ?? 0) ?> links</span>
        </a>
        <a href="<?= e(url('admin/sections')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Home Sections</div><div class="admin-directory-route">/</div></div>
            <div class="admin-directory-desc">Configure homepage section order, visibility, and titles</div>
            <span class="admin-count-pill"><?= (int)($counts['sections'] ?? 0) ?> sections</span>
        </a>
        <a href="<?= e(url('admin/settings/navigation')) ?>" class="admin-directory-row">
            <div><div class="admin-directory-title">Navigation Tree</div><div class="admin-directory-route">/admin/settings/navigation</div></div>
            <div class="admin-directory-desc">Customize main navigation categories and child links</div>
            <span class="admin-count-pill">Configure &rarr;</span>
        </a>
    </div>
</section>
