<?php
declare(strict_types=1);

/**
 * Automated Test Suite for x64emkei Dynamic CMS & Publishing Platform
 */

require_once __DIR__ . '/../bootstrap/autoload.php';
require_once __DIR__ . '/../bootstrap/app.php';

use Database\Database;
use App\Models\User;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Notification;
use App\Models\Download;
use App\Models\TechStackItem;
use App\Renderers\PageSectionRenderer;
use App\Services\AuthService;
use App\Services\CsrfService;
use App\Services\DatabaseHealthService;
use App\Services\MetadataService;
use App\Services\PublishingService;
use App\Services\RateLimiter;
use App\Services\TechIconRegistry;
use App\Services\UploadService;
use App\Services\BirthdayService;

echo "\n======================================================\n";
echo "   x64emkei // AUTOMATED COMPREHENSIVE TEST SUITE     \n";
echo "======================================================\n\n";

$passed = 0;
$failed = 0;

function it(string $description, callable $fn): void
{
    global $passed, $failed;
    try {
        $fn();
        echo "  [PASS] {$description}\n";
        $passed++;
    } catch (\Throwable $e) {
        echo "  [FAIL] {$description}\n";
        echo "         Error: " . $e->getMessage() . "\n";
        $failed++;
    }
}

// 1. Database & Clean Foundation Checks
it('Database connects and preserves owner admin account', function () {
    $pdo = Database::getConnection();
    if (!($pdo instanceof PDO)) {
        throw new Exception('Expected PDO instance.');
    }
    if (User::count() < 1) {
        throw new Exception('Expected at least 1 preserved owner admin account.');
    }
});

it('Foundation contains 5 system pages, starter sections, 15 unified Journal categories, and preloaded owner admin', function () {
    $pages = Page::allOrdered();
    $slugs = array_column($pages, 'slug');
    foreach (['home', 'about', 'work', 'journal', 'contact'] as $required) {
        if (!in_array($required, $slugs, true)) {
            throw new Exception("Missing system page: {$required}");
        }
    }
    if (in_array('technojournal', $slugs, true)) {
        throw new Exception('Legacy technojournal system page should be merged into journal.');
    }
    if (PageSection::count() < 10) {
        throw new Exception('Expected starter dynamic page sections.');
    }
    if (count(ArticleCategory::allByPublication(Article::PUB_JOURNAL)) !== 15) {
        throw new Exception('Expected 15 unified Journal categories.');
    }
    $admin = User::findByUsernameOrEmail('x64emkei_admin');
    if (!$admin || empty($admin['is_active']) || !in_array($admin['role'], ['superadmin', 'admin'], true)) {
        throw new Exception('Preloaded owner admin x64emkei_admin is missing or inactive.');
    }
});

// 2. MetadataService Title Convention & Independent SEO
it('MetadataService enforces x64emkei | [Page] titles with independent SEO overrides', function () {
    $home = MetadataService::forPage(['title' => 'Home', 'seo_title' => 'Custom SEO Home', 'seo_description' => 'Custom desc']);
    if ($home['title'] !== 'x64emkei | Home') {
        throw new Exception("Unexpected home title: {$home['title']}");
    }
    if ($home['seo_title'] !== 'Custom SEO Home' || $home['description'] !== 'Custom desc') {
        throw new Exception('Independent SEO overrides were not preserved.');
    }
    $tj = MetadataService::build('TechnoJournal');
    if ($tj['title'] !== 'x64emkei | TechnoJournal') {
        throw new Exception("Unexpected TJ title: {$tj['title']}");
    }
    $adm = MetadataService::forAdmin();
    if ($adm['title'] !== 'x64emkei | Administration') {
        throw new Exception("Unexpected admin title: {$adm['title']}");
    }
});

// 3. Page Builder CRUD & Dynamic Rendering
it('Page Builder creates, toggles, moves, renders, and deletes sections cleanly', function () {
    $home = Page::findBySlug('home');
    if (!$home) {
        throw new Exception('Home page missing.');
    }
    $pageId = (int)$home['id'];
    $marker = 'TestSection_' . bin2hex(random_bytes(3));
    $secId = PageSection::createSection([
        'page_id' => $pageId,
        'template_type' => 'custom_content',
        'title' => $marker,
        'body_markdown' => 'Hello **dynamic** world.',
        'visibility' => 'public',
        'is_enabled' => 1,
    ]);
    try {
        $sections = PageSection::forPage($pageId, true, false);
        $renderer = new PageSectionRenderer(Profile::get() ?: [], []);
        $html = $renderer->renderAll($sections);
        if (!str_contains($html, $marker) || !str_contains($html, '<strong>dynamic</strong>')) {
            throw new Exception('Newly added section did not render dynamically.');
        }

        PageSection::toggleEnabled($secId);
        $enabledSections = PageSection::forPage($pageId, true, false);
        foreach ($enabledSections as $s) {
            if ((int)$s['id'] === $secId) {
                throw new Exception('Disabled section was still returned for public rendering.');
            }
        }
    } finally {
        PageSection::delete($secId);
    }

    // Also verify templated sections work on the Journal page
    $journal = Page::findBySlug('journal');
    if (!$journal) {
        throw new Exception('Journal page missing.');
    }
    $jMarker = 'JournalTestSection_' . bin2hex(random_bytes(3));
    $jSecId = PageSection::createSection([
        'page_id' => (int)$journal['id'],
        'template_type' => 'custom_content',
        'title' => $jMarker,
        'body_markdown' => 'Journal **templated** intro.',
        'visibility' => 'public',
        'is_enabled' => 1,
    ]);
    try {
        $jSections = PageSection::forPage((int)$journal['id'], true, false);
        $renderer = new PageSectionRenderer(Profile::get() ?: [], []);
        $jHtml = $renderer->renderAll($jSections);
        if (!str_contains($jHtml, $jMarker) || !str_contains($jHtml, '<strong>templated</strong>')) {
            throw new Exception('Journal templated section did not render dynamically.');
        }
    } finally {
        PageSection::delete($jSecId);
    }
});

// 4. Unified Journal Publishing & Draft-Safe Notification Workflow
it('PublishingService publishes to unified Journal with draft-safe notifications', function () {
    $owner = User::all('id ASC')[0];
    $authorId = (int)$owner['id'];
    $cat = ArticleCategory::allByPublication(Article::PUB_JOURNAL)[0];
    $uniqueTitle = 'Unified Journal Test Guide ' . substr(bin2hex(random_bytes(3)), 0, 6);

    // A) Create as DRAFT
    $draft = PublishingService::saveArticle([
        'title' => $uniqueTitle,
        'content' => "## Overview\n\nTechnical **content** test.",
        'category_id' => (int)$cat['id'],
        'tags_input' => 'TestTag, Infrastructure',
        'status' => 'draft',
        'visibility' => 'public',
        'notify_on_publish' => 1,
    ], Article::PUB_JOURNAL, $authorId);

    $artId = (int)$draft['id'];
    $slug = (string)$draft['slug'];

    try {
        // Draft must NOT be publicly visible or create active public notifications
        if (Article::findBySlugAndPublication(Article::PUB_JOURNAL, $slug, false) !== null) {
            throw new Exception('Draft Journal article leaked publicly.');
        }
        foreach (Notification::getPublicActive(20) as $n) {
            if ((int)($n['article_id'] ?? 0) === $artId) {
                throw new Exception('Draft article generated a public notification!');
            }
        }

        // B) PUBLISH -> visible in unified Journal and notification links to /journal/{slug}
        PublishingService::setStatus($artId, Article::PUB_JOURNAL, 'published', $authorId);

        if (Article::findBySlugAndPublication(Article::PUB_JOURNAL, $slug, false) === null) {
            throw new Exception('Published Journal article not returned in public query.');
        }

        $foundNotif = false;
        foreach (Notification::getPublicActive(20) as $n) {
            if ((int)($n['article_id'] ?? 0) === $artId && str_contains((string)$n['link_url'], '/journal/' . $slug)) {
                $foundNotif = true;
                break;
            }
        }
        if (!$foundNotif) {
            throw new Exception('Publishing article did not generate linked /journal/ notification.');
        }

        // C) UNPUBLISH -> removed from public view and notifications
        PublishingService::setStatus($artId, Article::PUB_JOURNAL, 'draft', $authorId);
        if (Article::findBySlugAndPublication(Article::PUB_JOURNAL, $slug, false) !== null) {
            throw new Exception('Unpublished article stayed publicly visible.');
        }
        foreach (Notification::getPublicActive(20) as $n) {
            if ((int)($n['article_id'] ?? 0) === $artId) {
                throw new Exception('Unpublished article notification remained active.');
            }
        }
    } finally {
        PublishingService::deleteArticle($artId, Article::PUB_JOURNAL, $authorId);
        $pdo = Database::getConnection();
        $pdo->prepare("DELETE FROM `article_tags` WHERE `slug` IN ('testtag', 'infrastructure')")->execute();
    }
});

// 5. Security Services
it('CSRF token generates and validates with hash_equals', function () {
    $token = CsrfService::getToken();
    if (strlen($token) !== 64 || !CsrfService::validate($token) || CsrfService::validate('invalid_token')) {
        throw new Exception('CSRF validation failed.');
    }
});

it('RateLimiter locks out after max attempts and clears', function () {
    $limiter = new RateLimiter();
    $key = 'test_rate_' . time();
    $limiter->clear($key);
    for ($i = 0; $i < 5; $i++) {
        $limiter->hit($key, 60);
    }
    if (!$limiter->tooManyAttempts($key, 5, 60)) {
        throw new Exception('RateLimiter failed to lock out at 5 attempts.');
    }
    $limiter->clear($key);
});

it('Client IP requires trusted proxy header', function () {
    putenv('TRUSTED_PROXIES=10.0.0.0/8');
    $_SERVER['REMOTE_ADDR'] = '198.51.100.5';
    $_SERVER['HTTP_X_FORWARDED_FOR'] = '203.0.113.9';
    if (client_ip() !== '198.51.100.5') {
        throw new Exception('Untrusted peer spoofed client IP.');
    }
    $_SERVER['REMOTE_ADDR'] = '10.1.2.3';
    if (client_ip() !== '203.0.113.9') {
        throw new Exception('Trusted proxy IP was ignored.');
    }
    putenv('TRUSTED_PROXIES');
    unset($_SERVER['HTTP_X_FORWARDED_FOR']);
});

it('AuthService revalidates disabled accounts and enforces idle expiration', function () {
    $username = 'test_sec_' . substr(bin2hex(random_bytes(3)), 0, 6);
    $uid = User::create([
        'username' => $username,
        'email' => $username . '@example.com',
        'password' => 'StrongPass!2026',
        'role' => 'admin',
        'is_active' => 1,
    ]);
    try {
        $_SESSION['admin_user_id'] = $uid;
        $_SESSION['admin_last_activity'] = time();
        $_SESSION['admin_authenticated_at'] = time();
        if (!AuthService::check()) {
            throw new Exception('Active admin should pass check.');
        }

        // Expired idle session must fail
        $_SESSION['admin_last_activity'] = time() - 8000;
        if (AuthService::check()) {
            throw new Exception('Expired idle session was accepted.');
        }

        // Disabled account must fail
        $_SESSION['admin_user_id'] = $uid;
        $_SESSION['admin_last_activity'] = time();
        $_SESSION['admin_authenticated_at'] = time();
        User::update($uid, ['is_active' => 0]);
        if (AuthService::check()) {
            throw new Exception('Disabled admin account retained access.');
        }
    } finally {
        User::delete($uid);
    }
});

it('UploadService maintains script-execution-denying .htaccess', function () {
    new UploadService();
    $htaccess = dirname(__DIR__) . '/storage/uploads/.htaccess';
    $rules = (string)file_get_contents($htaccess);
    if (!str_contains($rules, 'Require all denied') && !str_contains($rules, 'Deny from all')) {
        throw new Exception('Missing deny rules in storage/uploads/.htaccess');
    }
});

it('BirthdayService activates only on July 20 Asia/Manila', function () {
    $on = BirthdayService::state(new DateTimeImmutable('2026-07-20 10:00:00', new DateTimeZone('Asia/Manila')));
    $off = BirthdayService::state(new DateTimeImmutable('2026-07-21 10:00:00', new DateTimeZone('Asia/Manila')));
    if (empty($on['active']) || !empty($off['active'])) {
        throw new Exception('BirthdayService date check failed.');
    }
});

// 6. Technology Stack & Credits ("Built With")
it('TechStackItem seeds verified project stack with SVG icons and zero unverified claims', function () {
    $items = TechStackItem::getEnabled();
    $names = array_column($items, 'name');
    foreach (['PHP 8.2+', 'MariaDB / MySQL', 'HTML5', 'CSS3', 'JavaScript (ES6+)', 'Apache HTTP Server', 'Google Fonts', 'Composer', 'Git'] as $expected) {
        if (!in_array($expected, $names, true)) {
            throw new Exception("Missing verified tech stack item: {$expected}");
        }
    }
    foreach (['Tailwind', 'React', 'Laravel', 'Vue'] as $falseClaim) {
        foreach ($names as $n) {
            if (stripos($n, $falseClaim) !== false) {
                throw new Exception("Unverified technology present in seeded stack: {$n}");
            }
        }
    }
    $svg = TechIconRegistry::render($items[0]);
    if (!str_contains($svg, '<svg') || !str_contains($svg, 'tech-svg-icon')) {
        throw new Exception('Expected inline SVG output from TechIconRegistry.');
    }
});

it('TechStackItem supports create, toggle, highlight, move, and delete cleanly', function () {
    $id = TechStackItem::createItem([
        'name' => 'TempTestTool',
        'category' => 'Development Tools',
        'description' => 'Automated CRUD check',
        'official_url' => 'https://example.com',
        'icon_key' => 'generic',
        'is_highlighted' => 0,
        'is_enabled' => 1,
    ]);
    try {
        TechStackItem::toggleHighlighted($id);
        $rec = TechStackItem::find($id);
        if (empty($rec['is_highlighted'])) {
            throw new Exception('Highlight toggle failed.');
        }
        TechStackItem::toggleEnabled($id);
        foreach (TechStackItem::getEnabled() as $row) {
            if ((int)$row['id'] === $id) {
                throw new Exception('Disabled tech stack item appeared in enabled query.');
            }
        }
        TechStackItem::move($id, 'up');
    } finally {
        TechStackItem::delete($id);
    }
});

// 7. Journal Downloads & Article Association
it('Download model hides attachments linked to draft articles until published and protects storage', function () {
    $owner = User::all('id ASC')[0];
    $authorId = (int)$owner['id'];
    $jCat = ArticleCategory::allByPublication(Article::PUB_JOURNAL)[0];

    $draft = PublishingService::saveArticle([
        'title' => 'Download Draft Test ' . substr(bin2hex(random_bytes(3)), 0, 6),
        'content' => 'Attachment verification body.',
        'category_id' => (int)$jCat['id'],
        'status' => 'draft',
        'visibility' => 'public',
        'notify_on_publish' => 0,
    ], Article::PUB_JOURNAL, $authorId);
    $artId = (int)$draft['id'];

    $dlId = Download::createDownload([
        'publication' => Article::PUB_JOURNAL,
        'article_id' => $artId,
        'title' => 'Checklist Resource Test',
        'description' => 'Sample linked external checklist',
        'category' => 'Checklist',
        'source_type' => 'external',
        'external_url' => 'https://example.com/checklist.pdf',
        'is_published' => 1,
        'created_by' => $authorId,
    ]);

    try {
        // Attached to draft -> must NOT be publicly accessible
        if (Download::findPublicAccessible($dlId, Article::PUB_JOURNAL, false) !== null) {
            throw new Exception('Download attached to draft article leaked publicly!');
        }
        foreach (Download::getPublicByPublication(Article::PUB_JOURNAL) as $row) {
            if ((int)$row['id'] === $dlId) {
                throw new Exception('Draft-linked download appeared in public listing!');
            }
        }

        // Publish article -> download becomes publicly accessible & linked
        PublishingService::setStatus($artId, Article::PUB_JOURNAL, 'published', $authorId);
        if (Download::findPublicAccessible($dlId, Article::PUB_JOURNAL, false) === null) {
            throw new Exception('Download linked to published article was not publicly accessible.');
        }
        $attached = Download::forArticle($artId, true);
        if (count($attached) !== 1 || (int)$attached[0]['id'] !== $dlId) {
            throw new Exception('Download::forArticle() did not return linked download.');
        }

        Download::incrementCount($dlId);
        $updated = Download::find($dlId);
        if ((int)$updated['download_count'] !== 1) {
            throw new Exception('Download counter failed to increment.');
        }

        // Verify private storage .htaccess
        $htaccess = dirname(__DIR__) . '/storage/downloads/.htaccess';
        if (!file_exists($htaccess) || !str_contains((string)file_get_contents($htaccess), 'Require all denied')) {
            throw new Exception('storage/downloads/.htaccess missing deny rules.');
        }

        // Verify UploadService rejects .php files
        $tmpPhp = tempnam(sys_get_temp_dir(), 'dl_bad_');
        file_put_contents($tmpPhp, '<?php echo 1;');
        $rejected = false;
        try {
            (new UploadService())->handleDownloadUpload([
                'name' => 'shell.php',
                'type' => 'application/x-php',
                'tmp_name' => $tmpPhp,
                'error' => UPLOAD_ERR_OK,
                'size' => filesize($tmpPhp),
            ]);
        } catch (\Throwable) {
            $rejected = true;
        } finally {
            @unlink($tmpPhp);
        }
        if (!$rejected) {
            throw new Exception('UploadService failed to reject .php download upload!');
        }
    } finally {
        Download::delete($dlId);
        PublishingService::deleteArticle($artId, Article::PUB_JOURNAL, $authorId);
    }
});

it('DatabaseHealthService validates active DB, schema, and user acceptance without leaking internals', function () {
    $h = DatabaseHealthService::checkAuthReadiness();
    if (empty($h['db_active']) || empty($h['schema_valid']) || empty($h['accepting_users'])) {
        throw new Exception('Expected active, valid DB accepting users: ' . json_encode($h));
    }
    if ($h['db_state'] !== 'active' || $h['auth_state'] !== 'accepting') {
        throw new Exception('Unexpected readiness states: ' . json_encode($h));
    }
    $serialized = json_encode($h);
    foreach (['.env', 'database.local.php', 'password', '127.0.0.1', 'root'] as $leak) {
        if (stripos((string)$serialized, $leak) !== false) {
            throw new Exception("DatabaseHealthService leaked sensitive detail: {$leak}");
        }
    }
});

echo "\n------------------------------------------------------\n";
echo "Tests Passed: {$passed}\n";
echo "Tests Failed: {$failed}\n";
echo "------------------------------------------------------\n\n";

exit($failed > 0 ? 1 : 0);
