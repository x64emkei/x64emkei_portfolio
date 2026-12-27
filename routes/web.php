<?php
declare(strict_types=1);

/**
 * Application Routing Registry — x64emkei
 */

use App\Controllers\HomeController;
use App\Controllers\JournalController;
use App\Controllers\TechnoJournalController;
use App\Controllers\TechnoJournalManageController;
use App\Controllers\ContactController;
use App\Controllers\ApiController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\PagesController;
use App\Controllers\Admin\PublishingController;
use App\Controllers\Admin\DownloadsController;
use App\Controllers\Admin\AppearanceController;
use App\Controllers\Admin\ReusableBlocksController;
use App\Controllers\Admin\NotificationsController;
use App\Controllers\Admin\AccountController;
use App\Controllers\Admin\ProfileController;
use App\Controllers\Admin\ProjectsController;
use App\Controllers\Admin\SkillsController;
use App\Controllers\Admin\ExperienceController;
use App\Controllers\Admin\EducationController;
use App\Controllers\Admin\ServicesController;
use App\Controllers\Admin\HardwareController;
use App\Controllers\Admin\CertificationsController;
use App\Controllers\Admin\AchievementsController;
use App\Controllers\Admin\SocialLinksController;
use App\Controllers\Admin\TechStackController;
use App\Controllers\Admin\MediaController;
use App\Controllers\Admin\MessagesController;
use App\Controllers\Admin\SettingsController;
use App\Services\Router;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;

$router = new Router();

// ==========================================
// 1. PUBLIC PRIMARY ROUTES (EXACT 5 CATEGORIES)
// ==========================================
$router->get('/', [HomeController::class, 'index']);
$router->get('about', [HomeController::class, 'about']);
$router->get('about/{sub}', [HomeController::class, 'about']);
$router->get('work', [HomeController::class, 'work']);
$router->get('work/{slug}', [HomeController::class, 'workOrProject']);
$router->get('project/{slug}', [HomeController::class, 'project']);
$router->get('contact', [HomeController::class, 'contact']);
$router->post('contact', [ContactController::class, 'submit'], [CsrfMiddleware::class]);

// ==========================================
// 2. JOURNAL (PERSONAL EDITORIAL BLOG)
// ==========================================
$router->get('journal', [JournalController::class, 'index']);
$router->get('journal/archive', [JournalController::class, 'archive']);
$router->get('journal/downloads', [JournalController::class, 'downloads']);
$router->get('journal/downloads/{id}/file', [JournalController::class, 'downloadFile']);
$router->get('journal/category/{slug}', [JournalController::class, 'category']);
$router->get('journal/tag/{slug}', [JournalController::class, 'tag']);
$router->get('journal/{slug}', [JournalController::class, 'show']);

// ==========================================
// 3. TECHNOJOURNAL INTEGRATED MANAGEMENT (MUST BE BEFORE {slug})
// ==========================================
$router->get('technojournal/manage', [TechnoJournalManageController::class, 'index'], [AuthMiddleware::class]);
$router->get('technojournal/manage/create', [TechnoJournalManageController::class, 'create'], [AuthMiddleware::class]);
$router->post('technojournal/manage/store', [TechnoJournalManageController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('technojournal/manage/edit/{id}', [TechnoJournalManageController::class, 'edit'], [AuthMiddleware::class]);
$router->post('technojournal/manage/update/{id}', [TechnoJournalManageController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('technojournal/manage/preview/{id}', [TechnoJournalManageController::class, 'preview'], [AuthMiddleware::class]);
$router->post('technojournal/manage/publish/{id}', [TechnoJournalManageController::class, 'togglePublish'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('technojournal/manage/feature/{id}', [TechnoJournalManageController::class, 'toggleFeature'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('technojournal/manage/delete/{id}', [TechnoJournalManageController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('technojournal/manage/taxonomies', [TechnoJournalManageController::class, 'taxonomies'], [AuthMiddleware::class]);
$router->post('technojournal/manage/categories', [TechnoJournalManageController::class, 'storeCategory'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('technojournal/manage/categories/{id}/delete', [TechnoJournalManageController::class, 'deleteCategory'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('technojournal/manage/tags', [TechnoJournalManageController::class, 'storeTag'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('technojournal/manage/tags/{id}/delete', [TechnoJournalManageController::class, 'deleteTag'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('technojournal/manage/upload', [TechnoJournalManageController::class, 'uploadImage'], [AuthMiddleware::class, CsrfMiddleware::class]);

// ==========================================
// 4. TECHNOJOURNAL PUBLIC PUBLICATION
// ==========================================
$router->get('technojournal', [TechnoJournalController::class, 'index']);
$router->get('technojournal/archive', [TechnoJournalController::class, 'archive']);
$router->get('technojournal/category/{slug}', [TechnoJournalController::class, 'category']);
$router->get('technojournal/tag/{slug}', [TechnoJournalController::class, 'tag']);
$router->get('technojournal/{slug}', [TechnoJournalController::class, 'show']);

// ==========================================
// 5. LEGAL, SITEMAP & PUBLIC API
// ==========================================
$router->get('privacy', [HomeController::class, 'privacy']);
$router->get('terms', [HomeController::class, 'terms']);
$router->get('accessibility', [HomeController::class, 'accessibility']);
$router->get('sitemap', [HomeController::class, 'sitemap']);
$router->get('sitemap.xml', [HomeController::class, 'sitemapXml']);
$router->get('health', [ApiController::class, 'health']);

$router->get('api/projects', [ApiController::class, 'projects']);
$router->get('api/project/{slug}', [ApiController::class, 'project']);
$router->get('api/hardware/{id}', [ApiController::class, 'hardware']);
$router->get('api/notifications', [ApiController::class, 'notifications']);

// ==========================================
// 6. OWNER AUTHENTICATION (NO PUBLIC REGISTRATION)
// ==========================================
$router->get('admin/login', [AuthController::class, 'login']);
$router->post('admin/login', [AuthController::class, 'authenticate'], [CsrfMiddleware::class]);
$router->get('admin/setup', [AuthController::class, 'setup']);
$router->post('admin/setup', [AuthController::class, 'createFirstAdmin'], [CsrfMiddleware::class]);
$router->post('admin/logout', [AuthController::class, 'logout'], [CsrfMiddleware::class]);

// ==========================================
// 7. UNIFIED ADMINISTRATION DASHBOARD (PROTECTED)
// ==========================================
$router->get('admin', [DashboardController::class, 'index'], [AuthMiddleware::class]);
$router->get('admin/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class]);
$router->get('admin/content', [DashboardController::class, 'content'], [AuthMiddleware::class]);
$router->get('admin/system', [DashboardController::class, 'system'], [AuthMiddleware::class]);
$router->get('admin/system-health', [DashboardController::class, 'systemHealth'], [AuthMiddleware::class]);

// Pages & Dynamic Page Builder
$router->get('admin/pages', [PagesController::class, 'index'], [AuthMiddleware::class]);
$router->get('admin/pages/{slug}', [PagesController::class, 'edit'], [AuthMiddleware::class]);
$router->post('admin/pages/{slug}/meta', [PagesController::class, 'updateMeta'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/pages/{slug}/sections/create', [PagesController::class, 'addSection'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/pages/{slug}/sections/{id}/update', [PagesController::class, 'updateSection'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/pages/{slug}/sections/{id}/toggle', [PagesController::class, 'toggleSection'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/pages/{slug}/sections/{id}/move', [PagesController::class, 'moveSection'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/pages/{slug}/sections/{id}/delete', [PagesController::class, 'deleteSection'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Appearance
$router->get('admin/appearance', [AppearanceController::class, 'index'], [AuthMiddleware::class]);

// Publishing (Journal & TechnoJournal Unified CMS)
$router->get('admin/publishing/downloads', [DownloadsController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/publishing/downloads', [DownloadsController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/publishing/downloads/{id}/update', [DownloadsController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/publishing/downloads/{id}/toggle', [DownloadsController::class, 'toggle'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/publishing/downloads/{id}/delete', [DownloadsController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('admin/publishing/taxonomies', [PublishingController::class, 'taxonomies'], [AuthMiddleware::class]);
$router->post('admin/publishing/categories', [PublishingController::class, 'storeCategory'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/publishing/categories/{id}/delete', [PublishingController::class, 'deleteCategory'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/publishing/tags', [PublishingController::class, 'storeTag'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/publishing/tags/{id}/delete', [PublishingController::class, 'deleteTag'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('admin/publishing/{publication}', [PublishingController::class, 'index'], [AuthMiddleware::class]);
$router->get('admin/publishing/{publication}/create', [PublishingController::class, 'create'], [AuthMiddleware::class]);
$router->post('admin/publishing/{publication}/store', [PublishingController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('admin/publishing/{publication}/edit/{id}', [PublishingController::class, 'edit'], [AuthMiddleware::class]);
$router->post('admin/publishing/{publication}/update/{id}', [PublishingController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/publishing/{publication}/publish/{id}', [PublishingController::class, 'togglePublish'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/publishing/{publication}/feature/{id}', [PublishingController::class, 'toggleFeature'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/publishing/{publication}/delete/{id}', [PublishingController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('admin/articles', [PublishingController::class, 'legacyRedirect'], [AuthMiddleware::class]);

// Reusable Content Blocks
$router->get('admin/blocks', [ReusableBlocksController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/blocks', [ReusableBlocksController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/blocks/{id}/update', [ReusableBlocksController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/blocks/{id}/delete', [ReusableBlocksController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Notifications & Announcements
$router->get('admin/notifications', [NotificationsController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/notifications', [NotificationsController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/notifications/{id}/update', [NotificationsController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/notifications/{id}/toggle', [NotificationsController::class, 'toggle'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/notifications/{id}/delete', [NotificationsController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Media Library (Shared across Portfolio, Journal, TechnoJournal)
$router->get('admin/media', [MediaController::class, 'index'], [AuthMiddleware::class]);
$router->get('admin/media/json', [MediaController::class, 'listJson'], [AuthMiddleware::class]);
$router->post('admin/media/upload', [MediaController::class, 'upload'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/media/upload-json', [MediaController::class, 'uploadJson'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/media/{id}/delete', [MediaController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Content Management
$router->get('admin/profile', [ProfileController::class, 'edit'], [AuthMiddleware::class]);
$router->post('admin/profile', [ProfileController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('admin/projects', [ProjectsController::class, 'index'], [AuthMiddleware::class]);
$router->get('admin/projects/create', [ProjectsController::class, 'create'], [AuthMiddleware::class]);
$router->post('admin/projects/create', [ProjectsController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('admin/projects/{id}/edit', [ProjectsController::class, 'edit'], [AuthMiddleware::class]);
$router->post('admin/projects/{id}/edit', [ProjectsController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/projects/{id}/delete', [ProjectsController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('admin/skills', [SkillsController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/skills', [SkillsController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/skills/{id}/delete', [SkillsController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('admin/experience', [ExperienceController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/experience', [ExperienceController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/experience/{id}/delete', [ExperienceController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('admin/education', [EducationController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/education', [EducationController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/education/{id}/delete', [EducationController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('admin/services', [ServicesController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/services', [ServicesController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/services/{id}/delete', [ServicesController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('admin/hardware', [HardwareController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/hardware', [HardwareController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/hardware/{id}/delete', [HardwareController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('admin/certifications', [CertificationsController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/certifications', [CertificationsController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/certifications/{id}/delete', [CertificationsController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('admin/achievements', [AchievementsController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/achievements', [AchievementsController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/achievements/{id}/update', [AchievementsController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/achievements/{id}/delete', [AchievementsController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('admin/social', [SocialLinksController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/social', [SocialLinksController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/social/{id}/delete', [SocialLinksController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Website Technology Stack & Credits
$router->get('admin/tech-stack', [TechStackController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/tech-stack', [TechStackController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/tech-stack/settings', [TechStackController::class, 'updateSettings'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/tech-stack/{id}/update', [TechStackController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/tech-stack/{id}/toggle', [TechStackController::class, 'toggle'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/tech-stack/{id}/highlight', [TechStackController::class, 'highlight'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/tech-stack/{id}/move', [TechStackController::class, 'move'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/tech-stack/{id}/delete', [TechStackController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('admin/messages', [MessagesController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/messages/{id}/read', [MessagesController::class, 'toggleRead'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/messages/{id}/archive', [MessagesController::class, 'archive'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/messages/{id}/delete', [MessagesController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

// Settings & Owner Account
$router->get('admin/settings', [SettingsController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/settings', [SettingsController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('admin/settings/navigation', [SettingsController::class, 'navigation'], [AuthMiddleware::class]);
$router->post('admin/settings/navigation', [SettingsController::class, 'updateNavigation'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/settings/navigation/reset', [SettingsController::class, 'resetNavigation'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('admin/account', [AccountController::class, 'index'], [AuthMiddleware::class]);
$router->post('admin/account/profile', [AccountController::class, 'updateProfile'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('admin/account/password', [AccountController::class, 'updatePassword'], [AuthMiddleware::class, CsrfMiddleware::class]);

return $router;
