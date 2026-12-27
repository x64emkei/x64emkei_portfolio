<?php
declare(strict_types=1);

namespace App\Renderers;

use App\Models\Project;
use App\Models\Article;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Certification;
use App\Models\Achievement;
use App\Models\Notification;
use App\Models\SocialLink;
use App\Models\Media;
use App\Models\TechStackItem;
use App\Services\MarkdownRenderer;

/**
 * Dynamic Page Section Renderer
 *
 * Resolves live relational data for each configured section and renders its
 * dedicated template under app/Views/public/sections/{template_type}.php.
 */
final class PageSectionRenderer
{
    private string $sectionsViewDir;
    private array $profile;
    private array $settings;

    public function __construct(array $profile = [], array $settings = [])
    {
        $this->sectionsViewDir = dirname(__DIR__) . '/Views/public/sections';
        $this->profile = $profile;
        $this->settings = $settings;
    }

    public function renderAll(array $sections): string
    {
        $output = '';
        foreach ($sections as $section) {
            $output .= $this->render($section);
        }
        return $output;
    }

    public function render(array $section): string
    {
        $type = (string)($section['template_type'] ?? 'custom_content');
        $templateFile = $this->sectionsViewDir . '/' . basename($type) . '.php';
        if (!file_exists($templateFile)) {
            $templateFile = $this->sectionsViewDir . '/custom_content.php';
        }

        $config = is_array($section['config'] ?? null) ? $section['config'] : [];
        $imagePath = trim((string)($section['media_file_path'] ?? $section['image_url'] ?? ''));
        $imageSrc = $imagePath !== ''
            ? (preg_match('#^https?://#i', $imagePath) ? $imagePath : asset($imagePath))
            : '';

        $ctx = [
            'section' => $section,
            'config' => $config,
            'variant' => (string)($section['layout_variant'] ?? 'default'),
            'profile' => $this->profile,
            'settings' => $this->settings,
            'imageSrc' => $imageSrc,
            'imageAlt' => (string)($section['media_alt_text'] ?? $section['title'] ?? ''),
            'bodyHtml' => MarkdownRenderer::render((string)($section['body_markdown'] ?? '')),
            'blockHtml' => MarkdownRenderer::render((string)($section['block_markdown'] ?? '')),
        ];

        $this->hydrateData($type, $config, $ctx);

        // Optional hide-when-empty guard for announcements
        if ($type === 'announcements' && !empty($config['hide_when_empty']) && empty($ctx['notifications'])) {
            return '';
        }

        extract($ctx, EXTR_SKIP);
        ob_start();
        include $templateFile;
        return (string)ob_get_clean();
    }

    private function hydrateData(string $type, array $config, array &$ctx): void
    {
        try {
            switch ($type) {
                case 'featured_projects':
                    $mode = (string)($config['selection_mode'] ?? 'featured');
                    $limit = max(1, min(12, (int)($config['limit'] ?? 3)));
                    if ($mode === 'manual' && !empty($config['project_ids'])) {
                        $ctx['projects'] = array_slice(Project::getPublishedByIds((array)$config['project_ids']), 0, $limit);
                    } elseif ($mode === 'latest') {
                        $ctx['projects'] = array_slice(Project::getPublished('all'), 0, $limit);
                    } else {
                        $featured = Project::getFeaturedPublished($limit);
                        $ctx['projects'] = !empty($featured) ? $featured : array_slice(Project::getPublished('all'), 0, $limit);
                    }
                    break;

                case 'project_grid':
                    $ctx['projects'] = Project::getPublished('all');
                    $ctx['categories'] = Project::CATEGORIES;
                    break;

                case 'article_listing':
                    $source = (string)($config['source'] ?? 'journal');
                    $limit = max(1, min(12, (int)($config['limit'] ?? 3)));
                    $featuredOnly = !empty($config['featured_only']);
                    $articles = [];
                    if ($source === 'both') {
                        $j = $featuredOnly
                            ? Article::getFeaturedByPublication(Article::PUB_JOURNAL, $limit)
                            : Article::getPublishedByPublication(Article::PUB_JOURNAL, $limit);
                        $t = $featuredOnly
                            ? Article::getFeaturedByPublication(Article::PUB_TECHNOJOURNAL, $limit)
                            : Article::getPublishedByPublication(Article::PUB_TECHNOJOURNAL, $limit);
                        $articles = array_merge($j, $t);
                        usort($articles, static fn(array $a, array $b): int =>
                            strcmp((string)($b['published_at'] ?? $b['created_at']), (string)($a['published_at'] ?? $a['created_at']))
                        );
                        $articles = array_slice($articles, 0, $limit);
                    } else {
                        $pub = ($source === Article::PUB_TECHNOJOURNAL) ? Article::PUB_TECHNOJOURNAL : Article::PUB_JOURNAL;
                        $articles = $featuredOnly
                            ? Article::getFeaturedByPublication($pub, $limit)
                            : Article::getPublishedByPublication($pub, $limit);
                    }
                    $ctx['articles'] = $articles;
                    $ctx['articleSource'] = $source;
                    break;

                case 'timeline':
                    $source = (string)($config['source'] ?? 'experience');
                    $ctx['timelineSource'] = $source;
                    if ($source === 'education') {
                        $ctx['timelineItems'] = Education::getPublished();
                    } elseif ($source === 'experience') {
                        $ctx['timelineItems'] = Experience::getPublished();
                    } else {
                        $ctx['timelineItems'] = is_array($config['custom_items'] ?? null) ? $config['custom_items'] : [];
                    }
                    break;

                case 'stats_highlights':
                    $stats = [];
                    if (!empty($config['show_auto_stats'])) {
                        $stats[] = ['value' => (string)Project::count('`is_published` = 1'), 'label' => 'Published Projects', 'note' => 'Work'];
                        $stats[] = ['value' => (string)Article::countPublishedByPublication(Article::PUB_JOURNAL), 'label' => 'Journal Entries', 'note' => 'Editorial'];
                        $stats[] = ['value' => (string)Article::countPublishedByPublication(Article::PUB_TECHNOJOURNAL), 'label' => 'TechnoJournal Articles', 'note' => 'Tech'];
                        $stats[] = ['value' => (string)Certification::count('`is_published` = 1'), 'label' => 'Certifications', 'note' => 'Verified'];
                    }
                    if (!empty($config['custom_items']) && is_array($config['custom_items'])) {
                        $stats = array_merge($stats, $config['custom_items']);
                    }
                    $ctx['statsItems'] = $stats;
                    break;

                case 'skills_matrix':
                    $ctx['skillsGrouped'] = Skill::getPublishedGrouped();
                    break;

                case 'credentials':
                    $source = (string)($config['source'] ?? 'both');
                    $ctx['credentialSource'] = $source;
                    $ctx['certifications'] = in_array($source, ['both', 'certifications'], true) ? Certification::getPublished() : [];
                    $ctx['achievements'] = in_array($source, ['both', 'achievements'], true) ? Achievement::getPublished() : [];
                    break;

                case 'gallery':
                    $mediaIds = array_map('intval', (array)($config['media_ids'] ?? []));
                    $items = [];
                    foreach ($mediaIds as $mid) {
                        if ($mid > 0) {
                            $m = Media::find($mid);
                            if ($m) {
                                $items[] = $m;
                            }
                        }
                    }
                    $ctx['galleryItems'] = $items;
                    break;

                case 'announcements':
                    $limit = max(1, min(10, (int)($config['limit'] ?? 4)));
                    $ctx['notifications'] = Notification::getPublicActive($limit);
                    break;

                case 'contact_info':
                    $ctx['socialLinks'] = SocialLink::getPublished();
                    break;

                case 'tech_stack':
                    $highlightedOnly = !empty($config['highlighted_only']);
                    $ctx['techItems'] = TechStackItem::getEnabled($highlightedOnly);
                    $ctx['techGrouped'] = TechStackItem::getEnabledGrouped($highlightedOnly);
                    break;
            }
        } catch (\Throwable) {
            // Keep graceful empty defaults when a section query fails
        }
    }
}
