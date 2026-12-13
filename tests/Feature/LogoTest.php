<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\ThemeSetting;

class LogoTest extends TestCase
{
    public function test_logo_asset_exists_and_has_cropped_dimensions(): void
    {
        $theme = ThemeSetting::first();
        $this->assertNotNull($theme);
        $this->assertNotEmpty($theme->logo_path);

        $path = storage_path('app/public/' . $theme->logo_path);
        $this->assertFileExists($path);

        $info = getimagesize($path);
        $this->assertSame(946, $info[0]);
        $this->assertSame(235, $info[1]);
    }

    public function test_homepage_and_shared_pages_contain_header_and_footer_logo(): void
    {
        $pages = ['/', '/about-us', '/services', '/portfolio', '/blog', '/contact-us'];

        foreach ($pages as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);

            // Assert header logo is rendered with responsive class and aspect ratio attributes
            $response->assertSee('class="header-logo"', false);
            $response->assertSee('width="946"', false);
            $response->assertSee('height="235"', false);

            // Assert fallback brand text exists
            $response->assertSee('brand-text', false);

            // Assert footer brand is rendered
            $response->assertSee('footer-brand', false);
        }
    }
}
