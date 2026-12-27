<?php
$projectImage = trim((string)($project['media_file_path'] ?? $project['featured_image'] ?? ''));
$projectDescription = (string)($project['description'] ?? $project['tagline'] ?? '');
$projectFeatures = json_decode((string)($project['features_json'] ?? '[]'), true);
$projectTechnologies = json_decode((string)($project['technologies_json'] ?? '[]'), true);
$projectFeatures = is_array($projectFeatures) ? array_values(array_filter(array_map('strval', $projectFeatures))) : [];
$projectTechnologies = is_array($projectTechnologies) ? array_values(array_filter(array_map('strval', $projectTechnologies))) : [];
$catLabel = \App\Models\Project::CATEGORIES[$project['category'] ?? ''] ?? ucwords(str_replace('-', ' ', (string)($project['category'] ?? 'Project')));
$externalUrl = trim((string)($project['external_url'] ?? ''));
?>
<header class="console-page-header">
    <div class="console-page-header-copy">
        <nav class="console-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('/')) ?>">Home</a>
            <span>/</span>
            <a href="<?= e(url('work')) ?>">Work</a>
            <span>/</span>
            <span class="current"><?= e($project['title']) ?></span>
        </nav>
        <h1 class="console-page-title"><?= e($project['title']) ?></h1>
        <?php if (!empty($project['tagline'])): ?>
            <p class="console-page-desc"><?= e($project['tagline']) ?></p>
        <?php endif; ?>
    </div>
    <div class="console-page-actions">
        <a href="<?= e(url('work')) ?>" class="btn btn-outline btn-sm">&larr; Back to Work</a>
    </div>
</header>

<article class="project-detail-layout">
    <div class="project-detail-main">
        <?php if ($projectImage !== ''): ?>
            <figure class="prose-figure project-detail-image">
                <img src="<?= e(preg_match('#^https?://#i', $projectImage) ? $projectImage : asset($projectImage)) ?>" alt="<?= e($project['title']) ?>" loading="eager" decoding="async">
            </figure>
        <?php endif; ?>

        <section class="dyn-section">
            <h2 class="console-section-title">Overview</h2>
            <div class="prose-content">
                <?= \App\Services\MarkdownRenderer::render($projectDescription) ?>
            </div>
        </section>

        <?php if (!empty($projectFeatures)): ?>
            <section class="dyn-section">
                <h2 class="console-section-title">Key Highlights</h2>
                <ul class="project-features-list">
                    <?php foreach ($projectFeatures as $feature): ?>
                        <li><?= e($feature) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
    </div>

    <aside class="project-detail-aside">
        <div class="console-card project-meta-card">
            <h2 class="project-meta-heading">Project Details</h2>
            <dl class="project-meta-list">
                <div>
                    <dt>Category</dt>
                    <dd><?= e($catLabel) ?></dd>
                </div>
                <?php if (!empty($project['operational_status'])): ?>
                <div>
                    <dt>Status</dt>
                    <dd class="dyn-status-text"><?= e($project['operational_status']) ?></dd>
                </div>
                <?php endif; ?>
                <?php if (!empty($project['environment'])): ?>
                <div>
                    <dt>Environment</dt>
                    <dd><?= e($project['environment']) ?></dd>
                </div>
                <?php endif; ?>
                <?php if (!empty($project['performance_metric'])): ?>
                <div>
                    <dt>Metric</dt>
                    <dd><?= e($project['performance_metric']) ?></dd>
                </div>
                <?php endif; ?>
            </dl>

            <?php if (!empty($projectTechnologies)): ?>
                <div class="project-meta-block">
                    <h3 class="project-meta-subheading">Technologies</h3>
                    <div class="skills-badge-list">
                        <?php foreach ($projectTechnologies as $tag): ?>
                            <span class="skill-badge"><?= e($tag) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($project['demo_url']) || !empty($project['github_url']) || $externalUrl !== ''): ?>
                <div class="project-meta-links">
                    <?php if (!empty($project['demo_url'])): ?>
                        <a href="<?= e($project['demo_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Live Demo &nearr;</a>
                    <?php endif; ?>
                    <?php if (!empty($project['github_url'])): ?>
                        <a href="<?= e($project['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline">Repository &nearr;</a>
                    <?php endif; ?>
                    <?php if ($externalUrl !== ''): ?>
                        <a href="<?= e($externalUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline">External Link &nearr;</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </aside>
</article>
