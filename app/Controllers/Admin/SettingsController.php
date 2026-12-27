<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\SiteSetting;
use App\Models\ActivityLog;
use App\Services\AuthService;
use App\Services\NavigationService;
use App\Services\ViewRenderer;

class SettingsController
{
    public function index(): void
    {
        $settings = SiteSetting::getAllKeyed();
        $renderer = new ViewRenderer();
        echo $renderer->render('admin.settings.index', [
            'settings' => $settings,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function update(): void
    {
        $fields = [
            'site_brand' => ['general', 'Primary website brand identity (used in x64emkei | Page titles)'],
            'site_title' => ['general', 'Public website title'],
            'site_tagline' => ['general', 'Website tagline'],
            'meta_description' => ['seo', 'Default SEO description'],
            'meta_keywords' => ['seo', 'Default SEO keywords'],
            'contact_email' => ['contact', 'Primary contact email'],
            'theme_default' => ['appearance', 'Default theme mode (dark or light)'],
            'primary_domain' => ['hosting', 'Primary configured domain'],
            'copyright_text' => ['general', 'Footer copyright attribution'],
        ];

        foreach ($fields as $key => [$group, $desc]) {
            if (isset($_POST[$key])) {
                SiteSetting::set($key, trim((string)$_POST[$key]), $group, $desc);
            }
        }

        ActivityLog::record(AuthService::id(), 'SETTINGS_UPDATE', 'Updated website identity and SEO settings.');
        flash('success', 'Settings saved.');
        redirect('admin/settings');
    }

    public function navigation(): void
    {
        $renderer = new ViewRenderer();
        echo $renderer->render('admin.settings.navigation', [
            'navigation' => NavigationService::getAll(),
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }

    public function updateNavigation(): void
    {
        $navData = $_POST['nav'] ?? [];
        if (is_array($navData)) {
            NavigationService::save($navData);
            ActivityLog::record(AuthService::id(), 'NAV_UPDATE', 'Updated secondary navigation configuration.');
            flash('success', 'Navigation settings saved. Primary 5 categories remain locked.');
        }
        redirect('admin/settings/navigation');
    }

    public function resetNavigation(): void
    {
        NavigationService::resetDefaults();
        flash('success', 'Navigation restored to defaults.');
        redirect('admin/settings/navigation');
    }
}
