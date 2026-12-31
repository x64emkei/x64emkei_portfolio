<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap/autoload.php';
require_once __DIR__ . '/../bootstrap/app.php';

use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;

echo "\n======================================================\n";
echo "   x64emkei // ROUTE, TITLE & AUTH VERIFICATION       \n";
echo "======================================================\n\n";

$publicRoutes = [
    '/' => 'x64emkei | Home',
    '/about' => 'x64emkei | About',
    '/work' => 'x64emkei | Work',
    '/journal' => 'x64emkei | Journal',
    '/journal/archive' => 'x64emkei | Journal Archive',
    '/journal/downloads' => 'x64emkei | Journal Downloads',
    '/contact' => 'x64emkei | Contact',
    '/privacy' => 'x64emkei | Privacy Policy',
    '/terms' => 'x64emkei | Terms of Use',
    '/accessibility' => 'x64emkei | Accessibility',
    '/sitemap' => 'x64emkei | Sitemap',
];

$forbiddenPublicSnippets = [
    'admin/login',
    'admin/dashboard',
    'admin/publishing',
    '/admin',
    'Manage Journal',
    'Sign In',
    'Register',
];

$passCount = 0;
$failCount = 0;

foreach ($publicRoutes as $route => $expectedTitle) {
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = $route;
    $_SERVER['SCRIPT_NAME'] = '/index.php';

    ob_start();
    try {
        $router = require __DIR__ . '/../routes/web.php';
        $router->dispatch();
        $html = (string)ob_get_clean();

        $hasTitle = str_contains($html, '<title>' . htmlspecialchars($expectedTitle, ENT_QUOTES, 'UTF-8') . '</title>');
        $footerPos = stripos($html, '<footer');
        $beforeFooter = $footerPos !== false ? substr($html, 0, $footerPos) : $html;
        $footerHtml = $footerPos !== false ? substr($html, $footerPos) : '';

        $leakedAdmin = [];
        foreach ($forbiddenPublicSnippets as $snippet) {
            if (stripos($beforeFooter, $snippet) !== false) {
                $leakedAdmin[] = $snippet;
            }
        }
        $footerAdminCount = substr_count($footerHtml, 'class="footer-admin-link"');

        if ($html !== '' && $hasTitle && empty($leakedAdmin) && $footerAdminCount === 1) {
            echo "  [PASS] GET {$route} -> <title>{$expectedTitle}</title> (header/nav clean, 1 subtle footer Admin link)\n";
            $passCount++;
        } elseif (!$hasTitle) {
            echo "  [FAIL] GET {$route}: missing expected title '{$expectedTitle}'\n";
            $failCount++;
        } elseif (!empty($leakedAdmin)) {
            echo "  [FAIL] GET {$route}: leaked forbidden snippet(s) above footer: " . implode(', ', $leakedAdmin) . "\n";
            $failCount++;
        } else {
            echo "  [FAIL] GET {$route}: expected exactly 1 footer-admin-link, found {$footerAdminCount}\n";
            $failCount++;
        }
    } catch (\Throwable $e) {
        ob_end_clean();
        echo "  [FAIL] GET {$route}: {$e->getMessage()}\n";
        $failCount++;
    }
}

echo "\n--- VERIFYING PROTECTED ROUTES & MIDDLEWARE ---\n";
$router = require __DIR__ . '/../routes/web.php';
$ref = new \ReflectionClass($router);
$prop = $ref->getProperty('routes');
$prop->setAccessible(true);
$registered = $prop->getValue($router);

$protectedPrefixes = ['/admin', '/technojournal/manage'];
$publicAdminRoutes = ['/admin/login', '/admin/logout'];

foreach ($registered as $r) {
    $path = $r['path'];
    $method = $r['method'];
    $mw = $r['middleware'] ?? [];

    if (in_array($path, $publicAdminRoutes, true)) {
        if ($method === 'POST' && !in_array(CsrfMiddleware::class, $mw, true)) {
            echo "  [FAIL] POST {$path} missing CsrfMiddleware\n";
            $failCount++;
        } else {
            echo "  [PASS] {$method} {$path} auth route verified\n";
            $passCount++;
        }
        continue;
    }

    $needsAuth = false;
    foreach ($protectedPrefixes as $prefix) {
        if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
            $needsAuth = true;
            break;
        }
    }

    if ($needsAuth) {
        if (!in_array(AuthMiddleware::class, $mw, true)) {
            echo "  [FAIL] {$method} {$path} MISSING AuthMiddleware!\n";
            $failCount++;
            continue;
        }
        if ($method === 'POST' && !in_array(CsrfMiddleware::class, $mw, true)) {
            echo "  [FAIL] POST {$path} MISSING CsrfMiddleware!\n";
            $failCount++;
            continue;
        }
        echo "  [PASS] {$method} {$path} [Auth" . ($method === 'POST' ? '+CSRF' : '') . "]\n";
        $passCount++;
    }
}

// Verify legacy TechnoJournal redirect routes are registered
$legacyRedirectPaths = ['/technojournal', '/technojournal/archive'];
foreach ($legacyRedirectPaths as $lp) {
    $found = false;
    foreach ($registered as $r) {
        if ($r['method'] === 'GET' && $r['path'] === $lp) {
            $found = true;
            break;
        }
    }
    if ($found) {
        echo "  [PASS] GET {$lp} legacy redirect registered\n";
        $passCount++;
    } else {
        echo "  [FAIL] GET {$lp} legacy redirect missing\n";
        $failCount++;
    }
}

// Confirm no public registration or admin setup route exists
$badPaths = ['/register', '/signup', '/admin/register', '/users/register', '/admin/setup'];
foreach ($registered as $r) {
    if (in_array(strtolower($r['path']), $badPaths, true)) {
        echo "  [FAIL] Forbidden public/setup route found: {$r['method']} {$r['path']}\n";
        $failCount++;
    }
}

echo "\n======================================================\n";
echo "  SUMMARY: {$passCount} Passed, {$failCount} Failed\n";
echo "======================================================\n\n";

if ($failCount > 0) {
    exit(1);
}
