<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Seo
{
    public static function url(string $path = ''): string
    {
        return rtrim(config('seo.url'), '/').'/'.ltrim($path, '/');
    }

    public static function text(?string $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode($value ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
    }

    public function forPage(Request $request, array $data = []): array
    {
        $route = $request->route()?->getName();
        $slug = trim($request->path(), '/') ?: 'home';
        $record = match ($route) {
            'services.show' => $data['service'] ?? null,
            'blog.show' => $data['post'] ?? null,
            'portfolio.show', 'portfolio.case-study' => $data['project'] ?? null,
            default => $data['page'] ?? null,
        };
        $defaults = $route === 'services.show'
            ? config('seo.services.'.($record->slug ?? ''), [])
            : config('seo.pages.'.$slug, []);
        $title = self::text($record?->meta_title ?: ($defaults['title'] ?? (($record?->title ?? 'Webzy').' | Webzy')));
        $description = self::text($record?->meta_description ?: ($defaults['description'] ?? ($record?->short_description ?: $record?->description ?: $record?->content ?: config('seo.pages.home.description'))));
        if ($route === 'portfolio.case-study' && $record) {
            $caseStudy = config('seo.case_studies.'.$record->slug, []);
            $title = self::text($caseStudy['title'] ?? ($record->title.' Case Study | Webzy'));
            $description = self::text($caseStudy['description'] ?? ('A Webzy development case study: '.$description));
        }
        $query = [];
        $filtered = false;
        if (in_array($route, ['services', 'portfolio', 'blog'], true)) {
            if ($route === 'blog') {
                foreach (['category', 'tag'] as $key) {
                    if (is_string($request->query($key)) && $request->query($key) !== '') {
                        $query[$key] = $request->query($key);
                        $filtered = true;
                    }
                }
            }
            $page = filter_var($request->query('page'), FILTER_VALIDATE_INT);
            if ($page > 1) {
                $query['page'] = $page;
                $title .= ' - Page '.$page;
            }
        }
        $canonical = self::url($request->path() === '/' ? '' : $request->path());
        if ($query) {
            $canonical .= '?'.http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        }
        $imagePath = match ($route) {
            'blog.show' => $record?->featured_image,
            'services.show', 'portfolio.show', 'portfolio.case-study' => $record?->image,
            default => null,
        };
        if ($imagePath && !is_file(public_path('storage/'.$imagePath))) {
            $imagePath = null;
        }
        $image = $imagePath ? self::url('storage/'.$imagePath) : self::url('WebzyFavicon.png');
        $description = Str::limit($description, 165, '…');
        $organization = ['@type' => 'Organization', '@id' => self::url().'#organization', 'name' => 'Webzy', 'url' => self::url(), 'logo' => self::url('WebzyFavicon.png')];
        $graph = [$organization, ['@type' => 'WebSite', '@id' => self::url().'#website', 'url' => self::url(), 'name' => 'Webzy', 'publisher' => ['@id' => $organization['@id']]]];
        $webpage = ['@type' => match ($route) { 'about' => 'AboutPage', 'contact' => 'ContactPage', 'blog', 'portfolio', 'services' => 'CollectionPage', 'portfolio.case-study' => 'WebPage', default => 'WebPage' }, '@id' => $canonical.'#webpage', 'url' => $canonical, 'name' => $title, 'description' => $description, 'isPartOf' => ['@id' => self::url().'#website']];
        if ($route !== 'home') {
            $crumbs = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => self::url()]];
            $parent = match ($route) { 'blog.show' => 'blog', 'services.show' => 'services', 'portfolio.show' => 'portfolio', 'portfolio.case-study' => 'portfolio', default => null };
            if ($parent) {
                $crumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => ucfirst($parent), 'item' => self::url($parent)];
            }
            $crumbs[] = ['@type' => 'ListItem', 'position' => count($crumbs) + 1, 'name' => $record?->title ?: Str::headline($slug), 'item' => $canonical];
            $graph[] = ['@type' => 'BreadcrumbList', '@id' => $canonical.'#breadcrumb', 'itemListElement' => $crumbs];
            $webpage['breadcrumb'] = ['@id' => $canonical.'#breadcrumb'];
        }
        $graph[] = $webpage;
        if ($route === 'blog.show' && $record) {
            $article = ['@type' => 'BlogPosting', '@id' => $canonical.'#article', 'headline' => self::text($record->title), 'description' => $description, 'mainEntityOfPage' => ['@id' => $webpage['@id']], 'publisher' => ['@id' => $organization['@id']]];
            if ($record->published_at) $article['datePublished'] = $record->published_at->toAtomString();
            if ($record->updated_at) $article['dateModified'] = $record->updated_at->toAtomString();
            if ($imagePath) $article['image'] = [$image];
            if ($record->author?->name) $article['author'] = ['@type' => 'Person', 'name' => $record->author->name];
            $graph[] = $article;
        }
        if ($route === 'services.show' && $record) {
            $graph[] = ['@type' => 'Service', 'name' => $defaults['heading'] ?? $record->title, 'description' => $description, 'url' => $canonical, 'provider' => ['@id' => $organization['@id']], 'mainEntityOfPage' => ['@id' => $webpage['@id']]];
        }
        if ($route === 'portfolio.case-study' && $record) {
            $creativeWork = ['@type' => 'CreativeWork', 'name' => $record->title, 'description' => $description, 'url' => $canonical, 'creator' => ['@id' => $organization['@id']], 'mainEntityOfPage' => ['@id' => $webpage['@id']]];
            if ($record->project_date) $creativeWork['dateCreated'] = $record->project_date;
            if ($record->updated_at) $creativeWork['dateModified'] = $record->updated_at->toAtomString();
            if ($imagePath) $creativeWork['image'] = [$image];
            $graph[] = $creativeWork;
        }
        return compact('title', 'description', 'canonical', 'image', 'graph') + ['type' => $route === 'blog.show' ? 'article' : 'website', 'robots' => $filtered ? 'noindex, follow' : 'index, follow, max-image-preview:large'];
    }
}
