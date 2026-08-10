# Phase 1 Summary — Foundation, Tailwind, Auth, Admin Shell

Status: **complete**. Every box in Phase 1 of `build-checklist.md` is ticked and the
verification block passes. Written for review before Phase 2 (the CMS block engine) begins.

## What was built

### Build pipeline
- Bootstrap 5 and Sass removed; `resources/sass/` is gone. `package.json` carries only
  `tailwindcss` + `@tailwindcss/vite`, `jquery`, `vite`, `laravel-vite-plugin`, `concurrently`.
- `vite.config.js` uses the `@tailwindcss/vite` plugin; inputs are `resources/css/app.css`
  and `resources/js/app.js`.
- jQuery imported in `app.js` and exposed as `window.$` / `window.jQuery` so inline Blade
  `<script>` blocks can use it. `app.js` also holds the shared behaviours: sidebar toggle,
  dismissible flash messages, and a `data-confirm` guard.

### Brand theme (guide §3 → Tailwind)
- `resources/css/app.css` defines the brand tokens in a Tailwind `@theme` block:
  `--color-wr-navy #0B1F3A`, `--color-wr-teal #00C2A8`, `--color-wr-amber #FFB020`,
  `--color-wr-bg #F7F9FC`, `--color-wr-body #22304A`, plus derived `wr-teal-dark` and
  `wr-navy-soft` for hovers and on-navy text.
- Inter is loaded via `--font-sans`; layouts `preconnect` to the font host in `<head>`.
- Base layer styles: navy tight-tracked headings, and a visible `:focus-visible` teal ring
  everywhere (keyboard-accessibility requirement carried through the whole build).

### Auth migrated to Tailwind
- `layouts/app.blade.php` rewritten in Tailwind; every `auth/*` view (login, register, verify,
  the three password views) plus `home.blade.php` rebuilt. A shared `<x-auth.card>` wraps the
  auth forms. No Bootstrap class names remain anywhere in `resources/views/` (verified by grep;
  earlier matches like `container` / `text-center` / `mb-3` are Tailwind utilities that share
  the names). `welcome.blade.php` is left as the stock `/` page — it is replaced by the CMS
  frontend layout in Phase 2.

### Admin access control
- Migration `add_is_admin_to_users_table` adds an `is_admin` boolean (default false) after
  `email`. Applied to the dev database.
- `EnsureUserIsAdmin` middleware `abort_unless($request->user()?->is_admin, 403)`; a 403 (not
  a redirect) so a logged-in-but-unauthorised account is obvious. Aliased as `admin` in
  `bootstrap/app.php`.
- `/admin` route group guarded by `['auth', 'admin']`, named `admin.`, currently exposing
  `admin.dashboard`.
- `DatabaseSeeder` seeds `admin@webreca.com` (is_admin true) and `test@example.com`
  (is_admin false), both idempotent via `updateOrCreate`. **Change the seeded password before
  launch.**

### Admin shell
- `layouts/admin.blade.php`: off-canvas sidebar (translated off-screen on mobile, static from
  `lg:`), sticky topbar with a jQuery mobile toggle, backdrop-to-close, a "skip to content"
  link, `aria-current` on the active nav item, and a logout form. Sidebar nav is a single
  `$adminNavigation` array — Phases 2–3 append to it.
- Global flash partial via `<x-ui.flash>` (success / error), dismissible.
- Dashboard page with placeholder `<x-admin.stat>` tiles.

### Reusable Blade components
- UI: `<x-ui.button>` (primary / secondary / ghost, teal-on-navy), `<x-ui.card>`,
  `<x-ui.section>` (handles `default` / `alt` / `dark` `background` variants),
  `<x-ui.input>` / `<x-ui.textarea>` / `<x-ui.select>` / `<x-ui.checkbox>` (label + inline
  error + `aria-describedby`).
- Admin: `<x-admin.page>` (title, actions slot, breadcrumb), `<x-admin.table>` (header slot,
  empty state, pagination slot), `<x-admin.stat>`.

## Verification results (all green)

| Check | Result |
|---|---|
| `php artisan about` | clean — MySQL, database cache/session/queue, mail=log |
| `php artisan route:list` | admin group present (`admin.dashboard`) |
| `npm run build` | succeeds; 4 modules, `app.css` 27.4 kB / `app.js` 87.9 kB, no Bootstrap in bundle |
| Admin → `/admin` | middleware returns 200 |
| Non-admin → `/admin` | middleware aborts 403 |
| `is_admin` migration | applied to dev DB |
| `vendor/bin/pint --dirty --format agent` | passed |

Access control was verified by driving `EnsureUserIsAdmin` directly against the two seeded
users. Responsiveness at 375px is by construction: the sidebar is off-canvas below `lg` with a
jQuery toggle and backdrop — worth one manual glance in a browser during Phase 2.

## Deviations / notes for reviewers
- **jQuery instead of Alpine.js**, and **Tailwind v4 instead of Bootstrap 5.3** — both are
  approved project-direction changes recorded in the checklist's Decisions block. Guide §3's
  `public/css/webreca-theme.css` is intentionally **not** created; its tokens live in the
  `@theme` block instead.
- Section background meta uses Tailwind-native `default` / `alt` / `dark` (not §6's
  `section-alt` / `section-dark`). This resurfaces in the Phase 5 seeder as a known §6 deviation.
- `storage` is **not yet linked** (`php artisan storage:link` is a Phase 2 / §2.6 item).

## Ready for Phase 2
Foundation, theme, auth, access control, admin shell, and the shared component library are in
place — the CMS block engine (page_structures / layout_blocks / DynamicBlockLoader) can build
on top.
