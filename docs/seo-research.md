# Webzy SEO research and implementation — 9 October 2026

## Research basis and limits

Reviewed the Laravel routes, public templates, controllers, models, CMS settings, existing articles, robots.txt, sitemap, navigation, images, and test setup. Queried current search results for web development, ecommerce, CMS, UI/UX, mobile apps, and local agency services. Confirmed the live CMS address is **Sector 75, Mohali**, not the older Panchkula seed value.

The keyword priorities below are qualitative judgments based on relevance to the actual services, buying intent, existing content, and competitor search-result coverage. They are **not measured search volumes, difficulty scores, rankings, or guaranteed high-performing keywords**. Search Console, analytics, and Keyword Planner data were not available. No invented traffic, CPC, or ranking figures were used.

## Keyword-to-page map

| Page | Primary topic | Supporting terms / intent |
| --- | --- | --- |
| `/` | web development company in India | custom business websites, web design and development |
| `/services` | web design and development services in India | ecommerce, mobile apps, UI/UX, CMS, SEO |
| `/services/custom-website-development` | custom website development services | business website development, responsive web design, web applications |
| `/services/ecommerce-solutions` | ecommerce website development in India | online store development, payment gateway integration, product catalogue |
| `/services/mobile-app-development` | mobile app development services in India | iOS app development, Android apps, cross-platform apps |
| `/services/uiux-design` | UI/UX design services | website and app design, user flows, wireframes, prototypes |
| `/services/content-management-systems` | custom CMS development services | Laravel CMS, WordPress development, content management |
| `/services/seo-digital-marketing` | SEO and digital marketing services in India | technical SEO, on-page SEO, keyword research, content planning |
| `/contact-us` | web development company in Mohali | website development quote, ecommerce project enquiry |
| `/about-us` | Webzy web design and development agency | branded agency research |
| `/portfolio` and project pages | website design and development portfolio | examples, project-specific titles and descriptions |
| `/blog` and articles | web development and SEO guides | website development cost in India, Laravel vs WordPress, ecommerce planning |
| `/faqs` | website development FAQs | costs, timelines, maintenance, process |
| Privacy and terms | branded policy information | clear descriptions; no commercial keyword stuffing |

Distinct service pages retain their existing slugs. Titles, headings, natural body copy, useful project-planning sections and descriptive internal links carry the service topics. CMS metadata remains editable. Existing unique article and portfolio metadata is retained, with content-based fallbacks for empty fields. The unused meta-keywords tag was removed from the shared public head.

## Research sources

- [WebHopers: web development in India](https://www.webhopers.com/web-development-company-india) — evidence of commercial agency intent and related service language, not volume evidence.
- [Ink Web Solutions: web development in Mohali](https://www.inkwebsolutions.com/web-development-company-in-mohali.html) — local commercial intent relevant to Webzy's current address.
- [ScalaCode: ecommerce development](https://www.scalacode.com/ecommerce-web-development-services/) — ecommerce service terminology and buyer needs.
- [WeblineIndia: CMS development](https://www.weblineindia.com/cms-development.html) — CMS development as a distinct service intent.
- [Google: pagination](https://developers.google.com/search/docs/specialty/ecommerce/pagination-and-incremental-page-loading) — separate canonical URLs for paginated pages.
- [Google: sitemaps](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap) — canonical URLs and accurate modification dates.
- [Google: article structured data](https://developers.google.com/search/docs/appearance/structured-data/article) — article headline, dates, author and image fields.
- [Google: descriptions](https://developers.google.com/search/docs/appearance/snippet) — relevant page-specific summaries.

## Changes applied

- Replaced the generic homepage title and description; added the CMS-backed homepage controller and links to all active services.
- Updated six CMS page records and six service records with researched titles and descriptions. Original values are backed up privately under `storage/app/seo-backups/`.
- Added service-specific explanatory sections, planning checklists, clearer headings and internal links to services, projects, FAQs and contact. Added an article-to-services call to action and visible article bylines.
- Unified the public head in `front/partials/seo.blade.php`: description, canonical, robots, Open Graph and Twitter metadata. Missing service images no longer render broken image tags or broken social-preview URLs.
- Added Organization, WebSite, WebPage, BreadcrumbList, Service and BlogPosting JSON-LD. Article dates and authors come from real records. No fabricated reviews, ratings or FAQ rich-result promises.
- Canonicals use `https://webzy.co.in`; preserve archive pagination, strip tracking queries, and retain category/tag parameters on noindexed filtered archives. WWW GET/HEAD requests and `/home` redirect permanently.
- Sitemap now includes the nine real static routes plus active services, active projects and published articles. Removed arbitrary CMS slugs, unrelated subdomain URLs and request-time modification dates. Static entries omit `lastmod`; dynamic records use their actual update date.
- Unpublished/scheduled blog posts and inactive services/projects are excluded from their public detail routes and sitemap. Search engines receive noindex headers on login/admin pages.
- Added lazy image loading to listing cards and related articles. Suppressed the seeded Careers footer link until a matching public route exists.
- Corrected an existing misplaced class brace in `FooterLinkController` that prevented route enumeration. Added the missing PHPUnit test bootstrap.

## Verification

- Crawled all **39 sitemap URLs**: every page returned HTTP 200 and had one H1, one unique title, a nonempty description, the expected canonical, social metadata and parseable JSON-LD.
- Verified the blog page-2 canonical, filtered-archive noindex, WWW and `/home` 301 redirects, and login noindex header.
- PHP syntax checks passed across 89 application/config/route files; Blade compilation and route enumeration passed.
- Full suite: 8 tests / 25 assertions passing. Regression tests cover pagination, filter handling, metadata fallback, CMS overrides, missing images, article dates, safe JSON-LD output, redirects, private-page indexing and XML escaping.
- No CSS/JS source changes were required, so no frontend bundle rebuild was needed.

## Measurement and editorial follow-up

Submit `https://webzy.co.in/sitemap.xml` in the owner's Search Console property and inspect the homepage, six service pages, and contact page. The repository contains a Google verification file, but this session has no authenticated Search Console access; no submission or indexing claim is made.

Compare the 28 days before and after Google recrawls the changes: non-brand impressions, clicks, CTR, service-page enquiries and local Mohali queries. Validate keyword opportunity with India-targeted Keyword Planner and actual Search Console queries before expanding to more pages. Avoid duplicate city landing pages or claims of offices that do not exist.

Several existing articles use 2025 in their titles/body despite 2026 publication dates. They need substantive editorial review of prices, statistics and cited facts before being relabelled as current. Their URLs and historical text were retained to avoid fake freshness or unsupported factual changes. Existing homepage satisfaction/project/rating claims were not added to structured data and should be checked against business records. No field Core Web Vitals or ranking improvement has been measured in this session.

## Maintenance and recovery

`php artisan seo:optimize` previews the curated metadata; `php artisan seo:optimize --apply` applies it with a private JSON backup and database transaction. It is a one-time rollout tool: rerunning `--apply` after editorial changes would replace CMS titles/descriptions with the config values. Each backup stores the model, record ID, slug and original values; restore only those fields if rolling back, after checking for newer editorial changes.

Update `config/seo.php` for fallback metadata and service explanatory copy. Normal metadata edits should continue through the CMS. Add new real public routes to the sitemap controller; do not add unimplemented CMS page slugs. New articles automatically get shared metadata and schema.
