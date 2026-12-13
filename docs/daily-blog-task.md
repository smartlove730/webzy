# Webzy daily informational blog publishing

Status: PREPARED, NOT SCHEDULED. No recurring job has been installed by this document.

Proposed cadence: once daily at 09:00 Asia/Kolkata (03:30 UTC), beginning on the next day after activation. Confirm the execution route before activation. This is a generation start time, not a guaranteed publication time.

Project: /home/llovearoraa/web/webzy.co.in/public_html
Website: https://webzy.co.in
Sitemap: https://webzy.co.in/sitemap.xml

## Saved task prompt

Publish one original, useful informational article on Webzy each day about website development technologies and related business decisions. The website owner authorises creating the article in the live database, generating and assigning its featured image, publishing it, and verifying sitemap inclusion.

Work in /home/llovearoraa/web/webzy.co.in/public_html using the existing Laravel application and database configuration. Read applicable AGENTS.md instructions. Preserve unrelated work and existing posts. Do not change site credentials, security settings, user accounts, application code, or dependencies as a routine part of publishing.

Before starting, read the existing BlogPost titles and content relevant to the proposed topic, active services, categories, and recent publication receipts. Use Asia/Kolkata for the daily publication date. Publish at most one article for each local calendar day. If a successful daily run already exists, verify that article and stop; retries must never create another post. Coordinate concurrent runs with a lock. Do not backfill missed days automatically.

Choose a non-duplicate topic that explains a technology or helps a small business select an approach. Rotate among frontend frameworks, backend frameworks, CMS platforms, ecommerce technology, accessibility, performance, maintenance and hosting. Explain where an option fits and its limitations; do not claim any technology is universally best. Avoid recycling existing Laravel-vs-WordPress, website-cost, mobile-first or ecommerce-launch articles unless the new article answers a distinct question.

Research the topic and current search intent with web browsing. Use official framework, platform, standards and search-engine documentation for technical facts. Verify version, support, pricing and release claims when used. Prefer durable explanations over speculative news. Link the supporting sources within the article. Choose relevant primary and supporting search phrases, but do not invent search volume, keyword difficulty, CPC, rankings, testimonials, client results or promises of traffic.

Write a substantial article, typically 1,000–1,600 words when the topic warrants it. Start by answering the reader's question. Use clear H2/H3 sections, practical examples, tradeoffs and a useful checklist or FAQ where appropriate. The template already renders the H1. Avoid keyword stuffing, filler and unsupported superlatives. Include 2–4 relevant internal links to existing service pages or genuinely related articles, plus a natural enquiry link where useful. Do not duplicate the template's existing generic call to action.

Prepare a unique title, readable slug, short description, meta title (normally 50–65 characters) and meta description (normally 140–160 characters). Treat these lengths as editorial guidance, not ranking rules. The CMS meta_keywords field may record the editorial targets but does not improve Google ranking. Use a suitable existing category and relevant existing tags. Use the site's established publishing author, without claiming that person conducted tests or has experience not supported by evidence.

Use the imagegen skill and its built-in image-generation tool to create an original, topic-specific landscape featured illustration. Use a clean navy, cyan and indigo visual style that suits the website. Avoid text, invented charts, fake interface claims, logos and watermarks. Inspect the result, copy it into the project, optimise it as WebP, and use a descriptive unique filename under storage/app/public/blogs/. Never reference an image kept only in the assistant's private generated-images directory. Do not substitute a stock photo, unrelated previous image or placeholder if generation fails. Do not switch to a separately billed API fallback without the owner's explicit choice of that route.

Validate the complete article, image and metadata before publication. Save the draft, source links, final image prompt and metadata privately under storage/app/blog-publications/daily/YYYY-MM-DD/. Reject executable HTML, fabricated claims, broken image references, duplicate slugs and incomplete content. Generate everything before the database transaction so a failed generation cannot leave an incomplete published post.

Insert the validated post and tag associations in a database transaction using existing models. Set featured_image to the relative blogs/...webp path, is_published to true, and published_at to the actual publication time. Never overwrite an unrelated record. Preserve retries by recording the resulting post ID and URL in the daily receipt. If a run fails after insertion, reconcile that post on retry rather than creating a replacement.

The current SitemapController dynamically includes BlogPost::published() and uses updated_at for lastmod. Verify the new canonical URL appears exactly once in https://webzy.co.in/sitemap.xml with an accurate modification timestamp. Do not create a competing static sitemap or alter unrelated sitemap entries. robots.txt already declares the sitemap. Do not claim sitemap submission to Search Console or successful Google indexing unless independently verified.

Fetch the live article, blog index, image and sitemap. Verify HTTP 200, one H1, canonical URL, indexable robots directives, page-specific metadata, the assigned social image, valid BlogPosting JSON-LD with dates/image, a visible listing link, and sitemap membership. Check that internal links resolve and source links support their claims. If post-publication verification fails, keep the existing post ID in the receipt and report the failure; only unpublish the newly created post if it is materially broken. Never modify older content as a recovery action.

Save a private verification receipt with the local publication date, post ID, canonical URL, content checksum, image path and checks performed. Return a short report containing the article title/link and whether image, publication and sitemap checks succeeded. On failure, report the specific blocker and whether any post was created. Do not send emails or messages to external recipients.

## Initial topic candidates

Review existing content and current documentation before selecting any candidate:

1. How to choose a website technology stack for a small business.
2. Static websites versus dynamic websites: which fits your project?
3. React versus Vue: deciding from your team's requirements.
4. When a Next.js website makes sense for a business.
5. Laravel versus Node.js for a custom business application.
6. Headless CMS versus traditional CMS: editorial workflow tradeoffs.
7. WordPress versus a website builder: ownership and maintenance questions.
8. Shopify versus WooCommerce: an operational comparison.
9. Server rendering versus client rendering for business websites.
10. Web accessibility checks to include in a website brief.
11. How website image formats affect loading and presentation.
12. How to plan website backups, updates and ongoing maintenance.
13. Progressive web apps: suitable use cases and limitations.
14. Hosting requirements to discuss before launching a business website.

## Activation dependencies

- This CLI session does not expose native ChatGPT Scheduled-task creation. A desktop task must be created through the supported Scheduled interface with access to this project and its database. The host and app must remain available. Reference: https://learn.chatgpt.com/docs/automations
- A standalone server implementation needs a configured generation provider. As inspected on 9 October 2026, services.openai.key is not configured. Do not put credentials in this document or ask for them in chat. Store an API key through the existing server secret/environment configuration if that route is chosen. Separate API charges apply.
- Existing cron entries belong to another application and must be preserved. No Webzy cron entry has been installed yet.
- The verified previous publication is under storage/app/blog-publications/2026-10-local-seo/. Its publish.php is fixed to that one article and must not be scheduled as a daily generator.
