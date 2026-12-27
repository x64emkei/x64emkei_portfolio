<?php
/**
 * Shared Dynamic SEO & Browser Title Partial
 * Expects $meta array produced by App\Services\MetadataService.
 */
if (!isset($meta) || !is_array($meta)) {
    $meta = \App\Services\MetadataService::build((string)($pageTitle ?? 'Home'), [
        'settings' => $settings ?? [],
        'profile' => $profile ?? [],
        'seo_title' => (string)($seoTitle ?? ''),
        'description' => (string)($metaDesc ?? $seoDesc ?? ''),
        'og_type' => (string)($seoType ?? 'website'),
    ]);
}
?>
<title><?= e($meta['title']) ?></title>
<meta name="description" content="<?= e($meta['description']) ?>">
<?php if (!empty($meta['keywords'])): ?>
<meta name="keywords" content="<?= e($meta['keywords']) ?>">
<?php endif; ?>
<meta name="robots" content="<?= e($meta['robots'] ?? 'index, follow') ?>">
<link rel="canonical" href="<?= e($meta['canonical']) ?>">
<meta property="og:type" content="<?= e($meta['og_type']) ?>">
<meta property="og:title" content="<?= e($meta['seo_title']) ?>">
<meta property="og:description" content="<?= e($meta['description']) ?>">
<meta property="og:url" content="<?= e($meta['canonical']) ?>">
<?php if (!empty($meta['og_image'])): ?>
<meta property="og:image" content="<?= e($meta['og_image']) ?>">
<?php endif; ?>
<meta property="og:site_name" content="<?= e($meta['site_name']) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($meta['seo_title']) ?>">
<meta name="twitter:description" content="<?= e($meta['description']) ?>">
<?php if (!empty($meta['json_ld'])): ?>
<script type="application/ld+json">
<?= json_encode($meta['json_ld'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
<?php endif; ?>
