<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\SiteSetting;

/**
 * Primary Navigation Registry
 *
 * Enforces the permanent 5-category public navigation architecture:
 *   1. Home
 *   2. About
 *   3. Work
 *   4. Journal
 *   5. Contact
 *
 * Never exposes login, registration, or administration links in public navigation.
 */
class NavigationService
{
    public const SETTING_KEY = 'site_navigation_json';

    public const LOCKED_PRIMARY = [
        'home' => ['label' => 'Home', 'route' => '/'],
        'about' => ['label' => 'About', 'route' => '/about'],
        'work' => ['label' => 'Work', 'route' => '/work'],
        'journal' => ['label' => 'Journal', 'route' => '/journal'],
        'contact' => ['label' => 'Contact', 'route' => '/contact'],
    ];

    public static function getDefaults(): array
    {
        return [
            'home' => [
                'id' => 'home',
                'label' => 'Home',
                'route' => '/',
                'enabled' => true,
                'locked' => true,
                'children' => [],
            ],
            'about' => [
                'id' => 'about',
                'label' => 'About',
                'route' => '/about',
                'enabled' => true,
                'locked' => true,
                'children' => [],
            ],
            'work' => [
                'id' => 'work',
                'label' => 'Work',
                'route' => '/work',
                'enabled' => true,
                'locked' => true,
                'children' => [],
            ],
            'journal' => [
                'id' => 'journal',
                'label' => 'Journal',
                'route' => '/journal',
                'enabled' => true,
                'locked' => true,
                'children' => [],
            ],
            'contact' => [
                'id' => 'contact',
                'label' => 'Contact',
                'route' => '/contact',
                'enabled' => true,
                'locked' => true,
                'children' => [],
            ],
        ];
    }

    public static function getAll(): array
    {
        $defaults = self::getDefaults();
        try {
            $json = SiteSetting::get(self::SETTING_KEY);
        } catch (\Throwable) {
            return $defaults;
        }

        if (!$json) {
            return $defaults;
        }

        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        // Preserve locked primary labels, routes, and enabled status permanently;
        // allow optional custom child links under each category if saved.
        foreach ($defaults as $key => &$item) {
            if (!empty($decoded[$key]['children']) && is_array($decoded[$key]['children'])) {
                $item['children'] = array_values(array_filter($decoded[$key]['children'], static fn($c): bool =>
                    is_array($c) && trim((string)($c['label'] ?? '')) !== '' && trim((string)($c['route'] ?? '')) !== ''
                ));
            }
        }

        return $defaults;
    }

    public static function getPublicNavigation(): array
    {
        return self::getAll();
    }

    public static function save(array $customNav): bool
    {
        $clean = self::getDefaults();

        foreach ($clean as $key => &$item) {
            $incomingChildren = $customNav[$key]['children'] ?? [];
            if (is_array($incomingChildren)) {
                $children = [];
                foreach ($incomingChildren as $child) {
                    if (!is_array($child)) {
                        continue;
                    }
                    $label = strip_tags(trim((string)($child['label'] ?? '')));
                    $route = trim((string)($child['route'] ?? ''));
                    $enabled = !empty($child['enabled']);
                    if ($label !== '' && $route !== '' && (str_starts_with($route, '/') || str_starts_with($route, '#'))) {
                        $children[] = [
                            'id' => slugify($label),
                            'label' => $label,
                            'route' => $route,
                            'enabled' => $enabled,
                        ];
                    }
                }
                $item['children'] = $children;
            }
        }

        return SiteSetting::set(
            self::SETTING_KEY,
            json_encode($clean, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            'navigation',
            'Permanent 5-category navigation architecture'
        );
    }

    public static function resetDefaults(): bool
    {
        return SiteSetting::set(
            self::SETTING_KEY,
            json_encode(self::getDefaults(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            'navigation',
            'Default 5-category navigation architecture'
        );
    }
}
