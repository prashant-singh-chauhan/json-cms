# CMS Block Engine — Architecture

This document describes the CMS engine as actually built. There is no upstream
"Enterprise Agency Platform" spec (see the Decisions block in `build-checklist.md`),
so this file **is** the reference for how pages are stored and rendered. It is
written for a junior developer and is kept current as later phases add block types.

Status: Phase 2 (core engine + admin CRUD). Block partials are fleshed out in Phase 4.

---

## The idea in one paragraph

A **page** is a row in `page_structures`, identified by a stable `page_identifier`
(`home`, `about`, …). A page owns an ordered list of **blocks** (`layout_blocks`).
Each block has a `block_type` that names a Blade partial and a `block_meta_json`
column holding that partial's content. To render a page, the `DynamicBlockLoader`
walks its active blocks in weight order, renders each type's partial with its meta,
and concatenates the result. **No visitor-facing string is hardcoded** — it all
lives in these tables and in `global_settings`, and it is all editable from `/admin`.

---

## Tables

### `page_structures` — one row per page
| Column | Why it exists |
|---|---|
| `page_identifier` (unique) | Stable key the router resolves against. Never changes once seeded, so links and the seeder's `updateOrCreate` stay valid. |
| `title` | Admin label and fallback heading. |
| `meta_title`, `meta_description` | Per-page SEO; the layout falls back to the `seo` settings when blank. |
| `is_active` (indexed) | Inactive pages 404 on the frontend but remain editable in admin. |

### `layout_blocks` — one row per block on a page
| Column | Why it exists |
|---|---|
| `page_structure_id` (FK, cascade delete) | Owning page. Deleting a page deletes its blocks. |
| `block_type` | Resolves to `resources/views/blocks/_{block_type}.blade.php`. |
| `priority_weight` | Render order, ascending. Reordering rewrites these. |
| `is_active` | Lets an editor hide a block without deleting it. |
| `block_meta_json` (JSON, cast to array) | All of the block's editable content. Shape depends on `block_type`. |

Index: `(page_structure_id, is_active, priority_weight)` — the exact filter+sort the
engine runs for every page load.

### `global_settings` — site-wide key/value store
| Column | Why it exists |
|---|---|
| `group`, `key` (unique together) | Namespaced settings: `contact.whatsapp_number`, `branding.site_name`, … |
| `value_type` | `string` / `text` / `image` — tells the admin UI which editor to show. |
| `payload` | The value. Image payloads store a media path. |

Read through the `setting($group, $key, $default)` helper — never query the table in a view.

### `media` — the media library
| Column | Why it exists |
|---|---|
| `path`, `disk` | `Storage::disk($disk)->url($path)` → public URL (exposed as the `$media->url` accessor). |
| `original_name`, `mime_type`, `size` | Shown in the library. |
| `alt_text` | Accessibility + SEO; editable inline. |

---

## The `block_type` → partial resolution rule

`DynamicBlockLoader::partialFor($type)` returns `"blocks._{$type}"`. For each active
block (already ordered by `priority_weight`):

1. If `resources/views/blocks/_{type}.blade.php` **exists**, render it with two
   variables: `$block` (the model) and `$meta` (`$block->block_meta_json`, defaulted to `[]`).
2. If it **does not exist**, the block is **silently skipped**. A stray or
   not-yet-built block type can never take a page down.

Every partial wraps itself in `<x-ui.section :background="$meta['background'] ?? 'default'">`,
which handles the `default` / `alt` / `dark` background tokens.

```
Request /  ->  PageController@home
                 ├─ PageStructure::active()->where('page_identifier','home')->first()
                 │     └─ null?  ->  welcome splash (until the site is seeded)
                 └─ DynamicBlockLoader->render($page)
                       └─ blocks (active, by weight) -> _{type} partials -> HTML
               view('pages.show') inside layouts.frontend (meta, JSON-LD, WhatsApp FAB)
```

`PageController@show(PageStructure $page)` serves any page by identifier via route
binding (`/pages/{page:page_identifier}`) and 404s when the page is inactive.

---

## Settings caching

`App\Support\Settings` (a request singleton) loads the whole table once into a
`[group => [key => payload]]` map via `Cache::rememberForever('global_settings', …)`,
and memoises it in-instance. `GlobalSetting::booted()` calls `Settings::flush()` on
every save/delete; `flush()` clears the cache key **and** forgets the singleton, so a
write is visible on the very next read — even within the same request. The bulk
settings update in the admin bypasses model events, so it calls `Settings::flush()`
explicitly.

---

## The block-type registry

`block_meta_json` shapes, by type. **All types below have partials as of Phase 4**
(page_header and rich_text since Phase 2); unmapped types are still skipped gracefully.
Data-driven partials query their models directly — the engine's deliberate
"self-contained partial" pattern (guide §7).

| block_type | meta keys | Phase |
|---|---|---|
| **page_header** | `heading`, `subheading?`, `background?` | 2 |
| **rich_text** | `heading?`, `body` (HTML), `background?` | 2 |
| hero | `heading`, `subheading`, `alignment`, `primary_button{label,url}`, `secondary_button{…}` | 4 |
| service_grid | `heading`, `subheading`, `featured_only`, `limit`, `columns` | 4 |
| testimonial_grid | `heading`, `testimonials[]{quote,name,role}` | 4 |
| cta_band | `heading`, `subheading`, `button{label,url}`, `show_whatsapp`, `background?` | 4 |
| metric_banner | `metrics[]{value,label}`, `background?` | 4 |
| process_steps | `heading`, `steps[]{title,text}` | 4 |
| tech_stack_marquee | `heading`, `tag_group` | 4 |
| quote_form | `heading`, `budget_ranges[]`, `timeline_options[]`, `show_service_checkboxes`, `success_message` | 4 |
| contact_channels | *(reads `setting('contact', …)`)* | 4 |
| map_embed | *(reads `setting('contact','google_maps_embed')`)* | 4 |

Derived/index blocks (also Phase 4): `service_tabs`, `portfolio_grid`, `post_list`,
`team_grid`, `value_grid`, `job_list`.

---

## How to add a new block type (junior guide)

1. Create `resources/views/blocks/_your_type.blade.php`. Read content from `$meta`
   (e.g. `$meta['heading'] ?? ''`) and wrap it in `<x-ui.section>`.
2. In the admin, add a block to a page, set **Block type** to `your_type`, and fill
   the **Content (JSON)** field with the keys your partial reads.
3. That's it — the loader finds the partial by name. No routing, no registry edits.
   (Typed per-block editors that replace the raw JSON field arrive in Phase 4.)
