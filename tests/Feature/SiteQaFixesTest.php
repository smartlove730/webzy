<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\FooterContent;
use Database\Seeders\FooterSeeder;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class SiteQaFixesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        $this->assertSame(0, Artisan::call('migrate', ['--force' => true]));
    }

    public function test_contact_page_uses_the_configured_address_and_a_compact_widget(): void
    {
        Setting::create(['key' => 'address', 'value' => 'Configured Contact Address']);
        Setting::create(['key' => 'recaptcha_site_key', 'value' => 'test-key']);

        $this->get('/contact-us')->assertOk()
            ->assertSee('Configured Contact Address')
            ->assertSee('cin-enquiry-fields')
            ->assertSee('data-size="compact"', false)
            ->assertDontSee('cin-reveal-right');
    }

    public function test_contact_does_not_invent_an_address_when_none_is_configured(): void
    {
        $this->get('/contact-us')->assertOk()
            ->assertDontSee('123 Innovation Drive');
    }

    public function test_existing_footer_links_and_stock_copy_are_normalized_without_overwriting_cms_data(): void
    {
        (new FooterSeeder)->run();
        $section = \App\Models\FooterSection::where('title', 'Services')->firstOrFail();
        foreach (FooterContent::SERVICE_LINKS as $legacy => $current) {
            $section->links()->where('url', $current)->update(['url' => $legacy]);
        }

        $company = \App\Models\FooterSection::where('title', 'Company')->firstOrFail();
        $company->update(['content' => '<p>Hello. Based in Sector 75, Mohali, we serve clients across India and around the world.</p>']);

        $response = $this->get('/contact-us')->assertOk()
            ->assertSee('Hello. We serve clients across India')
            ->assertDontSee('Sector 75');
        foreach (FooterContent::SERVICE_LINKS as $legacy => $current) {
            $response->assertDontSee($legacy, false);
            $response->assertSee(url($current), false);
        }
        $this->assertDatabaseHas('footer_links', ['url' => '/services#e-commerce-solutions']);
        $external = 'https://example.com/services#e-commerce-solutions';
        $this->assertSame($external, FooterContent::serviceLink($external));
    }

    public function test_faq_uses_native_disclosure_controls(): void
    {
        $this->get('/faqs')->assertOk()
            ->assertSee('<details class="faq-item cin-glass-panel" name="webzy-faq">', false)
            ->assertSee('<summary class="faq-question">', false);
    }

    public function test_portfolio_overview_and_case_study_have_distinct_metadata(): void
    {
        (new PortfolioSeeder)->run();
        $slug = 'postzy-modern-blog-news-platform';

        $this->get('/portfolio')->assertOk()
            ->assertSee('Postzy: Social Publishing &amp; Scheduling', false)
            ->assertSee('Webzy-owned product')
            ->assertDontSee('Modern Blog &amp; News Platform', false);
        $overview = $this->get('/portfolio/'.$slug)->assertOk()
            ->assertSee('<title>Postzy Social Publishing Platform | Webzy Portfolio</title>', false)
            ->assertSee('https://postzy.webzy.co.in/', false)
            ->assertDontSee('portfolio/postzy.jpg', false);
        $study = $this->get('/portfolio/'.$slug.'/case-study')->assertOk()
            ->assertSee('<title>Postzy Social Scheduling: Development Case Study | Webzy</title>', false)
            ->assertSee('Schedule posts for future publishing')
            ->assertSee('https://postzy.webzy.co.in/', false)
            ->assertDontSee('Multi-category article management');
        $this->assertDatabaseHas('portfolio', ['slug' => $slug, 'client_name' => 'Postzy']);

        preg_match('/<meta name="description" content="([^"]+)"/', $overview->getContent(), $overviewMeta);
        preg_match('/<meta name="description" content="([^"]+)"/', $study->getContent(), $studyMeta);
        $this->assertNotEmpty($overviewMeta[1]);
        $this->assertNotEmpty($studyMeta[1]);
        $this->assertNotSame($overviewMeta[1], $studyMeta[1]);
    }

    public function test_legacy_postzy_urls_redirect_to_the_live_product(): void
    {
        foreach (['/postzy', '/index.php/postzy'] as $legacyUrl) {
            $this->get($legacyUrl)->assertStatus(301)->assertRedirect('https://postzy.webzy.co.in');
        }
    }

    public function test_legacy_maintenance_route_is_not_registered(): void
    {
        $uris = collect(app('router')->getRoutes()->getRoutes())->map->uri();
        $this->assertNotContains('clear-cache', $uris);
    }
}
