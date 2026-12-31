<?php
/**
 * Floating Contact Action Button (Bottom-Right)
 * Automatically omitted on the Contact page itself.
 */
$fcUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$fcActive = $activeNav ?? '';
$isContactPage = ($fcActive === 'contact') || ($fcUri === '/contact') || str_starts_with($fcUri, '/contact/');
?>
<?php if (!$isContactPage): ?>
<a href="<?= e(url('contact')) ?>"
   class="floating-contact-btn"
   aria-label="Contact x64emkei"
   title="Contact x64emkei">
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <rect width="20" height="16" x="2" y="4" rx="2"/>
        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
    </svg>
    <span class="floating-contact-label">Contact</span>
</a>
<?php endif; ?>
