<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Project;
use App\Models\Article;
use App\Services\SectionTemplateRegistry;
use App\Services\ViewRenderer;

class AppearanceController
{
    public function index(): void
    {
        $pages = Page::allOrdered();
        $sectionsByPage = [];
        foreach ($pages as $p) {
            $sectionsByPage[(int)$p['id']] = PageSection::forPage((int)$p['id'], false);
        }

        $featuredProjects = Project::getFeaturedPublished(12);
        $featuredJournal = Article::getFeaturedByPublication(Article::PUB_JOURNAL, 10);
        $featuredTech = Article::getFeaturedByPublication(Article::PUB_TECHNOJOURNAL, 10);

        $renderer = new ViewRenderer();
        echo $renderer->render('admin.appearance.index', [
            'pages' => $pages,
            'sectionsByPage' => $sectionsByPage,
            'templates' => SectionTemplateRegistry::all(),
            'featuredProjects' => $featuredProjects,
            'featuredJournal' => $featuredJournal,
            'featuredTech' => $featuredTech,
            'pageTitle' => 'Administration',
        ], 'admin.layout');
    }
}
