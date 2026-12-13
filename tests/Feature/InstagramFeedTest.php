<?php

namespace Tests\Feature;

use App\Support\InstagramFeed;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InstagramFeedTest extends TestCase
{
    private string $temporaryStorage;

    protected function setUp(): void
    {
        parent::setUp();
        $this->temporaryStorage = sys_get_temp_dir().'/webzy-ig-'.bin2hex(random_bytes(8));
        $this->app->useStoragePath($this->temporaryStorage);
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'services.instagram_feed.token' => 'test-only-token',
        ]);
        $this->assertSame(0, Artisan::call('migrate', ['--force' => true]));
    }

    protected function tearDown(): void
    {
        if (isset($this->temporaryStorage)) {
            File::deleteDirectory($this->temporaryStorage);
        }
        parent::tearDown();
    }

    private function media(int $n): array
    {
        return [
            'media_type' => $n === 21 ? 'VIDEO' : 'IMAGE',
            'media_url' => 'https://scontent.cdninstagram.com/photo.jpg',
            'thumbnail_url' => 'https://scontent.cdninstagram.com/thumb.jpg',
            'permalink' => 'https://www.instagram.com/p/card'.$n.'/',
            'caption' => 'Caption '.$n,
            'timestamp' => gmdate(DATE_ATOM, 1750000000 + $n),
        ];
    }

    public function test_sync_verifies_account_pages_media_and_renders_two_rows_from_the_snapshot(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'graph.instagram.com/*/me?*' => Http::response(['data' => [['user_id' => '12345', 'username' => 'webzyllc']]]),
            'graph.instagram.com/*/12345/media?*' => Http::sequence()
                ->push(['data' => array_map($this->media(...), range(24, 45)), 'paging' => [
                    'next' => 'https://not-the-api.example/?access_token=ignored',
                    'cursors' => ['after' => 'next-page'],
                ]])
                ->push(['data' => array_map($this->media(...), range(1, 24))]),
        ]);

        $this->assertSame(0, Artisan::call('instagram:sync-webzy'));
        $posts = app(InstagramFeed::class)->posts();
        $this->assertCount(40, $posts);
        $this->assertSame('Caption 45', $posts[0]['caption']);
        $this->assertSame('Caption 6', $posts[39]['caption']);
        $this->assertSame('https://scontent.cdninstagram.com/thumb.jpg', $posts[24]['image']);
        $this->assertStringNotContainsString('test-only-token', json_encode($posts));

        $html = $this->get('/')->assertOk()->getContent();
        $document = new \DOMDocument;
        @$document->loadHTML($html);
        $xpath = new \DOMXPath($document);
        foreach ([['right', 45, 26], ['left', 25, 6]] as [$direction, $first, $last]) {
            $group = "//div[contains(@class, 'ig-feed__track--{$direction}')]/ul[1]/li/a";
            $links = $xpath->query($group);
            $this->assertSame(20, $links->length);
            $this->assertStringContainsString('/card'.$first.'/', $links->item(0)->getAttribute('href'));
            $this->assertStringContainsString('/card'.$last.'/', $links->item(19)->getAttribute('href'));
        }
        $this->assertSame(40, $xpath->query("//ul[@aria-hidden='true']/li/a[@tabindex='-1']")->length);
        $this->assertStringNotContainsString('test-only-token', $html);
        Http::assertSentCount(3);
    }

    public function test_wrong_account_or_failed_refresh_cannot_replace_the_existing_snapshot(): void
    {
        Http::preventStrayRequests();
        Http::fake(['graph.instagram.com/*/me?*' => Http::sequence()
            ->push(['id' => '12345', 'username' => 'wapzy.webzy'])
            ->push(['id' => '12345', 'username' => 'webzyllc']),
            'graph.instagram.com/*/12345/media?*' => Http::response(['error' => ['message' => 'provider error']], 503),
        ]);
        $path = storage_path('app/instagram/webzyllc.json');
        File::ensureDirectoryExists(dirname($path));
        File::put($path, '[{"caption":"previous snapshot"}]');
        $this->assertSame(1, Artisan::call('instagram:sync-webzy'));
        $this->assertSame(1, Artisan::call('instagram:sync-webzy'));
        $this->assertSame('previous snapshot', app(InstagramFeed::class)->posts()[0]['caption']);
        Http::assertSentCount(3);
    }

    public function test_facebook_page_token_reads_only_the_linked_webzy_profile_and_media(): void
    {
        config([
            'services.instagram_feed.facebook_page_token' => 'test-only-page-token',
            'services.instagram_feed.facebook_page_id' => '781692151704535',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'graph.facebook.com/*/me?*' => Http::response([
                'id' => '781692151704535',
                'instagram_business_account' => ['id' => '17841425834751233', 'username' => 'webzyllc'],
            ]),
            'graph.facebook.com/*/17841425834751233/media?*' => Http::response(['data' => [$this->media(1)]]),
        ]);

        $this->assertSame(0, Artisan::call('instagram:sync-webzy'));
        $this->assertSame('Caption 1', app(InstagramFeed::class)->posts()[0]['caption']);
        Http::assertSentCount(2);
        Http::assertSent(fn ($request) =>
            str_contains($request->url(), 'graph.facebook.com') &&
            $request->hasHeader('Authorization', 'Bearer test-only-page-token')
        );
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('Caption 1', $html);
        $this->assertStringNotContainsString('test-only-page-token', $html);
    }

    public function test_facebook_token_from_another_page_or_account_does_not_reach_media(): void
    {
        config(['services.instagram_feed.facebook_page_token' => 'test-only-page-token']);
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*/me?*' => Http::sequence()
            ->push(['id' => '99', 'instagram_business_account' => ['id' => '123', 'username' => 'webzyllc']])
            ->push(['id' => '781692151704535', 'instagram_business_account' => ['id' => '123', 'username' => 'wapzy.webzy']]),
        ]);

        $this->assertSame(1, Artisan::call('instagram:sync-webzy'));
        $this->assertSame(1, Artisan::call('instagram:sync-webzy'));
        $this->assertSame([], app(InstagramFeed::class)->posts());
        Http::assertSentCount(2);
    }

    public function test_homepage_falls_back_to_profile_when_snapshot_is_unavailable(): void
    {
        Http::preventStrayRequests();
        $this->get('/')->assertOk()->assertSee('Follow @webzyllc')
            ->assertDontSee('ig-feed__track--right');
        Http::assertNothingSent();
    }
}
