# Phase 3 Summary — Content Modules

Status: **complete**. Every content module, the guide §2 sitemap, and the database-driven
navigation are built and verified. Written for review before Phase 4 (block partials, forms, SEO).

## What was built

### Data model (9 migrations, 8 models)
- `services` (self-referencing `parent_id`), `tags`, `case_studies` + `case_study_tag`,
  `posts` + `post_tag`, `job_openings`, `navigation_menus`, `navigation_items`
  (self-referencing `parent_id`). Column names follow developer-guide.md §4/§5/§6 so the
  Phase 5 seeder drops in unmodified.
- Models: `Service` (`parent()`/`children()`, `active`/`featured`/`parents` scopes),
  `Tag` (`group` scope), `CaseStudy` (`tags`, `metrics_json` array cast, `active`/`featured`),
  `Post` (`tags`, `published` scope = active + past `published_at`), `JobOpening`,
  `NavigationMenu` (`items()`, `rootItems()` — the exact relation the seeder calls),
  `NavigationItem` (`parent()`/`children()`, `url()` helper). Detail models use `slug` as the
  route key.

### Public routes — the §2 sitemap
- Static pages resolve to a CMS page by identifier via `PageController@byIdentifier` with the
  identifier baked into the route: `/services` → `services-index`, `/portfolio`, `/blog`,
  `/about`, `/process`, `/careers`, `/contact`, `/privacy-policy`, `/terms`.
- Model-backed detail pages: `/services/{slug}` (`ServiceController` — honours a `service:{slug}`
  CMS override page, else the default template), `/portfolio/{slug}` (`PortfolioController`),
  `/blog/{slug}` (`BlogController` — drafts and future-dated posts 404).
- `/lp/{slug}` renders a landing page through the block engine (`PageController@landing`,
  identifier `lp:{slug}`).
- `route:list` matches the sitemap exactly (87 routes total).

### Frontend templates
- `services/show`, `portfolio/show` (cover image, metrics, tags), `blog/show` (date, cover, tags)
  — all extend `layouts.frontend`, which now takes explicit `$metaTitle`/`$metaDescription` for
  model pages (falling back to `$page` meta, then settings).

### Navigation rendering (guide §5)
- A view composer on `layouts.frontend` loads the active menus in one eager-loaded query
  (`rootItems.children`), keyed by location — no DB access in Blade.
- `partials/site-header` renders `header_primary` with hover/focus dropdowns for items that have
  children (the Services mega-menu) plus a jQuery mobile panel; `partials/site-footer` renders the
  `footer_services` and `footer_company` columns.

### Admin CRUD (6 modules)
- **Services** (parent picker, featured flag), **Tags** (grouped, quick-add), **Portfolio**
  (tag checkboxes, metrics JSON, cover path), **Blog** (publish date + draft state, tags),
  **Careers**, and **Navigation** (create menus; add/edit/delete/reorder items with one level of
  nesting; move up/down swaps weights). Each has a Form Request with slug auto-generation and
  unique/`regex` validation, pagination, flash messages, and a frontend "Preview" link.
- Sidebar and dashboard updated (Pages / Services / Blog counts are live).

## Verification (all green)

Proven with a temporary Pest feature test (9 tests, 40 assertions — since removed; the formal
suite is Phase 5) plus `route:list`:

| Check | Result |
|---|---|
| Every §2 URL returns 200 (with content) | yes — all 13 URLs |
| Inactive page / unknown slug / draft / future post 404 | yes |
| `/lp/{slug}` renders through the engine | yes |
| Header dropdown child + both footer columns from DB | yes |
| `service:{slug}` CMS override wins over default template | yes |
| Admin create (service), case-study tag sync + metrics | yes |
| Navigation reorder swaps weights | yes |
| Admin content routes guarded (guest 302, non-admin 403) | yes |
| `route:list` matches the §2 sitemap | yes (87 routes) |
| `npm run build` (CSS 53.9 kB) · `pint --dirty` | clean · passed |

## Deviations / notes for reviewers
- **Landing pages** use the `lp:{slug}` page-identifier option (guide §2's "or") rather than a
  separate `landing_pages` table — they are ordinary CMS pages, so the Pages CRUD manages them and
  the engine renders them. Less code, one consistent model.
- **Detail pages are thin until Phase 4.** `/services`, `/portfolio`, `/blog`, `/careers` currently
  render only their CMS page header; the blocks that list services/work/posts/jobs
  (`service_tabs`, `portfolio_grid`, `post_list`, `job_list`) are Phase 4. The data and routes are
  all in place for them.
- **Image fields** (case-study/post cover, service body images) accept a pasteable media path; the
  embedded picker still lands in Phase 4 with the typed block editors.
- One migration needed an explicit short index name (`nav_items_menu_parent_weight_index`) — MySQL
  caps identifiers at 64 chars and the auto-generated name overflowed.

## Ready for Phase 4
All content, routes, and navigation exist. Phase 4 builds the block partials (hero, service_grid,
the Webreca-specific blocks, and the derived index blocks that populate `/services`, `/portfolio`,
`/blog`, `/careers`), the lead-capture form + analytics, and the SEO layer (sitemap.xml, robots,
per-page meta polish).
