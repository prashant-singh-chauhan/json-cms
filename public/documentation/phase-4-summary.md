# Phase 4 Summary — Block Partials, Forms, SEO

Status: **complete**. All 18 block partials, the lead-capture pipeline, first-party analytics, and
the SEO layer are built and verified. Written for review before Phase 5 (seeding, polish, tests).

## What was built

### Block partials (18 total)
- **Core (§6):** `hero`, `page_header`, `rich_text`, `service_grid`, `testimonial_grid`, `cta_band`.
- **Webreca (§7):** `metric_banner` (counters animate in via IntersectionObserver), `process_steps`,
  `tech_stack_marquee` (CSS keyframe marquee, pauses on hover / respects reduced-motion),
  `quote_form`, `contact_channels`, `map_embed`.
- **Derived:** `service_tabs` (jQuery tabs), `portfolio_grid` (jQuery tag filter), `post_list`,
  `team_grid` + `value_grid` (items from block meta), `job_list`.
- Data-driven partials query their models directly through scopes — the engine's deliberate
  self-contained-partial pattern (guide §7). Every partial renders gracefully with empty data and
  is skipped entirely if its type has no partial.

### Lead capture (§1)
- `leads_inquiries` table + `Inquiry` model (`services` JSON cast, status workflow).
- `quote_form` posts via `fetch` to `inquiry.store`; `StoreInquiryRequest` validates server-side
  with a **honeypot** (`website` = `prohibited`) and **rate limiting** (`throttle:20,1`).
- On success: row saved, `NewInquiryMail` sent (sync SMTP; log driver locally) to
  `contact.lead_notification_emails`, and a `quote_form_submit` analytics event recorded. Returns
  JSON; the JS shows the block's `success_message` or renders per-field errors inline.
- Admin inbox: filterable/paginated list with status counts, detail view, status update, and a
  streamed **CSV export**.

### Analytics (§1)
- `analytics_events` table + `AnalyticsEvent` model. Quote-form submits are recorded server-side;
  WhatsApp and phone clicks fire a `fetch` beacon to `analytics.track` (`throttle:60,1`) from any
  `[data-track-event]` element (the FAB, cta_band, contact_channels).
- Admin analytics summary (totals + last-30-days per event type). Google Analytics is injected into
  the layout only when `seo.google_analytics_id` is set.

### SEO (§8)
- `/sitemap.xml` — active CMS pages (mapped to their friendly URLs), services, case studies, and
  published posts, as valid XML. `/robots.txt` references it.
- CMS **`error-404`** page wired into the exception handler: a missing public GET URL renders the
  `error-404` page through the engine with a 404 status (admin/JSON fall through to defaults).
- Per-page meta already flows through `layouts.frontend`; service detail titles use each service's
  `meta_title` (seeded to the "{Service} Company in Delhi | Webreca Technologies" pattern in Phase 5).
- Below-the-fold images (`portfolio_grid`, `post_list`, covers, map) use `loading="lazy"`.

## Bug found and fixed
The Phase 1 `shouldRenderJsonWhen(fn => $request->is('api/*'))` **overrode** Laravel's default JSON
detection, so validation failures on the `fetch`-based `/inquiry` and `/track` endpoints redirected
(302) instead of returning **422 JSON** — which would have broken the quote form's inline error
display in production. Fixed to `$request->is('api/*') || $request->expectsJson()`. Caught by the
Phase 4 test.

## Verification (all green)

Temporary Pest feature test (8 tests, 45 assertions — since removed; formal suite is Phase 5):

| Check | Result |
|---|---|
| Every one of the 18 block partials renders (single page, all blocks) | yes |
| Quote form → row in `leads_inquiries` + mail sent + `quote_form_submit` event | yes |
| Validation returns 422 JSON; honeypot rejected; nothing saved | yes |
| WhatsApp / phone events recorded; unknown event type 422 | yes |
| `/sitemap.xml` well-formed XML listing active URLs; `/robots.txt` references it | yes |
| CMS `error-404` renders with 404 status | yes |
| Admin inbox status update + CSV export; inbox/analytics guarded | yes |
| `php artisan about` · `npm run build` (CSS 56.7 kB) · `pint --dirty` | clean |

## Notes for reviewers
- **WebP** is not enforced in code — uploaded images keep their format; `loading="lazy"` is applied.
  A CDN or an image pipeline is the right place to convert, so it's left to deployment.
- **Typed per-block editors and the embedded image picker** (deferred from Phase 2/3) are still
  outstanding; block content remains a JSON textarea. Not a Phase 4 checklist item — flagging that
  it persists. Could be a Phase 5 polish item if desired.
- Analytics is intentionally lightweight first-party tracking (three conversion events), separate
  from GA.

## Ready for Phase 5
The site is feature-complete. Phase 5 writes the `WebrecaSiteSeeder` (real content through all these
blocks), demo content, the responsive/accessibility polish pass, and the formal Pest test suite.
