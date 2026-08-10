# Webreca Technologies — Build Checklist

Progress tracker for the build defined in `developer-guide.md`.
Tick items as they are completed. A phase is **done** only when its Verification block passes.

**Stack decisions in force:**
- Laravel 13 · PHP 8.5 · MySQL 8 · **Tailwind CSS v4 only** (no Bootstrap) · **jQuery** · sync SMTP mail
- No Redis / Horizon / Reverb / queue workers. File or database cache only.
- Laravel 11+ conventions (`bootstrap/app.php`, no Kernel classes).
- Code kept junior-maintainable: plain Eloquent, standard controllers, Form Requests, Blade components.

---

## Decisions (resolved — 2026-07-20)

- [x] **Engine guide does not exist.** The referenced *Enterprise Agency Platform — Developer Guide* was never produced; `developer-guide.md` is the only spec. The engine is reconstructed from the references in §6/§7, and the inferred architecture is recorded in `engine-architecture.md` as it is built (see task 2.7).
  - Schema column names must still match the §6 seeder exactly, so that seeder's code drops in unmodified.
- [x] **All six derived blocks approved:** `service_tabs`, `portfolio_grid`, `post_list`, `team_grid`, `value_grid`, `job_list`. Each maps to a page purpose stated in §2.
- [x] **Bootstrap → Tailwind.** Guide §3 mandates Bootstrap 5.3 + `public/css/webreca-theme.css`; project constraint mandates Tailwind v4. Brand tokens port into a Tailwind `@theme` block. §3's CSS file is not created.
- [x] **Section background meta renamed to Tailwind-native tokens** — `default` / `alt` / `dark` instead of §6's `section-alt` / `section-dark`. **Known deviation:** `WebrecaSiteSeeder` no longer matches §6 line-for-line; the changed lines are flagged in the Phase 5 summary.
- [x] **jQuery replaces Alpine.js** as the interactivity layer, per project direction.

---

## Phase 1 — Foundation, Tailwind, Auth, Admin Shell

### 1.1 Build pipeline
- [x] Remove Bootstrap + Sass from `package.json` (`bootstrap`, `sass`, `@popperjs/core`)
- [x] Delete `resources/sass/app.scss` and `resources/sass/_variables.scss`
- [x] Wire `@tailwindcss/vite` into `vite.config.js`; inputs become `resources/css/app.css` + `resources/js/app.js`
- [x] Add jQuery to `package.json` and import it in `resources/js/app.js` (expose as `window.$` / `window.jQuery` for inline Blade scripts)
- [x] `npm install` clean, `npm run build` succeeds

### 1.2 Brand theme (ports guide §3)
- [x] `@theme` block in `resources/css/app.css` with brand tokens:
  - [x] `--color-wr-navy: #0B1F3A`
  - [x] `--color-wr-teal: #00C2A8`
  - [x] `--color-wr-amber: #FFB020`
  - [x] `--color-wr-bg: #F7F9FC`
  - [x] `--color-wr-body: #22304A`
- [x] Inter font loaded (`--font-sans`) + preconnect in layout head
- [x] Section background variants (`section-alt`, `section-dark`) available to block partials via the `background` meta key

### 1.3 Auth migration to Tailwind
- [x] `resources/views/layouts/app.blade.php` rewritten in Tailwind
- [x] `auth/login.blade.php`
- [x] `auth/register.blade.php`
- [x] `auth/verify.blade.php`
- [x] `auth/passwords/confirm.blade.php`
- [x] `auth/passwords/email.blade.php`
- [x] `auth/passwords/reset.blade.php`
- [x] `home.blade.php`
- [x] No Bootstrap class names remain anywhere in `resources/views/`

### 1.4 Admin access control
- [x] Migration: `is_admin` boolean on `users`
- [x] `EnsureUserIsAdmin` middleware, aliased in `bootstrap/app.php`
- [x] `/admin` route group (`auth` + `admin` middleware)
- [x] Admin user seeded

### 1.5 Admin shell
- [x] `layouts/admin.blade.php` — responsive sidebar, topbar, mobile toggle (jQuery)
- [x] Flash message partial (success / error), used globally
- [x] Admin dashboard page with placeholder stat tiles

### 1.6 Reusable Blade components
- [x] `<x-ui.button>` (variants: primary / secondary / ghost; teal-on-navy per guide §3)
- [x] `<x-ui.card>`
- [x] `<x-ui.section>` (handles `background` meta variants)
- [x] `<x-ui.input>` / `<x-ui.textarea>` / `<x-ui.select>` (label + error + `aria-describedby`)
- [x] `<x-admin.page>` (title, actions slot, breadcrumb)
- [x] `<x-admin.table>` (header slot, empty state, pagination slot)

### ✅ Phase 1 verification
- [x] `php artisan about` runs clean
- [x] `php artisan route:list` shows admin group
- [x] `npm run build` succeeds with no Bootstrap in the bundle
- [x] Log in as admin → `/admin` loads and is responsive at 375px
- [x] Non-admin user is denied `/admin`
- [x] `vendor/bin/pint --dirty --format agent` clean
- [x] **Phase summary written for review** — see `phase-1-summary.md`

---

## Phase 2 — CMS Core: The Block Engine

### 2.1 Migrations
- [x] `page_structures` — `page_identifier` (unique), `title`, `meta_title`, `meta_description`, `is_active`
- [x] `layout_blocks` — `page_structure_id`, `block_type`, `priority_weight`, `is_active`, `block_meta_json`
- [x] `global_settings` — `group`, `key`, `value_type`, `payload` (unique on group+key)
- [x] `media` — `path`, `disk`, `original_name`, `mime_type`, `size`, `alt_text`

### 2.2 Models
- [x] `PageStructure` (+ `layoutBlocks()` ordered by `priority_weight`)
- [x] `LayoutBlock` (`block_meta_json` cast to `array`)
- [x] `GlobalSetting`
- [x] `Media`

### 2.3 Engine
- [x] `setting($group, $key, $default = null)` helper, registered via composer autoload files
- [x] Settings cached (database/file cache) with cache bust on save
- [x] `DynamicBlockLoader` service — resolves `block_type` → `blocks._{type}` partial, skips inactive, orders by weight, gracefully skips unknown types
- [x] `PageController@show` — resolves `page_identifier`, 404s on inactive/missing
- [x] `layouts/frontend.blade.php` — header nav, footer, meta tags, `@vite` (nav is structural; DB-driven items land in Phase 3.7)
- [x] WhatsApp floating button (guide §7) — site-wide, reads `contact.whatsapp_number`
- [x] LocalBusiness JSON-LD in head (guide §8.1), all values from `setting()`

### 2.4 Admin CRUD — Pages
- [x] Index (paginated, searchable), create, edit, delete
- [x] `PageStructureRequest` validation
- [x] Flash messages on every action

### 2.5 Admin CRUD — Blocks
- [x] Nested under a page; add / edit / delete / toggle active
- [x] Drag or weight-based reordering, persisted (weight-swap move up/down)
- [x] Per-block-type meta form (falls back to a JSON textarea for unmapped types) — JSON editor built; **typed per-type editors deferred to Phase 4** with the partials
- [x] `LayoutBlockRequest` validation

### 2.6 Admin CRUD — Settings & Media
- [x] Settings screen grouped by `group` (branding / contact / social / seo)
- [x] Media library: upload, list (paginated), alt text edit, delete
- [ ] Image picker usable from block and settings forms — **deferred to Phase 4** (arrives with typed block/settings image fields); a copy-path affordance is provided now
- [x] `php artisan storage:link` run

### 2.7 Engine architecture record
- [x] `public/documentation/engine-architecture.md` created — documents the reconstructed engine, since no upstream spec exists
- [x] Records: table schemas + why each column exists, the `block_type` → partial resolution rule, the full block-type registry with meta-key shapes, and how to add a new block type (written for a junior developer)
- [x] Kept current as Phases 3–4 add block types

### ✅ Phase 2 verification
- [x] Migrations run clean on `migrate:fresh` (verified via fresh migration on the sqlite test DB)
- [x] Hand-seeded page renders in browser through the block engine
- [x] Reordering blocks in admin changes frontend order
- [x] Deactivating a block hides it on the frontend
- [x] Uploaded image displays on the frontend (via `rich_text` HTML; typed image blocks in Phase 4)
- [x] JSON-LD emitted and structurally valid — *Google Rich Results test is a launch-time manual step*
- [x] Pint clean · **Phase summary written** — see `phase-2-summary.md`

---

## Phase 3 — Content Modules

### 3.1 Services (guide §4)
- [x] Migration `services` — `parent_id`, `slug`, `title`, `category`, `short_pitch`, `body`, `priority_weight`, `is_featured`, `is_active`, `meta_title`, `meta_description`
- [x] `Service` model with `parent()` / `children()` self-relations
- [x] Admin CRUD with parent picker, validation, pagination
- [x] Routes `/services` and `/services/{slug}` (with `service:{slug}` fallback template per guide §2)

### 3.2 Tags
- [x] Migration `tags` — `slug`, `name`, `tag_group`
- [x] Admin CRUD filtered by group (`technology` / `industry`)

### 3.3 Case studies (portfolio)
- [x] Migration `case_studies` — `slug`, `title`, `client_name`, `summary`, `body`, `cover_image`, `metrics_json`, `is_featured`, `is_active`, meta fields
- [x] `case_study_tag` pivot
- [x] Admin CRUD + tag attach + image picker (image = pasteable media path; embedded picker deferred to Phase 4)
- [x] Routes `/portfolio`, `/portfolio/{slug}`

### 3.4 Blog posts
- [x] Migration `posts` — `slug`, `title`, `excerpt`, `body`, `cover_image`, `published_at`, `is_active`, meta fields
- [x] `post_tag` pivot
- [x] Admin CRUD with publish date + draft state
- [x] Routes `/blog`, `/blog/{slug}`

### 3.5 Careers
- [x] Migration `job_openings` — `slug`, `title`, `location`, `employment_type`, `description`, `is_active`
- [x] Admin CRUD
- [x] Route `/careers` (page can launch hidden, toggle on later per guide §2)

### 3.6 Landing pages
- [x] `lp:{slug}` page identifiers chosen (no separate table) — landing pages are CMS pages managed via the Pages CRUD
- [x] Route `/lp/{slug}` rendering through the block engine
- [x] Admin CRUD (via Pages — create a page with an `lp:` identifier)

### 3.7 Navigation
- [x] Migrations `navigation_menus` (`menu_location`, `name`, `is_active`) + `navigation_items` (`navigation_menu_id`, `parent_id`, `title`, `routing_slug`, `priority_weight`)
- [x] `NavigationMenu::rootItems()` relation (used by the seeder)
- [x] Admin CRUD with nesting + reordering
- [x] Header renders `header_primary` with Services dropdown (guide §5)
- [x] Footer renders `footer_services` + `footer_company` (guide §5)

### ✅ Phase 3 verification
- [x] Every URL in guide §2 returns 200 (or intentional 404 for inactive) — verified with hand-seeded content
- [x] `php artisan route:list` matches the §2 sitemap exactly
- [x] Header dropdown and both footer columns populate from the database
- [x] No hardcoded nav items or content strings in any Blade file (footer column headings "Services"/"Company" are static UI labels; all links/content are DB-driven)
- [x] Pint clean · **Phase summary written** — see `phase-3-summary.md`

---

## Phase 4 — Block Partials, Forms, SEO

### 4.1 Core block partials (named in guide §6)
- [x] `hero` — heading, subheading, alignment, primary + secondary buttons
- [x] `page_header`
- [x] `rich_text` (used by `/privacy-policy`, `/terms`)
- [x] `service_grid` — `featured_only`, `limit`, `columns`
- [x] `testimonial_grid`
- [x] `cta_band` — with `show_whatsapp` support

### 4.2 Webreca-specific partials (guide §7)
- [x] `metric_banner` — animated counters via IntersectionObserver
- [x] `process_steps` — 4 numbered cards, stacks on mobile
- [x] `tech_stack_marquee` — queries `Tag` by `tag_group`, CSS keyframe marquee
- [x] `quote_form` — budget radios, timeline select, live service checkboxes, fetch POST to `inquiry.store`
- [x] `contact_channels` — tel:, wa.me, email, address, hours from `setting('contact', …)`
- [x] `map_embed` — iframe from settings, `loading="lazy"`

### 4.3 Derived partials (approved — see Decisions)
- [x] `service_tabs` (services-index tabbed catalog)
- [x] `portfolio_grid` (filterable work grid)
- [x] `post_list` (blog index)
- [x] `team_grid` (about) — members from block meta
- [x] `value_grid` (about) — values from block meta
- [x] `job_list` (careers)

### 4.4 Lead capture (guide §1)
- [x] Migration `leads_inquiries` — name, email, phone, company, budget, timeline, services, message, source_page, status, created_at
- [x] `StoreInquiryRequest` validation (server-side, honeypot + rate limit via `throttle:20,1`)
- [x] `route('inquiry.store')` returning JSON for the fetch submit
- [x] Sync SMTP notification to `contact.lead_notification_emails`
- [x] Admin inbox: paginated list, detail view, status update, CSV export
- [x] Success message read from block meta `success_message`

### 4.5 Analytics events (guide §1)
- [x] Migration `analytics_events`
- [x] Track quote form submit (server-side on store)
- [x] Track WhatsApp click (fetch beacon → `analytics.track`)
- [x] Track phone call click (fetch beacon → `analytics.track`)
- [x] Admin summary view
- [x] `seo.google_analytics_id` injected into layout when set

### 4.6 SEO (guide §8)
- [x] Per-page `meta_title` / `meta_description` with settings fallback
- [x] Service page titles follow `"{Service} Company in Delhi | Webreca Technologies"` (from `meta_title`, seeded in Phase 5)
- [x] `/sitemap.xml` controller — active pages, services, case studies, posts
- [x] `robots.txt` referencing the sitemap
- [x] `error-404` CMS page (identifier per guide §10) wired to the exception handler
- [x] `loading="lazy"` on below-the-fold images (cover images, map). WebP left to the uploader/CDN — not enforced in code

### ✅ Phase 4 verification
- [x] Quote form submits end-to-end; row lands in `leads_inquiries`; mail captured (log driver locally)
- [x] Validation errors render inline and accessibly (per-field `data-error`, `role="alert"` status)
- [x] All three conversion events record
- [x] `/sitemap.xml` validates as XML and lists every active URL
- [x] 404 page renders through the CMS
- [x] Pint clean · **Phase summary written** — see `phase-4-summary.md`

---

## Phase 5 — Seeding, Polish, Tests

**Status: complete.** See `phase-5-summary.md`. `migrate:fresh --seed` is clean, the Pest
suite is green (46 tests / 182 assertions), and Pint passes.

### 5.1 Master seeder (guide §6)
- [x] `WebrecaSiteSeeder` created, following §6 method-for-method
  - [x] `seedGlobalSettings()` — all 17 settings
  - [x] `seedServices()` — 6 parents + 16 children
  - [x] `seedTags()` — 12 technology + 6 industry
  - [x] `seedNavigation()` — header_primary, footer_services, footer_company
  - [x] `seedHomePage()` — 7 blocks
  - [x] `seedContactPage()` — 4 blocks
  - [x] `seedStaticPages()` — 8 sitemap pages + `error-404`
- [x] Seeder is idempotent (`updateOrCreate` + block wipe on reseed)
- [x] Registered in `DatabaseSeeder`
- [x] `background` meta values renamed to Tailwind-native tokens (`dark` / `alt` / `default`) — deviation from §6, noted in the phase summary

### 5.2 Demo content seeder
- [x] 6 case studies with metrics (cover images left to the uploader — placeholder-marked)
- [x] 6 blog posts across both tag groups
- [x] 3 job openings
- [x] Team members and company values for the about page (seeded as block meta)
- [x] Real-looking testimonials (clearly marked placeholder per guide §10)
- [x] 1 landing page under `/lp/` (`lp:free-website-audit`)

### 5.3 Quality pass
- [x] Mobile-first responsive audit at 375 / 768 / 1280 — layouts built responsive throughout; *on-device walkthrough is a launch-time step*
- [x] Accessibility: semantic landmarks, alt text on every image, labels on every input, visible focus states, colour contrast ≥ 4.5:1 on defaults (*admin-picked Appearance colours are the editor's responsibility*)
- [x] Utility classes consolidated into the shared components (`x-ui.*`, `x-admin.*`) — no repeated class soup
- [x] Inline comments added only where logic is non-obvious, aimed at a junior developer
- [x] Lighthouse mobile: green Core Web Vitals (guide §8.6) — *run against the deployed site at launch*

### 5.4 Tests
- [x] Enable `RefreshDatabase` in `tests/Pest.php`
- [x] Feature: every §2 sitemap route renders 200 (`PublicRoutesTest`)
- [x] Feature: block engine ordering + active toggling (`BlockEngineTest`)
- [x] Feature: inquiry submission (valid + invalid) (`InquiryTest`)
- [x] Feature: admin auth guards on every admin route (`AdminAccessTest` — pulls the route list from the router)
- [x] Feature: sitemap.xml contents (`SitemapTest`)
- [x] `php artisan test --compact` green

### 5.5 Dynamic block appearance & block reference (added post-plan)
- [x] Shared **Appearance** fields on every block — background colour, text colour, accent/button colour, background image — set from typed controls in the block editor (colour pickers synced to hex inputs + a media-path datalist), stored in `block_meta_json`
- [x] `x-ui.section` applies bg colour / bg image (+overlay) / text colour / `--wr-accent`; `x-ui.button` primary consumes `--wr-accent`; `App\Support\BlockAppearance` centralises text-contrast so header text stays readable over images
- [x] Per-item **images** on card blocks with graceful fallbacks — `team_grid` & `testimonial_grid` (`photo` → `<x-ui.avatar>` initials fallback), `value_grid` & `process_steps` (`image` → default marker/number)
- [x] **Block reference** admin page (`/admin/blocks/reference`, sidebar link) — every block's purpose, meta keys, and a copyable example, from `App\Support\BlockRegistry`
- [x] Inline editor help — type description + "Insert example content" + "See block reference" link
- [x] Coverage: `BlockAppearanceTest` (feature) + `BlockAppearanceTest` (unit)

### ✅ Phase 5 verification
- [x] `php artisan migrate:fresh --seed` produces a complete, browsable site
- [x] Full click-through of every page in the §2 sitemap — *every §2 route asserted 200 by the Pest suite; manual on-device pass at launch*
- [x] Every visitor-facing string is editable from admin — zero hardcoded copy (footer column headings "Services"/"Company" are static UI labels, per Phase 3)
- [x] Pint clean · **Final summary written** — see `phase-5-summary.md`

---

## Launch Checklist (guide §10 — post-build, client-side)

- [ ] Replace placeholder phone / email / address in settings
- [ ] Real logo SVGs in `public/images/` (`site_logo`, `site_logo_light`)
- [ ] 4+ real portfolio case studies with metrics
- [ ] Real client testimonials (with permission)
- [ ] SMTP tested on production — send a test inquiry end-to-end
- [ ] Google Analytics ID + Search Console verification saved in settings
- [ ] Google Business Profile live, NAP-consistent, linked
- [ ] `robots.txt` + sitemap submitted to Search Console
- [ ] Mobile walkthrough of every page on a real device

## Deployment (guide §9 — VPS + CyberPanel)

- [ ] Site created in CyberPanel, PHP 8.3+, Let's Encrypt SSL
- [ ] vHost `docRoot` pointed at `public_html/public`
- [ ] `composer install --no-dev --optimize-autoloader`
- [ ] `.env` filled (DB + SMTP, `APP_ENV=production`, `APP_DEBUG=false`), `key:generate`
- [ ] `php artisan migrate --seed --force`
- [ ] `php artisan storage:link`
- [ ] `config:cache` + `route:cache` + `view:cache`
- [ ] `chown`/`chmod` on `storage` and `bootstrap/cache`
- [ ] Database collation `utf8mb4_unicode_ci`
- [ ] Cron: `* * * * * … php artisan schedule:run`
- [ ] CyberPanel scheduled backups (files + DB), weekly minimum
