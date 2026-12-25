<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Initial Setup // x64emkei.dev CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Outfit:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('admin.css') ?>">
</head>
<body class="admin-auth-body">
    <main class="admin-auth-shell" role="main" style="border-top-color: var(--admin-green);">
        <!-- Left Setup Telemetry Panel -->
        <section class="admin-auth-aside" aria-label="Setup Overview">
            <div>
                <div class="admin-telemetry-badge">
                    <span class="admin-dot"></span>
                    <span>SYS.INIT // FIRST BOOT</span>
                </div>
                <div class="admin-auth-brand">x64emkei<span style="color: var(--admin-primary);">.</span>dev Setup</div>
                <p class="admin-auth-copy">
                    Provision the initial Super Administrator account for this installation. No default credentials are pre-packaged in production builds.
                </p>
            </div>

            <div class="admin-auth-specs">
                <div class="admin-auth-spec-row">
                    <span>ASSIGNED ROLE</span>
                    <span class="admin-auth-spec-val" style="color: var(--admin-green);">SUPERADMIN</span>
                </div>
                <div class="admin-auth-spec-row">
                    <span>PASSWORD HASH</span>
                    <span class="admin-auth-spec-val">Argon2id / Bcrypt</span>
                </div>
                <div class="admin-auth-spec-row">
                    <span>MIN LENGTH</span>
                    <span class="admin-auth-spec-val">8+ Characters</span>
                </div>
            </div>
        </section>

        <!-- Right Setup Form Panel -->
        <section class="admin-auth-panel" aria-label="Administrator Provisioning">
            <div class="admin-page-eyebrow" style="color: var(--admin-green);">Initial Provisioning</div>
            <h1>Create Primary Administrator</h1>
            <p class="auth-sub">Configure the root operator account to unlock the CMS Control Deck.</p>

            <?php if (has_flash('error')): ?>
                <div class="admin-alert admin-alert-error" role="alert">
                    <span>&#9888;</span>
                    <span><?= e(flash('error')) ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= e(url('admin/setup')) ?>" method="POST" autocomplete="off">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" autocomplete="off" required autofocus placeholder="e.g. x64emkei">
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Notification Email</label>
                    <input type="email" id="email" name="email" class="form-control" autocomplete="off" required placeholder="admin@x64emkei.dev">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Master Password (Min 8 chars)</label>
                    <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" minlength="8" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirm Master Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" minlength="8" required>
                </div>
                <button type="submit" class="admin-auth-submit">Initialize Administrator &rarr;</button>
            </form>

            <div class="admin-auth-back">
                <a href="<?= e(url('/')) ?>">&larr; Return to Public Portfolio</a>
            </div>
        </section>
    </main>
</body>
</html>
