<?php
$nextTarget = (string)($next ?? 'admin/dashboard');
$metaTitle = $meta['title'] ?? 'x64emkei | Administration';
$dbHealth = is_array($dbHealth ?? null) ? $dbHealth : [
    'db_active' => false,
    'schema_valid' => false,
    'accepting_users' => false,
    'db_state' => 'inactive',
    'auth_state' => 'unavailable',
    'notice' => 'Database status could not be determined.',
];
$dbActive = !empty($dbHealth['db_active']);
$schemaValid = !empty($dbHealth['schema_valid']);
$acceptingUsers = !empty($dbHealth['accepting_users']);
$dbLabel = ($dbActive && $schemaValid)
    ? 'Active & Valid'
    : ($dbActive ? 'Schema Invalid' : 'Inactive / Unreachable');
$dbColor = ($dbActive && $schemaValid) ? 'var(--admin-green, #22c55e)' : 'var(--admin-primary, #dc1835)';
$authLabel = $acceptingUsers
    ? 'Accepting Sign-In'
    : ($dbActive && $schemaValid ? 'Not Accepting Users' : 'Unavailable');
$authColor = $acceptingUsers
    ? 'var(--admin-green, #22c55e)'
    : (($dbActive && $schemaValid) ? 'var(--admin-amber, #f59e0b)' : 'var(--admin-primary, #dc1835)');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($metaTitle) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Outfit:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('admin.css') ?>">
</head>
<body class="admin-auth-body">
    <main class="admin-auth-shell" role="main">
        <section class="admin-auth-aside" aria-label="Administration Info">
            <div>
                <div class="admin-telemetry-badge">
                    <span class="admin-dot" style="background:<?= $acceptingUsers ? 'var(--admin-green, #22c55e)' : 'var(--admin-primary, #dc1835)' ?>;"></span>
                    <span>OWNER ACCESS ONLY</span>
                </div>
                <div class="admin-auth-brand">x64emkei</div>
                <p class="admin-auth-copy">
                    Unified administration for pages, portfolio content, Journal, media assets, and publication announcements.
                </p>
            </div>
            <div class="admin-auth-specs">
                <div class="admin-auth-spec-row">
                    <span>DATABASE</span>
                    <span class="admin-auth-spec-val" style="color:<?= $dbColor ?>;"><?= e($dbLabel) ?></span>
                </div>
                <div class="admin-auth-spec-row">
                    <span>USER SIGN-IN</span>
                    <span class="admin-auth-spec-val" style="color:<?= $authColor ?>;"><?= e($authLabel) ?></span>
                </div>
                <div class="admin-auth-spec-row">
                    <span>PROTECTION</span>
                    <span class="admin-auth-spec-val">CSRF + Rate Limit</span>
                </div>
            </div>
        </section>

        <section class="admin-auth-panel" aria-label="Administrator Sign In">
            <div class="admin-page-eyebrow">Administration</div>
            <h1>Sign In</h1>
            <p class="auth-sub">Enter your owner credentials to manage x64emkei.</p>

            <?php if (!$acceptingUsers && !empty($dbHealth['notice'])): ?>
                <div class="admin-alert admin-alert-error" role="alert"><?= e((string)$dbHealth['notice']) ?></div>
            <?php endif; ?>
            <?php if (has_flash('error')): ?>
                <div class="admin-alert admin-alert-error" role="alert"><?= e(flash('error')) ?></div>
            <?php endif; ?>
            <?php if (has_flash('info')): ?>
                <div class="admin-alert admin-alert-success" role="status"><?= e(flash('info')) ?></div>
            <?php endif; ?>

            <form action="<?= e(url('admin/login')) ?>" method="POST" autocomplete="off">
                <?= csrf_field() ?>
                <input type="hidden" name="next" value="<?= e('/' . ltrim($nextTarget, '/')) ?>">
                <div class="form-group">
                    <label class="form-label" for="username">Username or Email</label>
                    <input type="text" id="username" name="username" class="form-control" required autofocus <?= $acceptingUsers ? '' : 'disabled' ?>>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required <?= $acceptingUsers ? '' : 'disabled' ?>>
                </div>
                <button type="submit" class="admin-auth-submit" <?= $acceptingUsers ? '' : 'disabled' ?>>
                    <?= $acceptingUsers ? 'Sign In &rarr;' : 'Sign In Unavailable' ?>
                </button>
            </form>

            <div class="admin-auth-back">
                <a href="<?= e(url('/')) ?>">&larr; Return to x64emkei</a>
            </div>
        </section>
    </main>
</body>
</html>
