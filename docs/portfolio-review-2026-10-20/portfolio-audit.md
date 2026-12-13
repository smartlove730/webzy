# Portfolio credibility audit — 20 October 2026

The task in `prompt.md` was **not complete**. A Postzy route, template, listing link and sitemap entry existed, but publication was hardcoded without verified facts or recorded display permission. Its live HTML used the old CMS title instead of the required case-study title. There was no entry-by-entry audit, no case-study test coverage, no approved screenshot provenance, and no responsive image variants.

This review reads production portfolio data in a read-only transaction. All implementation and browser tests use an isolated copy at `/tmp/webzy-portfolio-review` with a local SQLite database. No production records, application files, cache configuration or deployments were changed. The durable review package is stored under the original project's `docs/portfolio-review-2026-10-20/`, outside the public document root.

## Entry-by-entry findings

All 12 records are active. Their names, client fields, dates, locations, descriptions, metadata, images and website URLs were reviewed. All 12 original images exist, measure 1376 × 768, and are roughly 515–801 KB each. They show branded desktop/mobile presentation composites. Their appearance does **not** establish whether they are genuine work, demos, concepts or generated artwork. No screenshot source/approval records were found. No entry was classified as a confirmed demo or concept solely from its URL.

Names differing from linked brands are recorded as discrepancies, not as proof that Webzy did or did not work for those businesses. No replacement client or URL was invented. All original database records are preserved.

| ID / entry | Stored destination and observed result | Content requiring evidence | Image review |
| --- | --- | --- | --- |
| 8 / Postzy | [Postzy](https://postzy.webzy.co.in/), HTTP 200; public social publishing platform | The news-platform title/category no longer describes the landing page. Source requires Laravel 12 / PHP ≥8.2, not the case study's Laravel 10 / PHP 8.1. Exact ownership, Webzy role, requirements, date, in-house status, performance and CMS/SEO delivery claims remain unverified. | `postzy.jpg` shows a dark news site; it does not match today's landing page. Approval and historical context missing. |
| 9 / LuxeHomes | [NoBroker](https://www.nobroker.in/), HTTP 200 | LuxeHomes/NoBroker identity mismatch; luxury marketplace, 3D tours, mortgage calculator and 3× qualified leads require evidence. | `luxehomes.jpg`: LuxeHomes-branded property composite; no capture/provenance. |
| 10 / DataFlow | [Mixpanel](https://mixpanel.com/home/), HTTP 200 after redirect | DataFlow/Mixpanel mismatch; end-to-end authorship, real-time KPI dashboard, report builder, 40+ connectors, roles and adoption claims need evidence. | `dataflow.jpg`: branded analytics composite; not verified as the linked product. |
| 11 / CraftBrew | [Urban Theka](https://urbantheka.in/), HTTP 200; Punjabi streetwear | Brewery narrative conflicts with destination's clothing business. Subscription boxes, tasting notes, taproom map and delivery scope unverified. | `craftbrew.jpg`: brewery composite, visibly inconsistent with destination category. |
| 12 / MediFlow | [Practo](https://www.practo.com/), HTTP 200 | MediFlow/Practo mismatch; HIPAA claim, WebRTC, real-time availability, 50,000 appointments and 500+ doctors lack supporting records. | `mediflow.jpg`: MediFlow booking composite; no verified capture/approval. |
| 13 / Learnly | [OnlineEducation.com](https://www.onlineeducation.com/), HTTP 200 | Different brand; LMS delivery, adaptive paths, quizzes, live classes, certificates and instructor revenue-sharing unverified. | `learnly.jpg`: course platform composite, not verified as destination. |
| 14 / SwiftShip | [CGL](https://www.cglindia.net/), HTTP 200 | Different brand; GPS maps, routing, scorecards and 22% faster delivery unverified. | `swiftship.jpg`: SwiftShip logistics composite, no provenance. |
| 15 / Arco Studio | `https://www.riotarchitecture.com`, DNS resolution failed from audit environment | Different brand/domain; awards, AIA showcase, CSS Design Award and Awwwards feature unverified. Domain failure is an observation, not proof of permanent closure. | `arcostudio.jpg`: Arco architecture composite, no provenance. |
| 16 / NexaFinance | [TIAA wealth management](https://www.tiaa.org/public/invest/services/wealth-management), HTTP 200 | Different brand; linked bank accounts, AI insights and 10,000 users in first month unverified. | `nexafinance.jpg`: finance dashboard composite, not verified as TIAA. |
| 17 / PetPaw | [Supertails](https://supertails.com/), HTTP 200 after redirect | Different brand; ecommerce/vet-booking scope, health records and 4.9 App Store rating unverified. | `petpaw.jpg`: PetPaw store composite, no provenance. |
| 18 / SolarHive | [CleanMax](https://www.cleanmax.com/), HTTP 200 | Different brand; savings calculator, subsidy information, quote workflow and 40% cost-per-lead reduction unverified. | `solarhive.jpg`: solar business composite, not verified as CleanMax. |
| 19 / TravelVerse | [Set Sail Tours](https://setsail.tours/), HTTP 200 after redirect | Different brand; AI itinerary, live flight/hotel search and member deal rooms not established as Webzy deliveries. | `travelverse.jpg`: TravelVerse booking composite, no provenance. |

Observed page titles, redirect destinations and HTTP errors are recorded in `evidence/external-links.json`. The original artwork contact sheet is in `evidence/original-portfolio-artwork.jpg`.

The seeder also differs from actual records: CraftBrew points to Bewakoof in seed data; Learnly to Unacademy; SwiftShip to Delhivery; NexaFinance to Zerodha; TravelVerse to MakeMyTrip. These are not proposed corrections. The review patch prevents sample seeding in production and changes sample insertion to `firstOrCreate` so an existing record is not overwritten.

## Postzy evidence

Postzy is the strongest candidate because a live application and its corresponding source were located. This establishes a real product, but not Webzy's exact authorship or permission to display client material. It remains a **draft candidate**, not a confirmed client case study.

Evidence inspected, read-only:

- [Postzy public homepage](https://postzy.webzy.co.in/) describes social scheduling for Facebook/Instagram. Captured in `evidence/postzy-current-homepage.png` on 20 October 2026. The screenshot is audit evidence only, not an approved publication asset.
- Domain Apache/Nginx configuration points to `/home/llovearoraa/web/postzy.webzy.co.in/public_html/exploreglob/public`.
- In that application, `composer.json` requires `laravel/framework: ^12.0` and `php: ^8.2`. This is a dependency requirement, not an assertion of the deployed PHP runtime version.
- `routes/web.php` lines 35–43 map the public marketing pages; lines 62–77 provide Facebook connection, calendar CRUD, CSV imports/error download, and media-library routes.
- `resources/views/marketing/` and the application Blade views establish Blade templating. Legacy blog/explore routes and `resources/views/home.blade.php` still exist; their existence does not prove the old screenshot or historical delivery narrative.

The corrected local draft uses the current public business description and explicitly describes the source observations. It does not say Webzy delivered them. It omits unverified outcomes. No customer account was created; no posting, billing or other business actions were performed in Postzy.

## Missing evidence

To finish a genuine public case study, the following still need a reliable record: approved client identity; the actual business brief; Webzy's exact contribution and deliveries; permission covering the case-study text and the specific screenshots; and real approved screenshot files. Confirmed demo/concept classifications and correct external links are also missing for the remaining entries. A generic instruction to continue independently does not establish those historical facts or third-party permissions.

The local implementation is prepared to accept these records. It does not fabricate them, automatically publish the draft, or delete uncertain records.
