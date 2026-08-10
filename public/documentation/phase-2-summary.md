# Phase 2 Summary — CMS Core: The Block Engine

Status: **core complete**. The block engine, its data model, the public rendering
path, and the full admin CRUD are built and verified. Two items are explicitly
carried to Phase 4 (see Deviations). Written for review before Phase 3.

## What was built

### Data model (migrations + models)
- `page_structures`, `layout_blocks`, `global_settings`, `media` — column names match
  developer-guide.md §6 exactly, so the Phase 5 `WebrecaSiteSeeder` drops in unmodified.
- `layout_blocks` carries a composite index `(page_structure_id, is_active, priority_weight)`
  — the precise filter+sort the engine runs on every page load.
- Models: `PageStructure` (`layoutBlocks()` ordered by weight, `active` scope),
  `LayoutBlock` (`block_meta_json` cast to array, `active` scope), `GlobalSetting`
  (flushes the settings cache on save/delete), `Media` (`$table = 'media'`, `url` accessor).

### The engine
- **`setting($group, $key, $default)`** helper — registered via composer `autoload.files`.
  Backed by `App\Support\Settings`, a request singleton that loads the whole table once
  into a `[group => [key => payload]]` map cached with `Cache::rememberForever`. Writes
  bust it automatically; `flush()` also forgets the singleton so a save is visible on the
  next read even within one request.
- **`DynamicBlockLoader`** — renders a page's active blocks in weight order, resolving each
  `block_type` to `blocks/_{type}.blade.php`. Unknown types (no partial) are skipped, so a
  stray block can never take a page down.
- **`PageController`** — `home()` renders the `home` page (falls back to the welcome splash
  until the site is seeded); `show(PageStructure $page)` serves any page by identifier via
  route binding (`/pages/{page:page_identifier}`) and 404s on inactive.
- **`layouts/frontend.blade.php`** — meta title/description (per-page with settings fallback),
  LocalBusiness JSON-LD (guide §8.1, all values from `setting()`), site-wide WhatsApp FAB
  (guide §7, inline SVG), `@vite`, skip link, header/footer shell.
- Two core block partials — `_page_header`, `_rich_text` — exist so the engine is
  demonstrable end to end; the rest of the partial catalogue is Phase 4.

### Admin CRUD
- **Pages** — searchable, paginated index; create/edit/delete; `PageStructureRequest`
  (identifier is readonly once set, to protect links). The edit screen hosts the block manager.
- **Blocks** — nested create under a page, shallow edit/update/delete; activate/deactivate
  toggle; reorder by weight-swapping move up/down; `LayoutBlockRequest`. Content is edited as
  JSON (with a `<datalist>` of known types); typed editors come in Phase 4.
- **Settings** — grouped by `group`, bulk-saved; plus an "add setting" form for use before the
  seeder runs.
- **Media** — upload (image-only, ≤4 MB), paginated grid, inline alt-text edit, delete, and a
  copy-able path for pasting into settings/blocks. `php artisan storage:link` run.
- Sidebar nav + dashboard updated (live Pages and Media counts).

### Documentation
- `public/documentation/engine-architecture.md` — the definitive engine reference (no upstream
  spec exists): table schemas with rationale, the `block_type`→partial rule, the full block-type
  registry with meta shapes, and a junior-facing "how to add a block type" guide.

## Verification (all green)

Proven with a temporary Pest feature test (7 tests, 21 assertions — since removed, as the
formal suite is Phase 5) plus direct kernel checks against the dev MySQL:

| Check | Result |
|---|---|
| Migrations run clean on a fresh DB | yes (fresh migration on the sqlite test DB) |
| Hand-seeded page renders through the engine | yes |
| Blocks render in `priority_weight` order | yes (out-of-order insert still renders sorted) |
| Unknown block type skipped, page stays 200 | yes |
| Inactive block hidden on the frontend | yes |
| Inactive/missing page 404s | yes |
| Reorder (move up) swaps weights, changes order | yes |
| Settings cached; model save busts the cache | yes |
| `/` fallback, admin dashboard/pages/settings/media | all 200; guest → 302; non-admin → 403 |
| `npm run build` | clean (CSS 51.8 kB, no Bootstrap) |
| `vendor/bin/pint --dirty` | passed |

## Deviations / notes for reviewers
- **Frontend header/footer nav is structural only.** The DB-driven `header_primary` /
  `footer_*` menus render in Phase 3.7 (the navigation tables don't exist yet).
- **Block editing is a raw JSON textarea.** Typed per-block-type editors — and the embedded
  **image picker** for block/settings image fields — are deferred to **Phase 4**, where they
  ship alongside each block partial. A copy-path affordance in the media library bridges the gap.
- **`/pages/{identifier}`** is a permanent generic route and the admin "Preview" target; Phase 3
  layers the guide's friendly §2 URLs (`/about`, `/contact`, …) on top.
- Uploaded images display on the frontend today via `rich_text` HTML bodies; typed image blocks
  arrive in Phase 4. The JSON-LD is emitted and structurally valid; running Google's Rich Results
  test is a launch-time step (also in the Launch Checklist).

## Ready for Phase 3
The engine, admin, settings, and media are in place. Phase 3 (content modules — services, tags,
case studies, posts, careers, landing pages, and the navigation tables + rendering) builds on top.
