<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use Database\Seeders\ServiceSeeder;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class BlogNextStepTest extends TestCase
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

    private function publish(string $slug): BlogPost
    {
        return BlogPost::create([
            'slug' => $slug,
            'title' => 'Buyer guide',
            'content' => '<p>Article content unchanged.</p>',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
    }

    public function test_each_targeted_guide_links_to_its_relevant_service(): void
    {
        (new ServiceSeeder)->run();

        foreach (config('blog_next_steps') as $slug => $nextStep) {
            $post = $this->publish($slug);

            $this->get(route('blog.show', $slug))
                ->assertOk()
                ->assertSeeInOrder(['Article content unchanged.', $nextStep['heading'], $nextStep['label']])
                ->assertSee('href="'.route('services.show', $nextStep['service']).'"', false)
                ->assertSee('href="'.route('contact').'"', false);
            $this->get(route('services.show', $nextStep['service']))->assertOk();
            $this->assertSame('<p>Article content unchanged.</p>', $post->fresh()->content);
        }
    }

    public function test_agency_guide_discloses_webzy_ownership_before_the_article(): void
    {
        $slug = 'top-10-best-web-development-agencies-in-india';
        $this->publish($slug);
        $this->get(route('blog.show', $slug))
            ->assertOk()
            ->assertSeeInOrder(['This guide is published by Webzy, which is included below.', 'Article content unchanged.']);
    }

    public function test_unmapped_guides_keep_the_existing_footer(): void
    {
        $this->publish('unmapped-test-article');
        $this->get(route('blog.show', 'unmapped-test-article'))
            ->assertOk()
            ->assertSee('Planning your next website project?')
            ->assertDontSee('This guide is published by Webzy');
    }
}
