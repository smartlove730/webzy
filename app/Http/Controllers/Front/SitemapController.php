<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Portfolio;
use App\Models\Service;
use App\Support\Seo;

class SitemapController extends Controller
{
    public function __invoke()
    {
        // These are real routes; arbitrary CMS page slugs are not public routes.
        $urls = collect(['', 'about-us', 'services', 'portfolio', 'blog', 'contact-us', 'faqs', 'privacy-policy', 'terms-of-service'])
            ->map(fn ($path) => ['loc' => Seo::url($path), 'lastmod' => null]);
        foreach ([['services', Service::where('status', true)], ['portfolio', Portfolio::where('status', true)], ['blog', BlogPost::published()]] as [$prefix, $query]) {
            foreach ($query->get(['slug', 'updated_at']) as $record) {
                $urls->push(['loc' => Seo::url($prefix.'/'.$record->slug), 'lastmod' => $record->updated_at?->toAtomString()]);
            }
        }

        // Published case studies (currently: Postzy)
        $caseStudySlugs = ['postzy-modern-blog-news-platform'];
        foreach (Portfolio::where('status', true)->whereIn('slug', $caseStudySlugs)->get(['slug', 'updated_at']) as $record) {
            $urls->push(['loc' => Seo::url('portfolio/'.$record->slug.'/case-study'), 'lastmod' => $record->updated_at?->toAtomString()]);
        }

        return response()->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
