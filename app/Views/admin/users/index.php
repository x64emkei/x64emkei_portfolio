<div class="admin-page-header">
    <div>
        <div class="admin-page-eyebrow">Security</div>
        <h1 class="admin-page-title">Operators &amp; RBAC</h1>
        <p class="admin-page-subtitle">Manage administrator and editor permissions, roles, and account activation status.</p>
    </div>
</div>

<div class="layout-split">
    <!-- Add Operator Form (Left Sticky Column) -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="admin-card-title">+ Add Operator</h3>
        </div>
        <form method="POST" action="<?= url('admin/users') ?>" autocomplete="off">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label" for="username">Username *</label>
                <input type="text" id="username" name="username" class="form-control" required autocomplete="off" placeholder="operator_callsign">
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email *</label>
                <input type="email" id="email" name="email" class="form-control" required autocomplete="off" placeholder="operator@x64emkei.dev">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password (Min 8 chars) *</label>
                <input type="password" id="password" name="password" class="form-control" required minlength="8" autocomplete="new-password" placeholder="••••••••••••">
            </div>
            <div class="form-group">
                <label class="form-label" for="role">Assigned Role</label>
                <select id="role" name="role" class="form-control">
                    <option value="author">Author (Create/Draft Only)</option>
                    <option value="editor">Editor (Publish/Edit Content)</option>
                    <option value="admin" selected>Administrator (Full CMS Access)</option>
                    <?php if (($currentUser['role'] ?? '') === 'superadmin'): ?>
                    <option value="superadmin">Super Administrator (Full System Control)</option>
                    <?php endif; ?>
                </select>
            </div>
            <button type="submit" class="btn-admin btn-admin-primary" style="width: 100%;">Create Account</button>
        </form>
    </div>

    <!-- Operators Table (Open Non-Card Table on Right) -->
    <section class="admin-section" style="margin-bottom: 0;">
        <div class="admin-section-head">
            <h2 class="admin-section-title">Registered Operators</h2>
            <span class="admin-count-pill"><?= count($users ?? []) ?> users</span>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Operator</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th style="text-align: right;">Controls</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td>
                        <strong style="color: var(--admin-text);"><?= e($u['username']) ?></strong>
                        <?php if ((int)$u['id'] === (int)($currentUser['id'] ?? 0)): ?>
                            <span class="status-pill status-active" style="margin-left: 6px;">YOU</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-size: 0.82rem;"><?= e($u['email']) ?></td>
                    <td>
                        <?php if (($currentUser['role'] ?? '') === 'superadmin' && (int)$u['id'] !== (int)($currentUser['id'] ?? 0)): ?>
                        <form method="POST" action="<?= url('admin/users/' . $u['id'] . '/role') ?>" style="margin: 0;">
                            <?= csrf_field() ?>
                            <select name="role" class="form-control" style="padding: 4px 8px; font-size: 0.78rem; width: auto;" onchange="this.form.submit()" aria-label="Change role for <?= e($u['username']) ?>">
                                <option value="superadmin" <?= ($u['role'] === 'superadmin') ? 'selected' : '' ?>>Superadmin</option>
                                <option value="admin" <?= ($u['role'] === 'admin') ? 'selected' : '' ?>>Admin</option>
                                <option value="editor" <?= ($u['role'] === 'editor') ? 'selected' : '' ?>>Editor</option>
                                <option value="author" <?= ($u['role'] === 'author') ? 'selected' : '' ?>>Author</option>
                            </select>
                        </form>
                        <?php else: ?>
                            <span class="status-pill status-muted"><?= strtoupper(e($u['role'])) ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!empty($u['is_active'])): ?>
                            <span class="status-pill status-active">ACTIVE</span>
                        <?php else: ?>
                            <span class="status-pill status-danger">SUSPENDED</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: right;">
                        <?php if ((int)$u['id'] !== (int)($currentUser['id'] ?? 0)): ?>
                        <form method="POST" action="<?= url('admin/users/' . $u['id'] . '/toggle') ?>" style="margin: 0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-admin btn-admin-outline btn-admin-sm">
                                <?= !empty($u['is_active']) ? 'Suspend' : 'Activate' ?>
                            </button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</div>
