<?php

namespace App\Support;

final class FooterContent
{
    public const SERVICE_LINKS = [
        '/services#custom-website-development' => '/services/custom-website-development',
        '/services#e-commerce-solutions' => '/services/ecommerce-solutions',
        '/services#mobile-app-development' => '/services/mobile-app-development',
        '/services#ui-ux-design' => '/services/uiux-design',
        '/services#content-management-systems' => '/services/content-management-systems',
        '/services#seo-and-digital-marketing' => '/services/seo-digital-marketing',
    ];

    public static function serviceLink(string $url): string
    {
        $parts = parse_url($url);
        if ($parts === false || isset($parts['query']) ||
            !in_array(strtolower($parts['host'] ?? ''), ['', 'webzy.co.in', 'www.webzy.co.in'], true) ||
            !in_array(strtolower($parts['scheme'] ?? ''), ['', 'http', 'https'], true)) {
            return $url;
        }

        $key = '/'.trim($parts['path'] ?? '', '/').'#'.($parts['fragment'] ?? '');

        return self::SERVICE_LINKS[$key] ?? $url;
    }

    public static function companyDescription(string $html): string
    {
        // Fix the original seeded sentence without overwriting CMS content.
        return str_replace(
            'Based in Sector 75, Mohali, we serve clients across India and around the world.',
            'We serve clients across India and around the world.',
            $html
        );
    }
}
