# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Conventions

`AGENTS.md` holds the Laravel Boost guidelines (PHP style, Artisan usage, Pint, Pest, Boost MCP tools). Read it — those rules apply to all work here and are not repeated below.

Domain skills live in `.claude/skills/` (`laravel-best-practices`, `pest-testing`, `tailwindcss-development`). Activate the relevant one when working in that domain. `.cursor/skills/` mirrors them; keep the two in sync if either is edited.

## Commands

```bash
composer run dev      # serve + queue:listen + vite, concurrently — the normal dev loop
composer run setup    # first-time: install, .env, key, migrate, npm install, build
composer run test     # config:clear then php artisan test

php artisan test --compact
php artisan test --compact --filter=testName   # single test
vendor/bin/pint --dirty --format agent          # required after editing PHP
npm run build                                   # if a frontend change isn't showing
```

## Architecture

Laravel 13 skeleton on PHP 8.5 with `laravel/ui` Bootstrap auth scaffolding. Application code is essentially just that scaffolding so far: `App\Models\User`, `HomeController`, and the generated `App\Http\Controllers\Auth\*` controllers backed by the framework's auth traits. Blade views under `resources/views/auth/` and `layouts/app.blade.php` are the published `laravel/ui` templates.

Routing is `routes/web.php` only — `/`, `Auth::routes()`, and `/home`. There is no `routes/api.php`; `bootstrap/app.php` registers web + console, exposes a `/up` health endpoint, and renders exceptions as JSON for `api/*` paths, so adding an API means registering that route file there first.

### Frontend: two CSS systems, only one wired up

`vite.config.js` builds `resources/sass/app.scss` (Bootstrap 5 via SCSS) and `resources/js/app.js`. Tailwind v4 and `@tailwindcss/vite` are in `package.json` and `resources/css/app.css` exists, but neither is referenced by the Vite config — Tailwind classes will not compile as things stand. Use Bootstrap for UI work unless deliberately wiring Tailwind into `vite.config.js` and the Blade `@vite` directives.

### Data

Dev runs against MySQL (database `it`, per `.env`), and cache, session, and queue all use database drivers — so migrations must be run before the app boots cleanly. Tests override this in `phpunit.xml` to sqlite `:memory:` with array cache/session and sync queue.

`RefreshDatabase` is commented out in `tests/Pest.php`; enable it there (or per-file) when adding tests that touch the database.
