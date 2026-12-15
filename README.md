<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Webzy Local Setup

1. Install PHP 8.1+ with required extensions (`mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `curl`, `zip`).
2. Install Composer 2.6+.
3. Install project dependencies:

   ```bash
   composer update
   ```

4. Copy environment file and generate the app key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Run migrations and seeders:

   ```bash
   php artisan migrate --seed
   ```

### Deployment maintenance

After deploying new code, rebuild any production Laravel caches from the deployed release directory using the same PHP CLI version as the site. In particular, changes under `config/` do not appear while the old config cache is active:

```bash
php artisan config:cache
php artisan view:cache
```

Smoke-test a changed URL on the live site. For service and guide changes, check that the page shows its new copy and that its links land on the expected pages. Avoid clearing the entire application cache just to refresh config or views. Do not expose deployment maintenance through a public web route.

### Composer troubleshooting

- If Composer reports lock file mismatch, regenerate the lock file:

  ```bash
  composer update
  ```

- If your environment uses a restrictive proxy and `composer update` fails with `CONNECT tunnel failed`, ensure the proxy allows HTTPS `CONNECT` traffic to:
  - `repo.packagist.org`
  - `api.github.com`

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

### Homepage Instagram feed

Use the dedicated **Webzy Website Feed** Meta app, not the Wapi app. On recent Meta apps, choose **Instagram API with Facebook Login**, not Unified Login. The feed does not need ads, messages, comments, publishing, or a webhook.

1. In [Meta Graph API Explorer](https://developers.facebook.com/tools/explorer/), select **Webzy Website Feed**. Generate a Facebook User access token with `instagram_basic`, `pages_read_engagement`, and `pages_show_list` (to look up the linked Webzy Page). Select only the Webzy Page and @webzyllc if Meta asks which assets to share. Do not select a bundled permissions set or the Unified Login template.
2. In the Explorer, use the user token to GET `781692151704535?fields=id,name,access_token,instagram_business_account{id,username}`. Confirm the result is the Webzy Facebook Page and its linked Instagram username is `webzyllc`. Save **that Page's** `access_token` in hosting secrets or server-only `.env` as `WEBZY_FACEBOOK_PAGE_ACCESS_TOKEN`. Never save the Facebook user token here or send any token in chat. Check the lifetime in Meta's Access Token Debugger; use a Page token derived from a long-lived user token for ongoing operation.
3. From the deployed Laravel project, run `php artisan config:cache` followed by `php artisan instagram:sync-webzy`. It should report the number of saved posts. Run Laravel's scheduler every minute (`php artisan schedule:run`); the feed refreshes hourly.

The website verifies that the token represents the configured Webzy Facebook Page (set `WEBZY_FACEBOOK_PAGE_ID` only if that Page changes) and refuses to sync an account other than @webzyllc. Existing Instagram Login integrations can still use `WEBZY_INSTAGRAM_ACCESS_TOKEN` if the Facebook Page token is not set. Only the Page token takes precedence if both are present; the sync fails closed if it is wrong.

Keep `storage/app` private and persistent. The homepage never calls Meta directly. A failed sync retains the last good snapshot; if none is available from the past 48 hours, the section shows a profile link instead of broken or sample posts.
