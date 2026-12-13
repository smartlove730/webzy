# Local review package

Status: technical fixes prepared locally; the original task is **not fully complete** because no project has all required scope/permission/screenshot evidence. No production deployment or record mutation was performed.

## Prepared changes

- `config/portfolio.php`: explicit review status for all 12 entries and a source-backed Postzy draft. No unknown project is automatically called a demo. Approved classifications require an evidence reference.
- `app/Support/PortfolioContent.php`: retains original records; presents verification notices in public views; gates publication on evidence, permission, complete copy and approved image derivatives.
- `app/Http/Controllers/Front/PortfolioController.php`: shared publication decisions, local-only draft preview, intentional draft noindex and a permanent redirect from the existing case-study URL to its unchanged project URL when the case study is unavailable in production. Unknown case studies return 404 instead of duplicate detail pages.
- `app/Http/Controllers/Front/SitemapController.php`: uses the same publication rule as listing links and the case-study endpoint.
- `app/Support/Seo.php`: exact `[Client Name] Website Development Case Study | Webzy` title independent of old CMS metadata; case-study description, canonical, approved social image and intentional draft noindex. Drafts emit no CreativeWork authorship claim.
- `resources/views/front/portfolio/{index,show,case-study}.blade.php`: verification labels, structured case-study sections, one H1, business/requirements/role/features/technology sections, optional verified outcomes, specific service/contact links and responsive images with descriptive alt text.
- `app/Console/Commands/PreparePortfolioImages.php`: approved local screenshot processing to WebP at widths up to 480/900/1376; keeps originals and aspect ratio, avoids upscaling, produces a manifest for review. No unapproved original artwork was passed off as a screenshot.
- `app/Http/Controllers/Admin/PortfolioController.php` and `resources/views/admin/portfolio/{create,edit}.blade.php`: website URL field and HTTP(S) validation; unchecked active state now saves; an omitted slug on update keeps the current URL. Edit screen shows verification status.
- `app/Models/Portfolio.php`: date/boolean casting for consistent editing.
- `database/seeders/PortfolioSeeder.php`: prevents production sample seeding and existing-record replacement.
- `resources/css/app.css`: fixes newsletter flex input/grid overflow and the oversized header logo on small mobile screens, preserving the existing design.
- `tests/Feature/PortfolioCaseStudyTest.php`, `tests/Feature/ExampleTest.php`, `phpunit.xml`: meaningful publication, metadata, rendering, CMS, image and route tests using a forced in-memory SQLite database.

## Review locations and URLs

Runnable isolated copy: `/tmp/webzy-portfolio-review`.

Local preview: `http://127.0.0.1:8765/portfolio/postzy-modern-blog-news-platform/case-study` when the local server is running. `PORTFOLIO_PREVIEW=true` only works in local/testing environments. The draft intentionally has `noindex, nofollow`, both in HTML and the HTTP header, and is excluded from the sitemap and public case-study listing links.

Existing/proposed production URL: `https://webzy.co.in/portfolio/postzy-modern-blog-news-platform/case-study`. It already exists live with the old unverified implementation. This work has not replaced it. The old blog/news slug is retained to avoid changing indexed URLs.

The patch is based on the current working files, including pre-existing uncommitted work, **not** on Git HEAD. Apply it only in a separate checkout/copy first:

```bash
git apply --check /path/to/changes.patch
git apply /path/to/changes.patch
```

Do not blindly copy the review database, `.env`, vendor tree, fixture data or audit-only screenshots into production. `baseline-sha256.json` records the reviewed file versions. The ZIP includes only changed source files, the reports and selected audit evidence. It excludes credentials and database snapshots.

## Checks and results

See `evidence/check-results.md` for final counts. Browser checks include 320px, 390px and 1440px widths, generated HTML metadata/H1, image loading, horizontal overflow and the links in the main portfolio/case-study flow. Desktop/mobile screenshots and machine-readable observations are included.

The existing live case-study page returned HTTP 200, a self canonical and indexable robots metadata on 20 October 2026. It failed the required title format: `Postzy – Blog & News Platform | Webzy Portfolio`. Its case-study facts were also unverified. No claim is made that the **corrected** page has been published or tested on production.

## Completing the verified case study

1. Record the missing client brief, role, evidence and text/image display permission listed in `portfolio-audit.md`.
2. Update the Postzy configuration with the verified facts, approved requirements and role. Set a confirmed `client` or `in-house` classification with an evidence reference. Keep all unavailable results omitted.
3. Add each approved source screenshot to local `storage/app/public/portfolio/` and add `source`, `alt`, and `approval_reference` to its `screenshots` entry. Run `php artisan portfolio:prepare-images postzy-modern-blog-news-platform` in the local copy. Review and copy the returned width/height/variants entries into the config.
4. Set `facts_verified` and `published` only after that evidence is available. All publication conditions must pass; a flag alone cannot publish an incomplete case study. Preview and rerun the tests/build. Record the content review before deployment.
5. Deploy only after authorization, including rebuilt frontend assets and the approved image derivatives. Refresh the relevant deployment caches under the normal release process. Do not run the portfolio seeder on production.
6. Recheck the exact public URL: HTTP 200, one H1, correct title/description, self canonical, working links/images, no unintended noindex, listing link and sitemap entry. These are post-publication checks still outstanding.

For local PHP in this environment, SQLite was extracted into `/tmp`, without a system install. Commands used:

```bash
cd /tmp/webzy-portfolio-review
PHP_INI_SCAN_DIR=:/tmp/webzy-review-php/conf vendor/bin/phpunit
npm run build
PHP_INI_SCAN_DIR=:/tmp/webzy-review-php/conf php artisan view:cache
# Start from the public directory:
cd public
PHP_INI_SCAN_DIR=:/tmp/webzy-review-php/conf php -S 127.0.0.1:8765 -t . ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
```

## Search Console after publication

No indexing request was made. The corrected case study has not been published, so the prompt's post-publication Search Console condition has not been reached.

After approval, publication and the public checks above, open the authorized `webzy.co.in` property in Google Search Console. Paste the exact case-study URL into URL Inspection, run **Test live URL**, review crawl/indexing eligibility, and use **Request indexing** if appropriate. Confirm that the sitemap contains the URL. A request does not guarantee indexing. These steps follow [Google's URL Inspection documentation](https://support.google.com/webmasters/answer/9012289?hl=en).
