# Phase 5 Summary — Seeding, Polish, Tests

Status: **complete**. The site seeds to a fully browsable state, the block engine gained
admin-editable colours/images on every block, a block reference was added for the team, and a
formal Pest suite now guards the whole thing. `migrate:fresh --seed` is clean, **46 tests /
182 assertions** pass, and Pint is clean.

## What was built

### Seeding (§6 + demo)
- **`WebrecaSiteSeeder`** — the launch-ready site, method-for-method against guide §6:
  17 global settings, 6 parent services + 16 children, 12 technology + 6 industry tags,
  header/footer navigation, and the home, contact, and static pages (8 sitemap pages +
  `error-404`) assembled from real content blocks. Idempotent (`updateOrCreate` + a block wipe
  before reseed), registered in `DatabaseSeeder`.
- **`DemoContentSeeder`** — 6 case studies with metrics, 6 blog posts across both tag groups,
  3 job openings, and a `/lp/free-website-audit` landing page. All copy is clearly marked
  placeholder per guide §10.
- **Known deviation from §6:** block `background` meta uses the Tailwind-native tokens
  `dark` / `alt` / `default` (the guide wrote `section-dark` / `section-alt`), and the static
  pages seed real content blocks rather than a bare header, so the site is genuinely browsable.

### Dynamic block appearance (added after the original plan)
Every block now carries a shared **Appearance** set, editable from typed controls in the block
editor (native colour pickers synced to hex inputs, plus a media-path datalist) and stored in
`block_meta_json`:
- **background colour**, **text colour**, **accent/button colour**, and a **background image**
  (with a dark overlay for legibility).
- `x-ui.section` — the wrapper for 17 of 18 partials — applies them in one place and exposes the
  accent as `--wr-accent`, which `x-ui.button`'s primary variant consumes (falling back to the
  brand teal outside a block). `_map_embed` (the one raw-`<section>` block) is wired up too.
- `App\Support\BlockAppearance` centralises text-contrast so a header/hero/rich_text/cta_band
  reads consistently light over a dark or image background — fixing sub-text that previously
  disappeared into the photo.

### Images in cards, handled intelligently
Card-style blocks accept an optional per-item image with a graceful fallback, so a card is never
broken or empty:
- `team_grid` (`photo`) and `testimonial_grid` (`photo`) → a new `<x-ui.avatar>` that shows the
  image or the person's **initials**.
- `value_grid` (`image`) → icon image, else the teal marker.
- `process_steps` (`image`) → image, else the numbered badge.

### Block reference for the team
- A **Block reference** admin page (`/admin/blocks/reference`, sidebar link) lists every block by
  category with its purpose, each meta key explained, the shared Appearance fields, and a
  copyable example — all from `App\Support\BlockRegistry` (the single source of truth).
- The block editor shows the selected type's description inline, an **Insert example content**
  button, and a link through to the reference.

### Tests (Pest, `RefreshDatabase` enabled)
| Suite | Covers |
|---|---|
| `PublicRoutesTest` | every §2 sitemap route → 200; detail pages; landing page; robots.txt; inactive page 404 |
| `SitemapTest` | `sitemap.xml` is valid XML and lists active static/service/case-study/post URLs; omits inactive |
| `BlockEngineTest` | block ordering by weight, inactive skipping, unknown-type skipping, live toggling |
| `InquiryTest` | valid submit stores + notifies + records analytics; invalid/honeypot → 422, nothing stored |
| `AdminAccessTest` | guest → login, non-admin → 403, admin → through, for **every** admin GET route pulled from the router |
| `BlockAppearanceTest` (feature) | appearance folds into meta, clears on blank, rejects non-hex, renders bg/accent, light text over image, avatar initials, card image |
| `BlockAppearanceTest` (unit) | `BlockAppearance::text()` contrast logic |

## Notes for reviewers / launch
- **Images need an upload.** Background images and card images are fully wired with fallbacks, but
  no image assets ship in the repo — upload under Admin → Media and paste the path. Colours and
  accents need no upload; the seeded CTA bands ship with an amber accent to demonstrate.
- **Manual-at-launch items** (kept honest rather than claimed): Lighthouse mobile Core Web Vitals
  and an on-device walkthrough should be run against the deployed site. The Pest suite already
  asserts every §2 route returns 200.
- **Typed per-block content editors** (deferred since Phase 2) remain a JSON textarea for the
  block's own content; the shared Appearance fields are now fully typed controls. A future polish
  item if desired.

## Done
Phases 1–5 are complete. What remains is the client-side **Launch Checklist** and **Deployment**
sections (real content, SMTP/GA credentials, VPS + CyberPanel) — both post-build.
