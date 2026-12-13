<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class InstagramFeed
{
    public const HANDLE = 'webzyllc';
    public const PROFILE = 'https://www.instagram.com/'.self::HANDLE.'/';
    private const SNAPSHOT = 'app/instagram/webzyllc.json';

    /** Never call Meta from a page request. Read the most recent successful private snapshot. */
    public function posts(): array
    {
        $path = storage_path(self::SNAPSHOT);
        if (!is_file($path) || filemtime($path) < time() - 48 * 3600) {
            return [];
        }

        $posts = json_decode((string) file_get_contents($path), true);

        return is_array($posts) ? array_slice($posts, 0, 40) : [];
    }

    public function sync(string $token, bool $facebook = false): int
    {
        $version = config('services.instagram_feed.version');
        if (!is_string($version) || !preg_match('/^v[0-9]+\.0$/D', $version)) {
            throw new RuntimeException('Invalid Instagram API version.');
        }

        $client = Http::withToken($token)->acceptJson()->connectTimeout(3)->timeout(8)
            ->withoutRedirecting();
        $base = ($facebook ? 'https://graph.facebook.com/' : 'https://graph.instagram.com/').$version;
        $response = $client->get($base.'/me', [
            'fields' => $facebook ? 'id,instagram_business_account{id,username}' : 'id,user_id,username',
        ]);
        $profile = $response->json();
        if ($facebook) {
            $expectedPage = (string) config('services.instagram_feed.facebook_page_id');
            if (!ctype_digit($expectedPage) || (string) ($profile['id'] ?? '') !== $expectedPage) {
                throw new RuntimeException('The token is not for the configured Facebook Page.');
            }
            $account = $profile['instagram_business_account'] ?? [];
        } else {
            $account = $profile['data'][0] ?? $profile;
        }

        $id = (string) ($account['user_id'] ?? $account['id'] ?? '');
        if (!$response->successful() || !ctype_digit($id) ||
            strtolower((string) ($account['username'] ?? '')) !== self::HANDLE) {
            throw new RuntimeException('Instagram account could not be verified.');
        }

        $posts = [];
        $after = null;
        // Reuse only the cursor, never a URL returned by the API.
        for ($page = 0; $page < 5 && count($posts) < 40; $page++) {
            $query = [
                'fields' => 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp',
                'limit' => 50,
            ];
            if ($after !== null) {
                $query['after'] = $after;
            }

            $response = $client->get($base.'/'.$id.'/media', $query);
            $data = $response->json();
            if (!$response->successful() || !is_array($data['data'] ?? null)) {
                throw new RuntimeException('Instagram media could not be read.');
            }

            foreach ($data['data'] as $media) {
                if (!is_array($media)) {
                    continue;
                }
                $post = $this->normalize($media);
                if ($post !== null) {
                    $posts[$post['url']] = $post;
                }
            }

            $cursor = $data['paging']['cursors']['after'] ?? null;
            if (empty($data['paging']['next']) || !is_string($cursor) || $cursor === '' || $cursor === $after) {
                break;
            }
            $after = $cursor;
        }

        // Keep the prior good snapshot if a partial or malformed response would truncate the feed.
        if ($after !== null && count($posts) < 40 && !empty($data['paging']['next'])) {
            throw new RuntimeException('Instagram pagination did not complete.');
        }
        if ($posts === [] && !empty($data['data'])) {
            throw new RuntimeException('Instagram media could not be normalized.');
        }

        usort($posts, fn (array $a, array $b) => $b['time'] <=> $a['time']);
        $posts = array_slice($posts, 0, 40);
        $path = storage_path(self::SNAPSHOT);
        File::ensureDirectoryExists(dirname($path), 0750);
        File::replace($path, json_encode($posts, JSON_THROW_ON_ERROR), 0640);

        return count($posts);
    }

    private function normalize(array $media): ?array
    {
        $link = is_string($media['permalink'] ?? null) ? parse_url($media['permalink']) : false;
        if ($link === false || ($link['scheme'] ?? '') !== 'https' ||
            !in_array(strtolower($link['host'] ?? ''), ['instagram.com', 'www.instagram.com'], true) ||
            !preg_match('~^/(?:webzyllc/)?(p|reel|tv)/([A-Za-z0-9_-]+)/?$~D', $link['path'] ?? '', $match)) {
            return null;
        }

        $type = $media['media_type'] ?? '';
        $image = $type === 'VIDEO' ? ($media['thumbnail_url'] ?? null) : ($media['media_url'] ?? null);
        if (!is_string($image) || !preg_match('~^https://(?:[a-z0-9-]+\.)*(?:cdninstagram\.com|fbcdn\.net|instagram\.com)/~i', $image)) {
            $image = null;
        }
        $time = is_string($media['timestamp'] ?? null) ? strtotime($media['timestamp']) : false;
        if ($time === false) {
            return null;
        }

        return [
            'url' => 'https://www.instagram.com/'.$match[1].'/'.$match[2].'/',
            'image' => $image,
            'caption' => Str::limit(Str::squish((string) ($media['caption'] ?? '')), 112),
            'label' => match ($type) {'VIDEO' => 'Video', 'CAROUSEL_ALBUM' => 'Carousel', default => 'Post'},
            'time' => $time,
        ];
    }
}
