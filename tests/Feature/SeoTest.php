<?php

namespace Tests\Feature;

use App\Http\Middleware\SearchIndexing;
use App\Models\BlogPost;
use App\Models\Service;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Tests\TestCase;

class SeoTest extends TestCase
{
    private function requestFor(string $url, string $name): Request
    {
        $request = Request::create($url);
        $route = (new Route('GET', '/', fn () => null))->name($name);
        $request->setRouteResolver(fn () => $route);
        return $request;
    }

    public function test_pagination_has_its_own_canonical_without_tracking_parameters(): void
    {
        $seo = (new Seo)->forPage($this->requestFor('https://www.webzy.co.in/blog?page=2&utm_source=email', 'blog'));
        $this->assertSame('https://webzy.co.in/blog?page=2', $seo['canonical']);
        $this->assertStringContainsString('Page 2', $seo['title']);
        $this->assertStringStartsWith('index', $seo['robots']);
        $first = (new Seo)->forPage($this->requestFor('https://webzy.co.in/blog?page=1', 'blog'));
        $this->assertSame('https://webzy.co.in/blog', $first['canonical']);
    }

    public function test_filtered_archives_are_noindex_and_preserve_pagination(): void
    {
        $seo = (new Seo)->forPage($this->requestFor('https://webzy.co.in/blog?tag=laravel&page=2&utm_source=test', 'blog'));
        $this->assertSame('noindex, follow', $seo['robots']);
        $this->assertSame('https://webzy.co.in/blog?tag=laravel&page=2', $seo['canonical']);
    }

    public function test_blank_cms_metadata_falls_back_to_service_specific_content(): void
    {
        $service = new Service(['slug' => 'ecommerce-solutions', 'title' => 'E-commerce Solutions', 'meta_title' => '', 'meta_description' => null]);
        $seo = (new Seo)->forPage($this->requestFor('https://webzy.co.in/services/ecommerce-solutions', 'services.show'), compact('service'));
        $this->assertSame('Ecommerce Website Development in India | Webzy', $seo['title']);
        $this->assertNotEmpty($seo['description']);
        $this->assertSame('website', $seo['type']);
        $this->assertContains('Service', array_column($seo['graph'], '@type'));
        $service->image = 'services/missing-seo-test-image.jpg';
        $this->assertSame('https://webzy.co.in/WebzyFavicon.png', (new Seo)->forPage($this->requestFor('https://webzy.co.in/services/ecommerce-solutions', 'services.show'), compact('service'))['image']);
        $service->meta_title = 'A title edited in the CMS';
        $this->assertSame($service->meta_title, (new Seo)->forPage($this->requestFor('https://webzy.co.in/services/ecommerce-solutions', 'services.show'), compact('service'))['title']);
    }

    public function test_article_schema_uses_real_dates_and_escapes_script_content(): void
    {
        $post = new BlogPost(['title' => 'Example </script><script>alert(1)</script>', 'slug' => 'example', 'short_description' => 'A useful article.', 'published_at' => '2026-01-01 12:00:00']);
        $post->updated_at = '2026-02-01 12:00:00';
        $post->setRelation('author', null);
        $request = $this->requestFor('https://webzy.co.in/blog/example', 'blog.show');
        $seo = (new Seo)->forPage($request, compact('post'));
        $article = collect($seo['graph'])->firstWhere('@type', 'BlogPosting');
        $this->assertSame($post->published_at->toAtomString(), $article['datePublished']);
        $this->assertArrayNotHasKey('image', $article);
        $this->app->instance('request', $request);
        $html = view('front.partials.seo', compact('post'))->render();
        $this->assertSame(1, substr_count($html, '</script>'));
        $this->assertSame(1, substr_count($html, '<title>'));
        preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $matches);
        $this->assertIsArray(json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR));
    }

    public function test_www_redirect_preserves_path_and_query_and_private_routes_are_noindex(): void
    {
        $middleware = new SearchIndexing;
        $response = $middleware->handle(Request::create('https://www.webzy.co.in/blog?page=2'), fn () => response('ok'));
        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame('https://webzy.co.in/blog?page=2', $response->headers->get('Location'));
        $response = $middleware->handle(Request::create('https://webzy.co.in/login'), fn () => response('ok'));
        $this->assertSame('noindex, nofollow', $response->headers->get('X-Robots-Tag'));
    }

    public function test_sitemap_is_valid_xml_with_escaped_urls(): void
    {
        $html = view('sitemap', ['urls' => collect([['loc' => 'https://webzy.co.in/blog?a=1&b=2', 'lastmod' => null]])])->render();
        $xml = simplexml_load_string($html);
        $this->assertNotFalse($xml);
        $this->assertSame('https://webzy.co.in/blog?a=1&b=2', (string) $xml->url->loc);
        $this->assertCount(0, $xml->url->lastmod);
    }
}
