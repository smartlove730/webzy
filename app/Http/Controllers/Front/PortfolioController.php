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
    private const POSTZY_SLUG = 'postzy-modern-blog-news-platform';

    /**
     * Display a list of portfolio items.
     */
    public function index(): View
    {
        $projects = Portfolio::where('status', true)->orderBy('project_date', 'desc')->paginate(12);
        $projects->through(fn (Portfolio $project) => $this->withCurrentProductCopy($project));
        $page = Page::where('slug', 'portfolio')->first();
        return view('front.portfolio.index', compact('projects', 'page'));
    }

    /**
     * Display a single portfolio entry.
     */
    public function show(string $slug): View
    {
        $project = $this->withCurrentProductCopy(Portfolio::where('status', true)->where('slug', $slug)->firstOrFail());
        return view('front.portfolio.show', compact('project'));
    }

    /**
     * The legacy slug and CMS row remain intact, but the public pages should
     * describe the current product, not the former editorial CMS.
     */
    private function withCurrentProductCopy(Portfolio $project): Portfolio
    {
        if ($project->slug !== self::POSTZY_SLUG) {
            return $project;
        }

        return $project->forceFill([
            'title' => 'Postzy: Social Publishing & Scheduling',
            'category' => 'Webzy-owned product',
            'short_description' => 'Plan, schedule and manage social content from one workspace.',
            'description' => '<p>Postzy is a Webzy-owned social publishing platform. It gives teams one workspace to plan content and schedule posts for connected social accounts.</p><p>The goal is to make it easier to coordinate publishing across channels without switching between separate tools for each post.</p>',
            'website_url' => 'https://postzy.webzy.co.in/',
            'meta_title' => 'Postzy Social Publishing Platform | Webzy Portfolio',
            'meta_description' => 'Meet Postzy, a Webzy-owned product for planning and scheduling social posts from one workspace. Visit the live platform.',
            'image' => null, // The CMS image belongs to the former blog platform.
            'client_name' => null,
            'project_date' => null,
            'location' => null,
        ]);
    }

    /**
     * Case-study data shown for published portfolio entries with a case study.
     */
    private static function caseStudyData(): array
    {
        return [
            self::POSTZY_SLUG => [
                'technologies' => [],
                'features' => [
                    'Plan content for connected social accounts',
                    'Schedule posts for future publishing',
                    'Manage social publishing from one workspace',
                ],
                'role' => 'Webzy built Postzy as an in-house product for planning and scheduling social content.',
            ],
        ];
    }

    /**
     * Display a detailed case study for a portfolio project.
     */
    public function caseStudy(string $slug): View
    {
        $project = $this->withCurrentProductCopy(Portfolio::where('status', true)->where('slug', $slug)->firstOrFail());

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
