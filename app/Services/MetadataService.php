<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Centralized Browser Title & Independent SEO Metadata Service
 *
 * Enforces the website browser tab convention:
 *   x64emkei | [Current Page]
 * while keeping SEO titles and descriptions independently configurable.
 */
final class MetadataService
{
    public const DEFAULT_BRAND = 'x64emkei';

    public static function brand(array $settings = []): string
    {
        $brand = trim((string)($settings['site_brand'] ?? self::DEFAULT_BRAND));
        return $brand !== '' ? $brand : self::DEFAULT_BRAND;
    }

    public static function formatTitle(string $pageLabel, array $settings = []): string
    {
        $brand = self::brand($settings);
        $label = trim($pageLabel);
        if ($label === '' || strcasecmp($label, $brand) === 0) {
            return $brand;
        }
        // Avoid double-prefixing if caller already passed "x64emkei | ..."
        if (str_starts_with($label, $brand . ' | ')) {
            return $label;
        }
        return $brand . ' | ' . $label;
    }

    public static function build(string $pageLabel, array $options = []): array
    {
        $settings = is_array($options['settings'] ?? null) ? $options['settings'] : [];
        $profile = is_array($options['profile'] ?? null) ? $options['profile'] : [];
        $brand = self::brand($settings);
        $appConfig = require dirname(__DIR__, 2) . '/config/app.php';
        $baseUrl = rtrim((string)($settings['primary_domain'] ?? $appConfig['url'] ?? 'https://welcome.x64emkei.dpdns.org'), '/');

        $title = self::formatTitle($pageLabel, $settings);
        $seoTitle = trim((string)($options['seo_title'] ?? ''));
        if ($seoTitle === '') {
            $seoTitle = $title;
        }

        $description = trim((string)($options['description'] ?? ''));
        if ($description === '') {
            $description = trim((string)($settings['meta_description'] ?? $profile['tagline'] ?? 'Personal portfolio and publishing platform.'));
        }

        $keywords = trim((string)($options['keywords'] ?? ($settings['meta_keywords'] ?? 'x64emkei')));
        $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $canonical = trim((string)($options['canonical'] ?? ($baseUrl . $reqPath)));
        $ogType = (string)($options['og_type'] ?? 'website');

        $rawImage = trim((string)($options['og_image'] ?? ($profile['avatar_url'] ?? 'images/me_2.png')));
        if ($rawImage !== '' && !preg_match('#^https?://#i', $rawImage)) {
            $ogImage = $baseUrl . asset($rawImage);
        } else {
            $ogImage = $rawImage;
        }

        $jsonLd = $options['json_ld'] ?? [
            '@context' => 'https://schema.org',
            '@type' => $ogType === 'article' ? 'Article' : 'Person',
            'name' => $ogType === 'article' ? $seoTitle : (string)($profile['full_name'] ?? 'Michael Benedict Ordenes'),
            'alternateName' => $brand,
            'url' => $canonical,
            'description' => $description,
        ];

        return [
            'brand' => $brand,
            'title' => $title,
            'seo_title' => $seoTitle,
            'description' => $description,
            'keywords' => $keywords,
            'canonical' => $canonical,
            'og_type' => $ogType,
            'og_image' => $ogImage,
            'site_name' => $brand,
            'robots' => (string)($options['robots'] ?? 'index, follow'),
            'json_ld' => $jsonLd,
        ];
    }

    public static function forPage(array $page, array $settings = [], array $profile = []): array
    {
        $pageLabel = (string)($page['title'] ?? 'Home');
        return self::build($pageLabel, [
            'settings' => $settings,
            'profile' => $profile,
            'seo_title' => (string)($page['seo_title'] ?? ''),
            'description' => (string)($page['seo_description'] ?? ($page['subtitle'] ?? '')),
            'og_image' => (string)($page['og_image'] ?? ''),
            'og_type' => 'website',
        ]);
    }

    public static function forArticle(array $article, array $settings = [], array $profile = []): array
    {
        $articleTitle = (string)($article['title'] ?? 'Article');
        $excerpt = trim((string)($article['excerpt'] ?? ''));
        if ($excerpt === '' && !empty($article['content'])) {
            $excerpt = mb_substr(trim(strip_tags(MarkdownRenderer::render((string)$article['content']))), 0, 160);
        }

        $seoDesc = trim((string)($article['seo_description'] ?? '')) ?: $excerpt;
        $seoTitle = trim((string)($article['seo_title'] ?? '')) ?: self::formatTitle($articleTitle, $settings);

        return self::build($articleTitle, [
            'settings' => $settings,
            'profile' => $profile,
            'seo_title' => $seoTitle,
            'description' => $seoDesc,
            'og_image' => (string)($article['featured_image'] ?? ''),
            'og_type' => 'article',
        ]);
    }

    public static function forProject(array $project, array $settings = [], array $profile = []): array
    {
        $projectTitle = (string)($project['title'] ?? 'Project');
        $desc = trim((string)($project['seo_description'] ?? ''))
            ?: trim((string)($project['tagline'] ?? ($project['description'] ?? '')));

        return self::build($projectTitle, [
            'settings' => $settings,
            'profile' => $profile,
            'seo_title' => (string)($project['seo_title'] ?? ''),
            'description' => mb_substr(strip_tags($desc), 0, 160),
            'og_image' => (string)($project['featured_image'] ?? ''),
            'og_type' => 'article',
        ]);
    }

    public static function forAdmin(?string $module = null, array $settings = []): array
    {
        $title = self::formatTitle('Administration', $settings);
        return self::build('Administration', [
            'settings' => $settings,
            'seo_title' => $title,
            'robots' => 'noindex, nofollow',
        ]);
    }
}
