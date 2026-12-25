<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Profile;
use App\Models\Project;
use App\Models\HardwareNode;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Certification;
use App\Models\Achievement;
use App\Models\Service;
use App\Models\SocialLink;
use App\Models\SiteSetting;
use App\Models\PortfolioSection;
use App\Models\Article;
use App\Services\ViewRenderer;
use App\Services\HttpException;

class HomeController
{
    private function getCommonData(array $include = []): array
    {
        $loadAll = empty($include);
        $needs = static fn(string $key): bool => $loadAll || in_array($key, $include, true);

        $defaultProfile = [
            'full_name' => 'Michael Benedict Ordenes',
            'title' => 'Computer Science Student, IT Enthusiast & Developer',
            'tagline' => 'Architecting resilient software systems and high-performance applications.',
            'bio_short' => 'Computer Science student and systems developer.',
            'bio_full' => '',
            'avatar_url' => 'images/me_2.png',
            'cover_url' => 'images/carousel-workspace.jpg',
            'location' => 'Laguna, Philippines',
            'availability_status' => 'Available for Systems & Web Engineering',
            'resume_url' => '#contact',
            'email' => 'mordenes@acm.org'
        ];

        try { $profile = Profile::get() ?: $defaultProfile; } catch (\Throwable) { $profile = $defaultProfile; }
        $projects = [];
        $hardwareNodes = [];
        $skillsGrouped = [];
        $experiences = [];
        $education = [];
        $certifications = [];
        $achievements = [];
        $services = [];
        $socialLinks = [];
        $latestArticles = [];

        if ($needs('projects')) { try { $projects = Project::getPublished(); } catch (\Throwable) { $projects = []; } }
        if ($needs('hardwareNodes')) { try { $hardwareNodes = HardwareNode::getPublished(); } catch (\Throwable) { $hardwareNodes = []; } }
        if ($needs('skillsGrouped')) { try { $skillsGrouped = Skill::getPublishedGrouped(); } catch (\Throwable) { $skillsGrouped = []; } }
        if ($needs('experiences')) { try { $experiences = Experience::getPublished(); } catch (\Throwable) { $experiences = []; } }
        if ($needs('education')) { try { $education = Education::getPublished(); } catch (\Throwable) { $education = []; } }
        if ($needs('certifications')) { try { $certifications = Certification::getPublished(); } catch (\Throwable) { $certifications = []; } }
        if ($needs('achievements')) { try { $achievements = Achievement::getPublished(); } catch (\Throwable) { $achievements = []; } }
        if ($needs('services')) { try { $services = Service::getPublished(); } catch (\Throwable) { $services = []; } }
        if ($needs('socialLinks')) { try { $socialLinks = SocialLink::getPublished(); } catch (\Throwable) { $socialLinks = []; } }
        try { $settings = SiteSetting::getAllKeyed(); } catch (\Throwable) { $settings = []; }
        try { $sections = PortfolioSection::allKeyed(); } catch (\Throwable) { $sections = []; }
        if ($needs('latestArticles')) { try { $latestArticles = Article::getPublished(3); } catch (\Throwable) { $latestArticles = []; } }
        if ($needs('manifesto')) {
            try { $manifestoArticle = Article::getManifesto() ?: JournalController::getManifestoFallback(); } catch (\Throwable) { $manifestoArticle = JournalController::getManifestoFallback(); }
        } else {
            $manifestoArticle = JournalController::getManifestoFallback();
        }

        $metaTitle = $settings['site_title'] ?? ($profile['full_name'] . ' | ' . $profile['title']);
        $metaDesc = $settings['meta_description'] ?? $profile['tagline'];
        $metaKeywords = $settings['meta_keywords'] ?? 'Michael Benedict Ordenes, x64emkei, developer portfolio';
        $siteUrl = rtrim($settings['primary_domain'] ?? 'https://welcome.x64emkei.dpdns.org', '/');

        return [
            'profile' => $profile,
            'projects' => $projects,
            'hardwareNodes' => $hardwareNodes,
            'skillsGrouped' => $skillsGrouped,
            'experiences' => $experiences,
            'education' => $education,
            'certifications' => $certifications,
            'achievements' => $achievements,
            'services' => $services,
            'socialLinks' => $socialLinks,
            'settings' => $settings,
            'sections' => $sections,
            'latestArticles' => $latestArticles,
            'manifestoArticle' => $manifestoArticle,
            'metaTitle' => $metaTitle,
            'metaDesc' => $metaDesc,
            'metaKeywords' => $metaKeywords,
            'siteUrl' => $siteUrl,
        ];
    }

    public function index(): void
    {
        $data = $this->getCommonData();
        $renderer = new ViewRenderer();
        echo $renderer->render('public.layout', $data);
    }

    public function about(?string $sub = null): void
    {
        $data = $this->getCommonData(['skillsGrouped', 'experiences', 'education', 'certifications', 'achievements', 'manifesto']);
        $data['activeNav'] = 'about';
        $data['activeSub'] = $sub ?? 'biography';
        $renderer = new ViewRenderer();
        echo $renderer->render('public.about', $data);
    }

    public function aboutBiography(): void
    {
        $this->about('biography');
    }

    public function aboutEducation(): void
    {
        $this->about('education');
    }

    public function aboutSkills(): void
    {
        $this->about('skills');
    }

    public function aboutExperience(): void
    {
        $this->about('experience');
    }

    public function aboutCertifications(): void
    {
        $this->about('certifications');
    }

    public function work(?string $sub = null): void
    {
        $data = $this->getCommonData(['projects', 'hardwareNodes', 'services']);
        $data['activeNav'] = 'work';
        $data['activeSub'] = $sub ?? 'projects';
        $renderer = new ViewRenderer();
        echo $renderer->render('public.work', $data);
    }

    public function workProjects(): void
    {
        $this->work('projects');
    }

    public function workServices(): void
    {
        $this->work('services');
    }

    public function workLaboratory(): void
    {
        $this->work('laboratory');
    }

    public function workHardware(): void
    {
        $this->work('hardware');
    }

    public function workOrProject(string $slug): void
    {
        $knownSubsections = ['projects', 'services', 'laboratory', 'hardware', 'interests'];
        if (in_array(strtolower($slug), $knownSubsections, true)) {
            $this->work(strtolower($slug));
            return;
        }

        $this->project($slug);
    }

    public function contact(?string $sub = null): void
    {
        $data = $this->getCommonData(['socialLinks']);
        $data['activeNav'] = 'contact';
        $data['activeSub'] = $sub ?? 'information';
        $renderer = new ViewRenderer();
        echo $renderer->render('public.contact', $data);
    }

    public function contactInformation(): void
    {
        $this->contact('information');
    }

    public function contactInquiry(): void
    {
        $this->contact('inquiry');
    }

    public function contactSocial(): void
    {
        $this->contact('social');
    }

    public function project(string $slug): void
    {
        $project = Project::findBySlug($slug);
        if (!$project || empty($project['is_published'])) {
            throw new HttpException(404, "Project dossier for '{$slug}' could not be located in telemetry archive.");
        }

        $renderer = new ViewRenderer();
        echo $renderer->render('public.project_detail', [
            'project' => $project
        ]);
    }

    public function privacy(): void
    {
        $data = $this->getCommonData(['socialLinks']);
        $data['activeNav'] = 'privacy';
        $data['legalType'] = 'privacy';
        $renderer = new ViewRenderer();
        echo $renderer->render('public.legal', $data);
    }

    public function terms(): void
    {
        $data = $this->getCommonData(['socialLinks']);
        $data['activeNav'] = 'terms';
        $data['legalType'] = 'terms';
        $renderer = new ViewRenderer();
        echo $renderer->render('public.legal', $data);
    }

    public function accessibility(): void
    {
        $data = $this->getCommonData(['socialLinks']);
        $data['activeNav'] = 'accessibility';
        $data['legalType'] = 'accessibility';
        $renderer = new ViewRenderer();
        echo $renderer->render('public.legal', $data);
    }

    public function sitemap(): void
    {
        $data = $this->getCommonData(['projects', 'latestArticles', 'socialLinks']);
        $data['activeNav'] = 'sitemap';
        $data['legalType'] = 'sitemap';
        $renderer = new ViewRenderer();
        echo $renderer->render('public.legal', $data);
    }

    public function sitemapXml(): void
    {
        $appConfig = require dirname(__DIR__, 2) . '/config/app.php';
        $base = rtrim((string) ($appConfig['url'] ?? 'https://welcome.x64emkei.dpdns.org'), '/');

        $urls = [
            url('/'),
            url('about'),
            url('work'),
            url('journal'),
            url('contact'),
            url('privacy'),
            url('terms'),
            url('accessibility'),
        ];

        try {
            foreach (Project::getPublished() as $proj) {
                $urls[] = url('project/' . $proj['slug']);
            }
            foreach (Article::getPublished(100, 0) as $art) {
                $urls[] = url('journal/' . $art['slug']);
            }
        } catch (\Throwable) {
            // Fall back to static primary routes if DB is temporarily unavailable
        }

        header('Content-Type: application/xml; charset=utf-8');
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach (array_unique($urls) as $path) {
            echo "  <url><loc>" . e($base . $path) . "</loc></url>\n";
        }
        echo "</urlset>\n";
    }
}
