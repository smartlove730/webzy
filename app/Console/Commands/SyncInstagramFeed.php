<?php

namespace App\Console\Commands;

use App\Support\InstagramFeed;
use Illuminate\Console\Command;
use Throwable;

class SyncInstagramFeed extends Command
{
    protected $signature = 'instagram:sync-webzy';
    protected $description = 'Refresh the private homepage media snapshot for @webzyllc';

    public function handle(InstagramFeed $feed): int
    {
        $pageToken = config('services.instagram_feed.facebook_page_token');
        $facebook = is_string($pageToken) && trim($pageToken) !== '';
        $token = $facebook ? $pageToken : config('services.instagram_feed.token');
        if (!is_string($token) || trim($token) === '') {
            $this->warn('Instagram feed is not configured.');
            return self::FAILURE;
        }

        try {
            $count = $feed->sync(trim($token), $facebook);
        } catch (Throwable) {
            // Do not log request details or provider responses, which may contain credentials.
            $this->error('Instagram sync failed. Check the Webzy token, permission and account. The prior snapshot was kept.');
            return self::FAILURE;
        }

        $this->info("Saved {$count} Instagram posts.");
        return self::SUCCESS;
    }
}
