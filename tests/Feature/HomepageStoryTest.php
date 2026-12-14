<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomepageStoryTest extends TestCase
{
    public function test_homepage_has_the_complete_indexable_story_and_real_product_links(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $html = $response->getContent();
        $this->assertSame(1, preg_match_all('/<h1\b/', $html));
        foreach (['beginning', 'idea', 'design', 'development', 'growth', 'work', 'reality'] as $chapter) {
            $response->assertSee('id="'.$chapter.'"', false);
        }
        $response->assertSee('From an idea', false);
        $response->assertSee('Webzy is a web development agency in Mohali, India.');
        $response->assertSee('Explore custom website development');
        $response->assertSee('SELECTED WEBZY-OWNED PRODUCTS', false);
        $response->assertSee('https://postzy.webzy.co.in', false);
        $response->assertSee(route('contact'), false);
        $response->assertSee(route('services.show', 'uiux-design'), false);
        $response->assertSee('aria-hidden="true"', false);
        $response->assertSee('name="description"', false);
        $response->assertSee('rel="canonical"', false);
        $this->assertStringNotContainsString('cinematic-canvas', $html);
        $this->assertStringNotContainsString('cinematic-pages', $html);
        $this->assertStringNotContainsString('images.unsplash.com', $html);
        $this->assertStringNotContainsString('98%', $html);
        $this->assertStringNotContainsString('150+', $html);
    }

    public function test_homepage_keeps_the_shared_navigation_and_contact_actions(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('id="header-mobile-toggle"', false);
        $response->assertSee('aria-controls="header-mobile-nav"', false);
        $response->assertSee('class="footer-newsletter"', false);
        $response->assertSee(route('newsletter.subscribe'), false);
        $response->assertSee('id="story-chat"', false);
        $response->assertSee('webzy-logo.webp', false);
    }
}
