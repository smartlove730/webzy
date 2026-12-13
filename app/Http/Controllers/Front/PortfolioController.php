<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use App\Models\Portfolio;
use App\Models\Page;

/**
 * Controller responsible for listing and showing portfolio projects. Each
 * project showcases a completed case study or previous client engagement.
 */
class PortfolioController extends Controller
{
    /**
     * Display a list of portfolio items.
     */
    public function index(): View
    {
        $projects = Portfolio::where('status', true)->orderBy('project_date', 'desc')->paginate(12);
        $page = Page::where('slug', 'portfolio')->first();
        return view('front.portfolio.index', compact('projects', 'page'));
    }

    /**
     * Display a single portfolio entry.
     */
    public function show(string $slug): View
    {
        $project = Portfolio::where('status', true)->where('slug', $slug)->firstOrFail();
        return view('front.portfolio.show', compact('project'));
    }

    /**
     * Case-study data for each portfolio slug. Returns technologies, features,
     * and the role description used by the case-study Blade template. Only
     * slugs listed here have a published case study.
     */
    private static function caseStudyData(): array
    {
        return [
            'postzy-modern-blog-news-platform' => [
                'technologies' => [
                    'Laravel 10',
                    'PHP 8.1',
                    'MySQL',
                    'Blade Templates',
                    'Vite',
                    'CSS3 / Cinematic UI',
                    'JavaScript',
                    'SEO Tooling',
                ],
                'features' => [
                    'Multi-category article management with rich-text editor',
                    'Automated SEO meta-tag generation for every post',
                    'Dark-mode cinematic front-end design',
                    'Social sharing integrations',
                    'Responsive layout for mobile, tablet, and desktop',
                    'XML sitemap and robots.txt configuration',
                    'Admin CMS for content management',
                    'Newsletter subscription system',
                ],
                'role' => 'Webzy designed and developed Postzy end-to-end as an in-house product. This included UI/UX design, full-stack Laravel development, CMS implementation, SEO setup, and deployment on a Webzy subdomain.',
            ],
        ];
    }

    /**
     * Display a detailed case study for a portfolio project.
     */
    public function caseStudy(string $slug): View
    {
        $project = Portfolio::where('status', true)->where('slug', $slug)->firstOrFail();

        $data = self::caseStudyData();

        if (!isset($data[$slug])) {
            // Fall back to the standard portfolio detail page if no case study exists
            return view('front.portfolio.show', compact('project'));
        }

        $technologies = $data[$slug]['technologies'];
        $features = $data[$slug]['features'];
        $role = $data[$slug]['role'];

        return view('front.portfolio.case-study', compact('project', 'technologies', 'features', 'role'));
    }
}
