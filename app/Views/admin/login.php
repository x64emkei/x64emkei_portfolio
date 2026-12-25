<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Login // x64emkei.dev CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Outfit:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('admin.css') ?>">
</head>
<body class="admin-auth-body">
    <main class="admin-auth-shell" role="main">
        <!-- Left Brand & Telemetry Panel -->
        <section class="admin-auth-aside" aria-label="Platform Information">
            <div>
                <div class="admin-telemetry-badge">
                    <span class="admin-dot"></span>
                    <span>SYS.AUTH // RBAC PROTECTED</span>
                </div>
                <div class="admin-auth-brand">x64emkei<span style="color: var(--admin-primary);">.</span>dev CMS</div>
                <p class="admin-auth-copy">
                    Centralized content workspace for managing portfolio projects, hardware lab archives, technical journal articles, and incoming inquiries.
                </p>
            </div>

            <div class="admin-auth-specs">
                <div class="admin-auth-spec-row">
                    <span>ENVIRONMENT</span>
                    <span class="admin-auth-spec-val">PHP <?= PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION ?> // PDO</span>
                </div>
                <div class="admin-auth-spec-row">
                    <span>TIMEZONE</span>
                    <span class="admin-auth-spec-val">Asia/Manila (UTC+8)</span>
                </div>
                <div class="admin-auth-spec-row">
                    <span>PROTECTION</span>
                    <span class="admin-auth-spec-val">CSRF + Rate Limiter</span>
                </div>
            </div>
        </section>

        <!-- Right Login Form Panel -->
        <section class="admin-auth-panel" aria-label="Operator Authentication">
            <div class="admin-page-eyebrow">Admin Portal</div>
            <h1>Sign In to Control Deck</h1>
            <p class="auth-sub">Enter your operator credentials to access the CMS.</p>

            <?php if (has_flash('error')): ?>
                <div class="admin-alert admin-alert-error" role="alert">
                    <span>&#9888;</span>
                    <span><?= e(flash('error')) ?></span>
                </div>
            <?php endif; ?>

            <?php if (has_flash('info')): ?>
                <div class="admin-alert admin-alert-success" role="status">
                    <span>&#8505;</span>
                    <span><?= e(flash('info')) ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= e(url('admin/login')) ?>" method="POST" autocomplete="off">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label" for="username">Username or Email</label>
                    <input type="text" id="username" name="username" class="form-control" required autocomplete="off" autofocus placeholder="operator_id">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required autocomplete="new-password" placeholder="••••••••••••">
                </div>
                <button type="submit" class="admin-auth-submit">Authenticate &rarr;</button>
            </form>

            <div class="admin-auth-back">
                <a href="<?= e(url('/')) ?>">&larr; Return to Public Portfolio</a>
            </div>
        </section>
    </main>
</body>
</html>
