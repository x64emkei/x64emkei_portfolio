<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Registry of reusable Page Builder section templates.
 *
 * Keeps content structure flexible through typed fields while preserving
 * consistent visual rules across the x64emkei website.
 */
final class SectionTemplateRegistry
{
    public static function all(): array
    {
        return [
            'hero' => [
                'label' => 'Hero / Welcome',
                'description' => 'Primary introduction banner with optional portrait, status line, and CTA buttons.',
                'variants' => ['split' => 'Split with Image', 'editorial' => 'Centered Editorial', 'minimal' => 'Minimal Statement'],
                'fields' => ['eyebrow', 'status_text', 'primary_cta_label', 'primary_cta_url', 'secondary_cta_label', 'secondary_cta_url', 'body_markdown', 'image'],
            ],
            'text_biography' => [
                'label' => 'Text & Biography',
                'description' => 'Structured prose section or owner biography synced with Personal Information.',
                'variants' => ['split' => 'Text + Portrait', 'editorial' => 'Reading Column', 'panel' => 'Bordered Panel'],
                'fields' => ['use_profile_bio', 'show_avatar', 'body_markdown', 'image'],
            ],
            'image_text' => [
                'label' => 'Image & Text',
                'description' => 'Two-column split pairing a selected Media Library image with prose and optional CTA.',
                'variants' => ['image-left' => 'Image Left', 'image-right' => 'Image Right'],
                'fields' => ['image', 'image_caption', 'body_markdown', 'cta_label', 'cta_url'],
            ],
            'featured_projects' => [
                'label' => 'Featured Projects',
                'description' => 'Showcase selected, featured, or latest projects reused from the Work collection.',
                'variants' => ['cards' => 'Card Grid', 'list' => 'Index List'],
                'fields' => ['selection_mode', 'project_ids', 'limit', 'show_empty'],
            ],
            'project_grid' => [
                'label' => 'Project Grid',
                'description' => 'Full filterable portfolio grid displaying all published Work items.',
                'variants' => ['cards' => 'Card Grid', 'list' => 'Detailed List'],
                'fields' => ['show_filters'],
            ],
            'article_listing' => [
                'label' => 'Article Listing',
                'description' => 'Latest or featured entries pulled directly from Journal or TechnoJournal.',
                'variants' => ['editorial' => 'Editorial List', 'cards' => 'Article Cards'],
                'fields' => ['source', 'limit', 'featured_only', 'cta_label', 'cta_url'],
            ],
            'timeline' => [
                'label' => 'Timeline',
                'description' => 'Chronological entries from Education, Experience, or custom timeline items.',
                'variants' => ['default' => 'Vertical Rules', 'compact' => 'Compact Rows'],
                'fields' => ['source', 'custom_items'],
            ],
            'stats_highlights' => [
                'label' => 'Statistics & Highlights',
                'description' => 'Live site telemetry metrics and/or custom highlighted numbers.',
                'variants' => ['grid' => 'Metric Grid', 'strip' => 'Horizontal Strip'],
                'fields' => ['show_auto_stats', 'custom_items'],
            ],
            'skills_matrix' => [
                'label' => 'Skills & Competencies',
                'description' => 'Grouped technical skills loaded dynamically from Content Management.',
                'variants' => ['default' => 'Two-Column Directory', 'compact' => 'Compact Badges'],
                'fields' => [],
            ],
            'credentials' => [
                'label' => 'Certifications & Achievements',
                'description' => 'Displays certifications, awards, and recognitions from Content Management.',
                'variants' => ['default' => 'Structured Cards', 'list' => 'Hairline List'],
                'fields' => ['credential_source'],
            ],
            'gallery' => [
                'label' => 'Gallery',
                'description' => 'Responsive image gallery powered by selected assets from the Media Library.',
                'variants' => ['grid-3' => '3-Column Grid', 'grid-2' => '2-Column Grid'],
                'fields' => ['media_ids'],
            ],
            'announcements' => [
                'label' => 'Announcements',
                'description' => 'Displays active publication notifications and manual site announcements.',
                'variants' => ['default' => 'Notice Strip', 'cards' => 'Highlight Cards'],
                'fields' => ['limit', 'hide_when_empty'],
            ],
            'contact_info' => [
                'label' => 'Contact Information',
                'description' => 'Shows email, location, availability, and verified social profiles.',
                'variants' => ['default' => 'Full Directory', 'compact' => 'Compact Strip'],
                'fields' => ['show_email', 'show_location', 'show_social', 'cta_label', 'cta_url'],
            ],
            'contact_form' => [
                'label' => 'Contact Form',
                'description' => 'Protected CSRF + honeypot + rate-limited inquiry form connected to Admin Inbox.',
                'variants' => ['default' => 'Standard Form'],
                'fields' => ['body_markdown'],
            ],
            'custom_content' => [
                'label' => 'Custom Content',
                'description' => 'Markdown block and/or a linked Reusable Content block.',
                'variants' => ['default' => 'Open Prose', 'callout' => 'Crimson Callout', 'bordered' => 'Bordered Box'],
                'fields' => ['reusable_block_id', 'body_markdown', 'image'],
            ],
            'tech_stack' => [
                'label' => 'Technology Stack (Built With)',
                'description' => 'Displays verified technologies, tools, and open-source software powering x64emkei.',
                'variants' => ['grouped' => 'Grouped Editorial Credits', 'compact' => 'Compact Logo Grid'],
                'fields' => ['show_descriptions', 'highlighted_only'],
            ],
        ];
    }

    public static function exists(string $type): bool
    {
        return array_key_exists($type, self::all());
    }

    public static function get(string $type): ?array
    {
        return self::all()[$type] ?? null;
    }

    public static function parseConfigFromPost(string $type, array $post): array
    {
        $config = [];
        switch ($type) {
            case 'hero':
                $config = [
                    'eyebrow' => trim((string)($post['cfg_eyebrow'] ?? '')),
                    'status_text' => trim((string)($post['cfg_status_text'] ?? '')),
                    'primary_cta_label' => trim((string)($post['cfg_primary_cta_label'] ?? '')),
                    'primary_cta_url' => trim((string)($post['cfg_primary_cta_url'] ?? '')),
                    'secondary_cta_label' => trim((string)($post['cfg_secondary_cta_label'] ?? '')),
                    'secondary_cta_url' => trim((string)($post['cfg_secondary_cta_url'] ?? '')),
                ];
                break;

            case 'text_biography':
                $config = [
                    'use_profile_bio' => !empty($post['cfg_use_profile_bio']),
                    'show_avatar' => !empty($post['cfg_show_avatar']),
                ];
                break;

            case 'image_text':
                $config = [
                    'image_caption' => trim((string)($post['cfg_image_caption'] ?? '')),
                    'cta_label' => trim((string)($post['cfg_cta_label'] ?? '')),
                    'cta_url' => trim((string)($post['cfg_cta_url'] ?? '')),
                ];
                break;

            case 'featured_projects':
                $mode = (string)($post['cfg_selection_mode'] ?? 'featured');
                if (!in_array($mode, ['featured', 'latest', 'manual'], true)) {
                    $mode = 'featured';
                }
                $ids = array_values(array_unique(array_filter(
                    array_map('intval', (array)($post['cfg_project_ids'] ?? [])),
                    static fn(int $id): bool => $id > 0
                )));
                $config = [
                    'selection_mode' => $mode,
                    'project_ids' => $ids,
                    'limit' => max(1, min(12, (int)($post['cfg_limit'] ?? 3))),
                    'show_empty' => !empty($post['cfg_show_empty']),
                ];
                break;

            case 'project_grid':
                $config = ['show_filters' => !empty($post['cfg_show_filters'])];
                break;

            case 'article_listing':
                $source = (string)($post['cfg_source'] ?? 'journal');
                if (!in_array($source, ['journal', 'technojournal', 'both'], true)) {
                    $source = 'journal';
                }
                $config = [
                    'source' => $source,
                    'limit' => max(1, min(12, (int)($post['cfg_limit'] ?? 3))),
                    'featured_only' => !empty($post['cfg_featured_only']),
                    'cta_label' => trim((string)($post['cfg_cta_label'] ?? '')),
                    'cta_url' => trim((string)($post['cfg_cta_url'] ?? '')),
                ];
                break;

            case 'timeline':
                $source = (string)($post['cfg_source'] ?? 'experience');
                if (!in_array($source, ['education', 'experience', 'custom'], true)) {
                    $source = 'experience';
                }
                $customItems = self::parseLineItems((string)($post['cfg_custom_items'] ?? ''), ['title', 'subtitle', 'period', 'description']);
                $config = ['source' => $source, 'custom_items' => $customItems];
                break;

            case 'stats_highlights':
                $customItems = self::parseLineItems((string)($post['cfg_custom_items'] ?? ''), ['value', 'label', 'note']);
                $config = [
                    'show_auto_stats' => !empty($post['cfg_show_auto_stats']),
                    'custom_items' => $customItems,
                ];
                break;

            case 'credentials':
                $source = (string)($post['cfg_credential_source'] ?? 'both');
                if (!in_array($source, ['both', 'certifications', 'achievements'], true)) {
                    $source = 'both';
                }
                $config = ['source' => $source];
                break;

            case 'gallery':
                $mediaIds = array_values(array_unique(array_filter(
                    array_map('intval', (array)($post['cfg_media_ids'] ?? [])),
                    static fn(int $id): bool => $id > 0
                )));
                $config = ['media_ids' => $mediaIds];
                break;

            case 'announcements':
                $config = [
                    'limit' => max(1, min(10, (int)($post['cfg_limit'] ?? 4))),
                    'hide_when_empty' => !empty($post['cfg_hide_when_empty']),
                ];
                break;

            case 'contact_info':
                $config = [
                    'show_email' => !empty($post['cfg_show_email']),
                    'show_location' => !empty($post['cfg_show_location']),
                    'show_social' => !empty($post['cfg_show_social']),
                    'cta_label' => trim((string)($post['cfg_cta_label'] ?? '')),
                    'cta_url' => trim((string)($post['cfg_cta_url'] ?? '')),
                ];
                break;

            case 'tech_stack':
                $config = [
                    'show_descriptions' => !empty($post['cfg_show_descriptions']),
                    'highlighted_only' => !empty($post['cfg_highlighted_only']),
                ];
                break;

            default:
                $config = [];
                break;
        }
        return $config;
    }

    /**
     * Parses pipe-delimited lines (one item per line) into associative arrays.
     * Example: "2024 - Present | Lead Developer | Acme Corp | Built core API"
     */
    private static function parseLineItems(string $raw, array $keys): array
    {
        $lines = preg_split('/\r?\n/', trim($raw)) ?: [];
        $items = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line));
            $row = [];
            foreach ($keys as $i => $key) {
                $row[$key] = $parts[$i] ?? '';
            }
            $items[] = $row;
        }
        return $items;
    }
}
