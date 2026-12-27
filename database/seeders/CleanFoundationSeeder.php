<?php
declare(strict_types=1);

namespace Database\Seeders;

use PDO;

/**
 * Clean Foundation Seeder for x64emkei
 *
 * Clears old portfolio sample data while preserving administrator accounts,
 * uploaded media assets, and core infrastructure configuration.
 * Seeds ONLY the structural foundation (system pages, starter sections,
 * minimal owner profile, and Journal/TechnoJournal categories).
 * Zero dummy articles or sample projects are inserted.
 */
class CleanFoundationSeeder
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function run(bool $resetContent = true): array
    {
        $summary = [
            'cleared_tables' => [],
            'preserved_users' => 0,
            'preserved_media' => 0,
            'pages' => 0,
            'sections' => 0,
            'journal_categories' => 0,
            'technojournal_categories' => 0,
        ];

        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        try {
            if ($resetContent) {
                $tablesToClear = [
                    'notifications',
                    'article_tag_pivot',
                    'articles',
                    'article_categories',
                    'article_tags',
                    'projects',
                    'hardware_nodes',
                    'services',
                    'skills',
                    'education',
                    'experiences',
                    'certifications',
                    'achievements',
                    'social_links',
                    'messages',
                    'page_sections',
                    'pages',
                    'reusable_blocks',
                ];

                foreach ($tablesToClear as $table) {
                    if ($this->tableExists($table)) {
                        $this->pdo->exec("TRUNCATE TABLE `{$table}`");
                        $summary['cleared_tables'][] = $table;
                    }
                }
            }

            $summary['preserved_users'] = (int)$this->pdo->query('SELECT COUNT(*) FROM `users`')->fetchColumn();
            $summary['preserved_media'] = $this->tableExists('media')
                ? (int)$this->pdo->query('SELECT COUNT(*) FROM `media`')->fetchColumn()
                : 0;

            // 1. Core site settings (upsert without destroying custom domain settings)
            $this->seedSettings();

            // 2. Minimal owner profile
            $this->seedProfile();

            // 3. System pages & starter dynamic sections
            $pageIds = $this->seedPages();
            $summary['pages'] = count($pageIds);
            $summary['sections'] = $this->seedStarterSections($pageIds);

            // 4. Separate publication categories
            [$jCount, $tjCount] = $this->seedCategories();
            $summary['journal_categories'] = $jCount;
            $summary['technojournal_categories'] = $tjCount;

            // 5. Accurate Technology Stack & Credits
            $summary['tech_stack'] = $this->seedTechStack();
        } finally {
            $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        }

        return $summary;
    }

    private function tableExists(string $table): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t'
        );
        $stmt->execute([':t' => $table]);
        return (int)$stmt->fetchColumn() > 0;
    }

    private function seedSettings(): void
    {
        $defaults = [
            ['site_brand', 'x64emkei', 'general', 'Primary brand name used in titles and masthead'],
            ['site_title', 'x64emkei', 'general', 'Website identity title'],
            ['site_tagline', 'Personal portfolio, engineering journal, and technology publication.', 'general', 'Default website tagline'],
            ['meta_description', 'Personal portfolio and publishing platform of Michael Benedict Ordenes (x64emkei).', 'seo', 'Default SEO meta description'],
            ['meta_keywords', 'x64emkei, Michael Benedict Ordenes, software development, systems, Journal, TechnoJournal', 'seo', 'Default SEO meta keywords'],
            ['contact_email', 'mordenes@acm.org', 'contact', 'Primary contact email address'],
            ['theme_default', 'dark', 'appearance', 'Default visual theme (dark or light)'],
            ['copyright_text', 'x64emkei', 'general', 'Footer copyright attribution'],
            ['tech_stack_heading', 'Built With', 'general', 'Heading for Website Technology Stack & Credits'],
            ['tech_stack_intro', 'Built with a combination of technologies, tools, and open-source software.', 'general', 'Short introduction for Website Technology Stack & Credits'],
        ];

        $stmt = $this->pdo->prepare(
            "INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`, `description`)
             VALUES (:k, :v, :g, :d)
             ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`), `setting_group` = VALUES(`setting_group`), `description` = VALUES(`description`)"
        );
        foreach ($defaults as [$k, $v, $g, $d]) {
            $stmt->execute([':k' => $k, ':v' => $v, ':g' => $g, ':d' => $d]);
        }

        // Remove legacy navigation JSON so NavigationService regenerates clean 5-item nav
        $this->pdo->prepare("DELETE FROM `site_settings` WHERE `setting_key` = 'site_navigation_json'")->execute();
    }

    private function seedProfile(): void
    {
        $this->pdo->exec('DELETE FROM `profile`');
        $stmt = $this->pdo->prepare(
            "INSERT INTO `profile` (`full_name`, `title`, `tagline`, `bio_short`, `bio_full`, `avatar_url`, `cover_url`, `location`, `availability_status`, `resume_url`, `email`)
             VALUES (:full_name, :title, :tagline, :bio_short, :bio_full, :avatar_url, :cover_url, :location, :availability_status, :resume_url, :email)"
        );
        $stmt->execute([
            ':full_name' => 'Michael Benedict Ordenes',
            ':title' => 'Software Developer & Systems Builder',
            ':tagline' => 'Personal portfolio, engineering notes, and technology publications.',
            ':bio_short' => 'Personal space for projects, reflections, and technical writing.',
            ':bio_full' => 'Edit this biography from the Administration Dashboard under Content Management → Personal Information.',
            ':avatar_url' => 'images/me_2.png',
            ':cover_url' => '',
            ':location' => 'Philippines',
            ':availability_status' => 'Open to collaboration',
            ':resume_url' => '',
            ':email' => 'mordenes@acm.org',
        ]);
    }

    private function seedPages(): array
    {
        $pages = [
            [
                'slug' => 'home',
                'title' => 'Home',
                'subtitle' => 'Welcome to x64emkei',
                'template_key' => 'home',
                'seo_title' => 'x64emkei | Home',
                'seo_description' => 'Personal portfolio, journal, and technology publication of Michael Benedict Ordenes (x64emkei).',
            ],
            [
                'slug' => 'about',
                'title' => 'About',
                'subtitle' => 'Background, education, skills, experience, and credentials.',
                'template_key' => 'about',
                'seo_title' => 'x64emkei | About',
                'seo_description' => 'Profile, biography, education, skills, experience, and achievements of Michael Benedict Ordenes.',
            ],
            [
                'slug' => 'work',
                'title' => 'Work',
                'subtitle' => 'Selected software development, systems, research, and technical projects.',
                'template_key' => 'work',
                'seo_title' => 'x64emkei | Work',
                'seo_description' => 'Portfolio of projects, technical experiments, systems, and research by x64emkei.',
            ],
            [
                'slug' => 'journal',
                'title' => 'Journal',
                'subtitle' => 'Personal reflections, essays, experiences, and editorial writing.',
                'template_key' => 'journal',
                'seo_title' => 'x64emkei | Journal',
                'seo_description' => 'Personal editorial blog and reflections by Michael Benedict Ordenes.',
            ],
            [
                'slug' => 'contact',
                'title' => 'Contact',
                'subtitle' => 'Direct communication channels, profiles, and inquiry form.',
                'template_key' => 'contact',
                'seo_title' => 'x64emkei | Contact',
                'seo_description' => 'Get in touch with Michael Benedict Ordenes (x64emkei).',
            ],
            [
                'slug' => 'technojournal',
                'title' => 'TechnoJournal',
                'subtitle' => 'Software engineering, systems architecture, AI, networking, and technical research.',
                'template_key' => 'technojournal',
                'seo_title' => 'x64emkei | TechnoJournal',
                'seo_description' => 'Technology publication within x64emkei covering programming, systems, AI, networking, and infrastructure.',
            ],
        ];

        $stmt = $this->pdo->prepare(
            "INSERT INTO `pages` (`slug`, `title`, `subtitle`, `template_key`, `seo_title`, `seo_description`, `is_system`, `is_published`)
             VALUES (:slug, :title, :subtitle, :template_key, :seo_title, :seo_description, 1, 1)"
        );

        $ids = [];
        foreach ($pages as $p) {
            $stmt->execute([
                ':slug' => $p['slug'],
                ':title' => $p['title'],
                ':subtitle' => $p['subtitle'],
                ':template_key' => $p['template_key'],
                ':seo_title' => $p['seo_title'],
                ':seo_description' => $p['seo_description'],
            ]);
            $ids[$p['slug']] = (int)$this->pdo->lastInsertId();
        }
        return $ids;
    }

    private function seedStarterSections(array $pageIds): int
    {
        $sections = [
            // HOME
            [
                'page' => 'home',
                'template_type' => 'hero',
                'title' => 'x64emkei',
                'subtitle' => 'Personal Portfolio & Publishing Platform',
                'body_markdown' => 'A personal space for software projects, engineering reflections, and technical writing by Michael Benedict Ordenes.',
                'image_url' => 'images/me_2.png',
                'layout_variant' => 'split',
                'config' => [
                    'eyebrow' => 'Michael Benedict Ordenes',
                    'status_text' => 'Personal Portfolio & Publications',
                    'primary_cta_label' => 'Explore Work',
                    'primary_cta_url' => '/work',
                    'secondary_cta_label' => 'Read TechnoJournal',
                    'secondary_cta_url' => '/technojournal',
                ],
                'order' => 1,
            ],
            [
                'page' => 'home',
                'template_type' => 'featured_projects',
                'title' => 'Featured Projects',
                'subtitle' => 'Selected software builds, technical experiments, and systems work.',
                'body_markdown' => '',
                'image_url' => null,
                'layout_variant' => 'cards',
                'config' => ['selection_mode' => 'featured', 'limit' => 3, 'show_empty' => true],
                'order' => 2,
            ],
            [
                'page' => 'home',
                'template_type' => 'article_listing',
                'title' => 'Recent Journal Entries',
                'subtitle' => 'Personal reflections, notes, and editorial writing.',
                'body_markdown' => '',
                'image_url' => null,
                'layout_variant' => 'editorial',
                'config' => ['source' => 'journal', 'limit' => 3, 'featured_only' => false, 'cta_label' => 'Visit Journal', 'cta_url' => '/journal'],
                'order' => 3,
            ],
            [
                'page' => 'home',
                'template_type' => 'article_listing',
                'title' => 'Recent TechnoJournal Publications',
                'subtitle' => 'Technology articles, systems engineering, programming, and research.',
                'body_markdown' => '',
                'image_url' => null,
                'layout_variant' => 'cards',
                'config' => ['source' => 'technojournal', 'limit' => 3, 'featured_only' => false, 'cta_label' => 'Open TechnoJournal', 'cta_url' => '/technojournal'],
                'order' => 4,
            ],
            [
                'page' => 'home',
                'template_type' => 'announcements',
                'title' => 'Announcements',
                'subtitle' => 'Latest publication updates and site notices.',
                'body_markdown' => '',
                'image_url' => null,
                'layout_variant' => 'default',
                'config' => ['limit' => 4, 'hide_when_empty' => true],
                'order' => 5,
            ],
            [
                'page' => 'home',
                'template_type' => 'contact_info',
                'title' => 'Get in Touch',
                'subtitle' => 'Available for technical discussions, collaborations, and inquiries.',
                'body_markdown' => '',
                'image_url' => null,
                'layout_variant' => 'compact',
                'config' => ['show_email' => true, 'show_location' => true, 'show_social' => true, 'cta_label' => 'Contact Page', 'cta_url' => '/contact'],
                'order' => 6,
            ],

            // ABOUT
            [
                'page' => 'about',
                'template_type' => 'text_biography',
                'title' => 'Biography',
                'subtitle' => 'Personal background and focus areas.',
                'body_markdown' => '',
                'image_url' => 'images/me_2.png',
                'layout_variant' => 'split',
                'config' => ['use_profile_bio' => true, 'show_avatar' => true],
                'order' => 1,
            ],
            [
                'page' => 'about',
                'template_type' => 'timeline',
                'title' => 'Education',
                'subtitle' => 'Academic background and formation.',
                'body_markdown' => '',
                'image_url' => null,
                'layout_variant' => 'default',
                'config' => ['source' => 'education'],
                'order' => 2,
            ],
            [
                'page' => 'about',
                'template_type' => 'skills_matrix',
                'title' => 'Skills & Competencies',
                'subtitle' => 'Languages, systems, tools, and technical disciplines.',
                'body_markdown' => '',
                'image_url' => null,
                'layout_variant' => 'default',
                'config' => [],
                'order' => 3,
            ],
            [
                'page' => 'about',
                'template_type' => 'timeline',
                'title' => 'Experience & Leadership',
                'subtitle' => 'Roles, organizational work, and technical involvement.',
                'body_markdown' => '',
                'image_url' => null,
                'layout_variant' => 'default',
                'config' => ['source' => 'experience'],
                'order' => 4,
            ],
            [
                'page' => 'about',
                'template_type' => 'credentials',
                'title' => 'Certifications & Achievements',
                'subtitle' => 'Verified credentials, awards, and milestones.',
                'body_markdown' => '',
                'image_url' => null,
                'layout_variant' => 'default',
                'config' => ['source' => 'both'],
                'order' => 5,
            ],

            // WORK
            [
                'page' => 'work',
                'template_type' => 'project_grid',
                'title' => 'Projects & Work',
                'subtitle' => 'Software development, academic work, systems, experiments, and research.',
                'body_markdown' => '',
                'image_url' => null,
                'layout_variant' => 'cards',
                'config' => ['show_filters' => true],
                'order' => 1,
            ],

            // CONTACT
            [
                'page' => 'contact',
                'template_type' => 'contact_info',
                'title' => 'Contact Information',
                'subtitle' => 'Direct channels and verified profiles.',
                'body_markdown' => '',
                'image_url' => null,
                'layout_variant' => 'default',
                'config' => ['show_email' => true, 'show_location' => true, 'show_social' => true],
                'order' => 1,
            ],
            [
                'page' => 'contact',
                'template_type' => 'contact_form',
                'title' => 'Send a Message',
                'subtitle' => 'Submit an inquiry directly to the site owner.',
                'body_markdown' => '',
                'image_url' => null,
                'layout_variant' => 'default',
                'config' => [],
                'order' => 2,
            ],
        ];

        $stmt = $this->pdo->prepare(
            "INSERT INTO `page_sections` (`page_id`, `template_type`, `title`, `subtitle`, `body_markdown`, `image_url`, `layout_variant`, `config_json`, `display_order`, `is_enabled`, `visibility`)
             VALUES (:page_id, :template_type, :title, :subtitle, :body_markdown, :image_url, :layout_variant, :config_json, :display_order, 1, 'public')"
        );

        $count = 0;
        foreach ($sections as $s) {
            $pageId = $pageIds[$s['page']] ?? null;
            if (!$pageId) {
                continue;
            }
            $stmt->execute([
                ':page_id' => $pageId,
                ':template_type' => $s['template_type'],
                ':title' => $s['title'],
                ':subtitle' => $s['subtitle'],
                ':body_markdown' => $s['body_markdown'],
                ':image_url' => $s['image_url'],
                ':layout_variant' => $s['layout_variant'],
                ':config_json' => json_encode($s['config'], JSON_UNESCAPED_SLASHES),
                ':display_order' => $s['order'],
            ]);
            $count++;
        }

        return $count;
    }

    private function seedCategories(): array
    {
        $journalCats = [
            ['Reflections', 'reflections', 'Personal reflections, perspective, and thoughtful essays.'],
            ['Essays', 'essays', 'Long-form editorial writing and commentary.'],
            ['Experiences', 'experiences', 'Stories and lessons learned from study, work, and life.'],
            ['Announcements', 'announcements', 'Personal updates and site announcements.'],
            ['Notes', 'notes', 'Short observations, reading notes, and ideas.'],
        ];

        $techCats = [
            ['Technology', 'technology', 'General technology news, analysis, and systems commentary.'],
            ['Software Development', 'software-development', 'Architecture, engineering workflows, and building applications.'],
            ['Artificial Intelligence', 'artificial-intelligence', 'AI systems, practical workflows, evaluation, and ethics.'],
            ['Programming', 'programming', 'Languages, algorithms, patterns, and software craftsmanship.'],
            ['Networking', 'networking', 'Protocols, routing, DNS, VPNs, and private mesh networking.'],
            ['Systems Administration', 'systems-administration', 'Linux, server hardening, automation, and operations.'],
            ['Infrastructure', 'infrastructure', 'Self-hosting, virtualization, containers, and cloud systems.'],
            ['Tutorials and Guides', 'tutorials-and-guides', 'Step-by-step technical guides and practical walkthroughs.'],
            ['Research and Experiments', 'research-and-experiments', 'Technical prototypes, benchmarks, and investigative notes.'],
            ['Technical Insights', 'technical-insights', 'Deep-dive observations and engineering postmortems.'],
        ];

        $stmt = $this->pdo->prepare(
            "INSERT INTO `article_categories` (`publication`, `name`, `slug`, `description`, `display_order`)
             VALUES (:pub, :name, :slug, :desc, :ord)"
        );

        foreach ($journalCats as $i => [$name, $slug, $desc]) {
            $stmt->execute([':pub' => 'journal', ':name' => $name, ':slug' => $slug, ':desc' => $desc, ':ord' => $i + 1]);
        }
        foreach ($techCats as $i => [$name, $slug, $desc]) {
            $stmt->execute([':pub' => 'technojournal', ':name' => $name, ':slug' => $slug, ':desc' => $desc, ':ord' => $i + 1]);
        }

        return [count($journalCats), count($techCats)];
    }

    public function seedTechStack(): int
    {
        if (!$this->tableExists('tech_stack_items')) {
            return 0;
        }

        // Settings defaults (idempotent)
        $settingsStmt = $this->pdo->prepare(
            "INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`, `description`)
             VALUES (:k, :v, 'general', :d)
             ON DUPLICATE KEY UPDATE `setting_value` = COALESCE(NULLIF(`setting_value`, ''), VALUES(`setting_value`))"
        );
        $settingsStmt->execute([
            ':k' => 'tech_stack_heading',
            ':v' => 'Built With',
            ':d' => 'Heading for Website Technology Stack & Credits',
        ]);
        $settingsStmt->execute([
            ':k' => 'tech_stack_intro',
            ':v' => 'Built with a combination of technologies, tools, and open-source software.',
            ':d' => 'Short introduction for Website Technology Stack & Credits',
        ]);

        // Verified stack derived strictly from this repository's actual files & runtime
        $items = [
            ['PHP 8.2+', 'php', 'Backend', 'Server-side application architecture, routing, and PDO data layer.', 'https://www.php.net/', 'php', 1],
            ['MariaDB / MySQL', 'mariadb-mysql', 'Database', 'Relational storage for pages, sections, projects, publications, and notifications.', 'https://mariadb.org/', 'mariadb', 1],
            ['HTML5', 'html5', 'Frontend', 'Semantic document structure and accessible WCAG 2.2 landmarks.', 'https://developer.mozilla.org/en-US/docs/Web/HTML', 'html5', 1],
            ['CSS3', 'css3', 'Frontend', 'Custom properties, CSS Grid, Flexbox, and dark/light theming.', 'https://developer.mozilla.org/en-US/docs/Web/CSS', 'css3', 1],
            ['JavaScript (ES6+)', 'javascript', 'Frontend', 'Lightweight client-side interactions, notifications, and editor controls.', 'https://developer.mozilla.org/en-US/docs/Web/JavaScript', 'javascript', 1],
            ['Apache HTTP Server', 'apache', 'Infrastructure', 'URL rewriting, security headers, compression, and static asset caching.', 'https://httpd.apache.org/', 'apache', 0],
            ['Google Fonts', 'google-fonts', 'Frontend', 'Space Grotesk, Outfit, and JetBrains Mono editorial typography.', 'https://fonts.google.com/', 'googlefonts', 0],
            ['Composer', 'composer', 'Development Tools', 'PSR-4 autoloading specification and development script definitions.', 'https://getcomposer.org/', 'composer', 0],
            ['Git', 'git', 'Development Tools', 'Source control, commit hooks, and deployment workflow.', 'https://git-scm.com/', 'git', 0],
        ];

        $stmt = $this->pdo->prepare(
            "INSERT IGNORE INTO `tech_stack_items`
                (`name`, `slug`, `category`, `description`, `official_url`, `icon_key`, `is_highlighted`, `is_enabled`, `display_order`)
             VALUES
                (:name, :slug, :cat, :desc, :url, :icon, :hl, 1, :ord)"
        );

        $count = 0;
        foreach ($items as $i => [$name, $slug, $cat, $desc, $url, $icon, $hl]) {
            $stmt->execute([
                ':name' => $name,
                ':slug' => $slug,
                ':cat' => $cat,
                ':desc' => $desc,
                ':url' => $url,
                ':icon' => $icon,
                ':hl' => $hl,
                ':ord' => $i + 1,
            ]);
            $count += $stmt->rowCount();
        }

        // Attach Built With section to About page if missing
        if ($this->tableExists('pages') && $this->tableExists('page_sections')) {
            $aboutId = $this->pdo->query("SELECT `id` FROM `pages` WHERE `slug` = 'about' LIMIT 1")->fetchColumn();
            if ($aboutId) {
                $existsStmt = $this->pdo->prepare(
                    "SELECT COUNT(*) FROM `page_sections` WHERE `page_id` = :pid AND `template_type` = 'tech_stack'"
                );
                $existsStmt->execute([':pid' => (int)$aboutId]);
                if ((int)$existsStmt->fetchColumn() === 0) {
                    $insSec = $this->pdo->prepare(
                        "INSERT INTO `page_sections`
                            (`page_id`, `template_type`, `title`, `subtitle`, `body_markdown`, `layout_variant`, `config_json`, `display_order`, `is_enabled`, `visibility`)
                         VALUES
                            (:pid, 'tech_stack', 'Built With', 'Technologies, tools, and open-source software powering x64emkei.', '', 'grouped', :cfg, 6, 1, 'public')"
                    );
                    $insSec->execute([
                        ':pid' => (int)$aboutId,
                        ':cfg' => json_encode(['show_descriptions' => true, 'highlighted_only' => false]),
                    ]);
                }
            }
        }

        return $count;
    }
}
