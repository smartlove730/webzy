<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use Database\Seeders\ServiceSeeder;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ServiceGuideTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        $this->assertSame(0, Artisan::call('migrate', ['--force' => true]));
        (new ServiceSeeder)->run();
    }

    public function test_priority_services_link_to_their_published_guides_and_enquiry_form(): void
    {
        foreach (config('seo.services') as $service => $copy) {
            if (empty($copy['guides'])) {
                continue;
            }

            foreach ($copy['guides'] as $slug => $label) {
                BlogPost::create([
                    'slug' => $slug,
                    'title' => $label,
                    'content' => '<p>Guide content.</p>',
                    'is_published' => true,
                    'published_at' => now()->subDay(),
                ]);
            }

            $response = $this->get(route('services.show', $service))
                ->assertOk()
                ->assertSeeInOrder([$copy['brief_heading'], $copy['brief'], 'Related guides', $copy['cta']])
                ->assertSee('href="'.route('contact').'"', false);

            foreach ($copy['guides'] as $slug => $label) {
                $response->assertSee($label)->assertSee('href="'.route('blog.show', $slug).'"', false);
                $this->get(route('blog.show', $slug))->assertOk();
            }
        }
    }

    public function test_missing_unpublished_and_scheduled_guides_are_not_linked(): void
    {
        $service = 'custom-website-development';
        $slugs = array_keys(config('seo.services.'.$service.'.guides'));
        foreach ($slugs as $index => $slug) {
            BlogPost::create([
                'slug' => $slug,
                'title' => 'Not public',
                'content' => '<p>Not public.</p>',
                'is_published' => $index === 1,
                'published_at' => $index === 1 ? now()->addDay() : now()->subDay(),
            ]);
        }

        $this->get(route('services.show', $service))->assertOk()->assertDontSee('Related guides');
        $this->get(route('services.show', 'ecommerce-solutions'))->assertOk()->assertDontSee('Related guides');
        $this->get(route('services.show', 'mobile-app-development'))->assertOk()
            ->assertDontSee('Related guides')->assertSee('Start Your Project');
    }
}
