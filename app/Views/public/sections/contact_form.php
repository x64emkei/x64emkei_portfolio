<?php
$heading = trim((string)($section['title'] ?? 'Send a Message'));
$subtitle = trim((string)($section['subtitle'] ?? ''));
?>
<section class="dyn-section dyn-contact-form">
    <div class="console-card dyn-form-card">
        <h2 class="console-section-title"><?= e($heading) ?></h2>
        <?php if ($subtitle !== ''): ?>
            <p class="console-section-sub dyn-form-sub"><?= e($subtitle) ?></p>
        <?php endif; ?>
        <?php if ($bodyHtml !== ''): ?>
            <div class="prose-content dyn-form-intro"><?= $bodyHtml ?></div>
        <?php endif; ?>

        <form action="<?= e(url('contact')) ?>" method="POST" class="contact-form">
            <?= csrf_field() ?>
            <div class="honeypot-field" aria-hidden="true">
                <label for="contact_botcheck">Leave blank</label>
                <input type="text" id="contact_botcheck" name="contact_botcheck" tabindex="-1" autocomplete="off">
            </div>

            <div class="dyn-form-row">
                <div class="form-group">
                    <label for="contact_name" class="public-field-label">Name</label>
                    <input type="text" id="contact_name" name="name" required maxlength="100" class="public-field-input" value="<?= old('name') ?>" placeholder="Your name">
                </div>
                <div class="form-group">
                    <label for="contact_email" class="public-field-label">Email</label>
                    <input type="email" id="contact_email" name="email" required maxlength="150" class="public-field-input" value="<?= old('email') ?>" placeholder="you@example.com">
                </div>
            </div>

            <div class="form-group">
                <label for="contact_subject" class="public-field-label">Subject</label>
                <input type="text" id="contact_subject" name="subject" maxlength="200" class="public-field-input" value="<?= old('subject') ?>" placeholder="Inquiry subject">
            </div>

            <div class="form-group">
                <label for="contact_message" class="public-field-label">Message</label>
                <textarea id="contact_message" name="message" rows="5" required maxlength="5000" class="public-field-input" placeholder="Write your message..."><?= old('message') ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Send message</button>
        </form>
    </div>
</section>
