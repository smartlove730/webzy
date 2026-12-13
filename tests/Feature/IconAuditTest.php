<?php

namespace Tests\Feature;

use Tests\TestCase;

class IconAuditTest extends TestCase
{
    public function test_services_page_renders_svg_icons(): void
    {
        $response = $this->get('/services');
        $response->assertStatus(200);
        $response->assertSee('cin-feature-icon', false);
        $response->assertSee('cin-svg-icon', false);
    }

    public function test_about_page_uses_svg_icons_and_no_emojis(): void
    {
        $response = $this->get('/about-us');
        $response->assertStatus(200);
        $response->assertSee('cin-svg-icon', false);
        $content = $response->getContent();

        // Ensure emojis are not present
        $this->assertStringNotContainsString('🎯', $content);
        $this->assertStringNotContainsString('🚀', $content);
        $this->assertStringNotContainsString('🤝', $content);
    }

    public function test_contact_page_uses_svg_icons_and_no_lightning_emoji(): void
    {
        $response = $this->get('/contact-us');
        $response->assertStatus(200);
        $response->assertSee('cin-svg-icon', false);
        $content = $response->getContent();
        $this->assertStringNotContainsString('⚡', $content);
    }

    public function test_blog_pages_have_no_mailbox_or_memo_emojis(): void
    {
        $response = $this->get('/blog');
        $response->assertStatus(200);
        $content = $response->getContent();
        $this->assertStringNotContainsString('📮', $content);
        $this->assertStringNotContainsString('✎', $content);
    }
}
