<?php
/**
 * Shared Public Shell Layout for Main x64emkei Portfolio Pages
 */
$extraCss = $extraCss ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <?php require __DIR__ . '/partials/seo_head.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('style.css') ?>">
    <link rel="stylesheet" href="<?= asset('mobile.css') ?>" media="(max-width: 1023px)">
    <?php foreach ($extraCss as $cssFile): ?>
        <link rel="stylesheet" href="<?= asset($cssFile) ?>">
    <?php endforeach; ?>
</head>
<body class="public-body">
    <?php require __DIR__ . '/partials/loading_screen.php'; ?>
    <a class="skip-link" href="#mainContent">Skip to main content</a>

    <?php require __DIR__ . '/partials/header_nav.php'; ?>

    <main class="main-content" id="mainContent" tabindex="-1">
        <div class="view-wrapper">
            <div class="page-container">
                <?= $content ?? '' ?>
            </div>
        </div>
        <?php require __DIR__ . '/partials/footer.php'; ?>
    </main>

    <?php require __DIR__ . '/partials/floating_contact.php'; ?>
    <?php require __DIR__ . '/partials/mobile_bottom_nav.php'; ?>
    <script src="<?= asset('script.js') ?>"></script>
</body>
</html>
