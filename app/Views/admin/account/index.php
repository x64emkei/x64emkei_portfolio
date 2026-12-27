<header class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Settings</div>
        <h1 class="admin-page-title">Administrator Account</h1>
        <p class="admin-page-subtitle">Single owner account managing x64emkei. Public registration is disabled.</p>
    </div>
</header>

<div class="console-cards-2">
    <section class="admin-card">
        <h2 class="admin-card-title" style="margin-bottom:14px;">Account Details</h2>
        <form method="POST" action="<?= e(url('admin/account/profile')) ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label" for="accUser">Username</label>
                <input type="text" id="accUser" name="username" class="form-control" required value="<?= e($account['username'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="accEmail">Email</label>
                <input type="email" id="accEmail" name="email" class="form-control" required value="<?= e($account['email'] ?? '') ?>">
            </div>
            <div class="form-group" style="font-family:var(--admin-font-mono);font-size:0.78rem;color:var(--admin-text-muted);">
                Last Login: <?= !empty($account['last_login_at']) ? e((string)$account['last_login_at']) : 'Never' ?>
                <?php if (!empty($account['last_login_ip'])): ?> (<?= e((string)$account['last_login_ip']) ?>)<?php endif; ?>
            </div>
            <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Save Account Details</button>
        </form>
    </section>

    <section class="admin-card">
        <h2 class="admin-card-title" style="margin-bottom:14px;">Change Password</h2>
        <form method="POST" action="<?= e(url('admin/account/password')) ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label" for="pwCur">Current Password</label>
                <input type="password" id="pwCur" name="current_password" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="pwNew">New Password (min 8 chars)</label>
                <input type="password" id="pwNew" name="new_password" class="form-control" required minlength="8">
            </div>
            <div class="form-group">
                <label class="form-label" for="pwConf">Confirm New Password</label>
                <input type="password" id="pwConf" name="new_password_confirmation" class="form-control" required minlength="8">
            </div>
            <button type="submit" class="btn-admin btn-admin-primary btn-admin-sm">Update Password</button>
        </form>
    </section>
</div>
