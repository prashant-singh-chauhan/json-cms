# Webreca Technologies — Website Developer Guide

**Company:** Webreca Technologies · Web Development · Delhi, India
**Stack:** Laravel 11.x · MySQL 8 · Bootstrap 5.3 · Vanilla JS · Sync SMTP Mail
**Engine:** This guide builds ON the CMS engine from the *Enterprise Agency Platform — Developer Guide* (same `page_structures` / `layout_blocks` / `DynamicBlockLoader` architecture). This document covers everything **Webreca-specific**: sitemap, seed data, brand theming, actual page content, local SEO for Delhi, and VPS deployment.

> Rule carried over from the engine guide: no visitor-facing string is hardcoded. Everything below ships as **database seeders**, so the whole Webreca site content is version-controlled and reproducible with one `php artisan db:seed` — then fully editable from the admin panel.

---

## 1. Site Goals & Positioning

Webreca is a Delhi-based web development company. The website has three jobs, in priority order:

1. **Generate qualified leads** — every page funnels to the quote form; phone/WhatsApp visible at all times (Indian clients strongly prefer WhatsApp-first contact).
2. **Prove capability** — portfolio, tech stack, process transparency.
3. **Rank locally** — "web development company in Delhi", "website designing company Delhi NCR" style queries via on-page SEO + LocalBusiness structured data.

Primary conversion actions: quote form submit, WhatsApp click, phone call click. All three get tracked in `leads_inquiries` / analytics events.

---

## 2. Sitemap → `page_structures` Mapping

| URL | page_identifier | Purpose |
|---|---|---|
| `/` | `home` | Hero, services, metrics, portfolio, testimonials, CTA |
| `/services` | `services-index` | Tabbed catalog of all offerings |
| `/services/{slug}` | `service:{slug}` (fallback template) | Deep-dive per service |
| `/portfolio` | `portfolio` | Filterable work grid |
| `/portfolio/{slug}` | model-backed | Case study detail |
| `/about` | `about` | Story, team, values |
| `/process` | `process` | How Webreca delivers (discovery → design → dev → launch → support) |
| `/blog`, `/blog/{slug}` | `blog` + model-backed | Insights (SEO fuel) |
| `/careers` | `careers` | Openings (can launch hidden; toggle on later) |
| `/contact` | `contact` | Quote form, map, channels |
| `/lp/{slug}` | `lp:{slug}` | Ad landing variants (Google Ads campaigns) |
| `/privacy-policy`, `/terms` | `privacy-policy`, `terms` | Single `rich_text` block each |

---

## 3. Brand Theming (Bootstrap 5.3, one CSS file)

Bootstrap 5.3 supports CSS-variable theming — no Sass build needed, which keeps the project junior-friendly and XAMPP-simple. One file overrides the brand.

**File:** `public/css/webreca-theme.css`

```css
/*
 * Webreca brand layer over Bootstrap 5.3.
 * Palette: deep navy (trust/tech) + electric teal accent + warm white.
 * Adjust the 3 brand hexes below and the whole site follows.
 */
:root {
  --wr-navy:   #0B1F3A;   /* primary dark — headers, footer, hero bg */
  --wr-teal:   #00C2A8;   /* accent — buttons, links, highlights */
  --wr-amber:  #FFB020;   /* small highlights: ratings, badges */
  --wr-bg:     #F7F9FC;   /* section alternate background */

  /* Remap Bootstrap's own variables to the brand */
  --bs-primary: var(--wr-teal);
  --bs-primary-rgb: 0, 194, 168;
  --bs-dark: var(--wr-navy);
  --bs-dark-rgb: 11, 31, 58;
  --bs-link-color: var(--wr-teal);
  --bs-body-font-family: 'Inter', system-ui, -apple-system, sans-serif;
  --bs-body-color: #22304A;
}

/* Headings slightly tighter and darker for a premium feel */
h1, h2, h3, h4 { color: var(--wr-navy); letter-spacing: -0.02em; }

/* Primary button: teal with navy text reads fresher than white-on-teal */
.btn-primary {
  --bs-btn-bg: var(--wr-teal);
  --bs-btn-border-color: var(--wr-teal);
  --bs-btn-color: var(--wr-navy);
  --bs-btn-hover-bg: #00a892;
  --bs-btn-hover-border-color: #00a892;
  --bs-btn-hover-color: #ffffff;
  font-weight: 600;
}

/* Alternating section background used by block partials via $meta['background'] */
.section-alt { background: var(--wr-bg); }
.section-dark { background: var(--wr-navy); color: #E6EDF7; }
.section-dark h1, .section-dark h2, .section-dark h3 { color: #ffffff; }

/* Floating WhatsApp button — always visible, mobile-first market */
.wr-whatsapp-fab {
  position: fixed; right: 20px; bottom: 20px; z-index: 1050;
  width: 56px; height: 56px; border-radius: 50%;
  background: #25D366; color: #fff; display: flex;
  align-items: center; justify-content: center; font-size: 1.6rem;
  box-shadow: 0 6px 20px rgba(0,0,0,.25);
}
```

Font: load **Inter** from Google Fonts in the layout head. Logo files live in `public/images/` and their paths in `global_settings` (`branding.site_logo`, `branding.site_logo_light` for the dark footer).

---

## 4. Webreca Services Catalog (seed content)

Six parent services matching what a Delhi web-dev company actually sells. Sub-services give the mega-menu depth and create individual SEO landing pages.

| Parent service (slug) | Children | Short pitch |
|---|---|---|
| **Custom Web Development** (`custom-web-development`) | Laravel Development, PHP Development, Node.js Development | Tailor-made web applications built for scale and speed |
| **Website Design & Development** (`website-design-development`) | Business Websites, Corporate Websites, Landing Page Design | Fast, responsive, conversion-focused websites |
| **E-commerce Development** (`ecommerce-development`) | WooCommerce, Shopify, Custom Laravel E-commerce | Online stores engineered to sell |
| **CMS Development** (`cms-development`) | WordPress Development, Custom CMS Solutions | Content platforms your team can actually manage |
| **Frontend Development** (`frontend-development`) | React.js Development, Next.js Development | Modern, blazing-fast user interfaces |
| **Website Maintenance & Support** (`website-maintenance`) | AMC Plans, Speed Optimization, Security Hardening | Keep your website fast, secure, and up to date |

Tags to seed (group `technology`): Laravel, PHP, Node.js, React.js, Next.js, WordPress, WooCommerce, Shopify, MySQL, Bootstrap, Tailwind, AWS, VPS Hosting. Tags (group `industry`): E-commerce, Healthcare, Education, Real Estate, Startups, Manufacturing.

---

## 5. Navigation Seed

**header_primary:** Home · Services (dropdown: 6 parents) · Portfolio · Process · About · Blog · Contact (styled as a button via a `css_class` key in meta — or simply the last item targeted in CSS).

**footer_services:** the 6 parent services. **footer_company:** About, Process, Portfolio, Careers, Blog, Contact, Privacy Policy, Terms.

---

## 6. The Master Seeder (complete code)

One seeder creates the whole launch-ready site. Junior devs read this file to understand exactly how content maps to blocks.

**File:** `database/seeders/WebrecaSiteSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\GlobalSetting;
use App\Models\LayoutBlock;
use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use App\Models\PageStructure;
use App\Models\Service;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WebrecaSiteSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedGlobalSettings();
        $services = $this->seedServices();
        $this->seedTags();
        $this->seedNavigation($services);
        $this->seedHomePage();
        $this->seedContactPage();
        $this->seedStaticPages();
    }

    /* -------------------------------------------------- */

    private function seedGlobalSettings(): void
    {
        $settings = [
            // group, key, value_type, payload
            ['branding', 'site_name',        'string', 'Webreca Technologies'],
            ['branding', 'site_logo',        'image',  'images/webreca-logo.svg'],
            ['branding', 'site_logo_light',  'image',  'images/webreca-logo-light.svg'],
            ['branding', 'tagline',          'string', 'Web Development Company in Delhi'],

            ['contact',  'primary_phone',    'string', '+91-9XXXXXXXXX'],
            ['contact',  'whatsapp_number',  'string', '919XXXXXXXXX'],   // digits only, for wa.me links
            ['contact',  'primary_email',    'string', 'hello@webreca.com'],
            ['contact',  'lead_notification_emails', 'string', 'hello@webreca.com'],
            ['contact',  'office_address',   'text',   'Webreca Technologies, [Building / Street], New Delhi, Delhi 1100XX, India'],
            ['contact',  'office_hours',     'string', 'Mon–Sat, 10:00 AM – 7:00 PM IST'],
            ['contact',  'google_maps_embed','text',   ''], // paste the <iframe> src from Google Maps > Share > Embed

            ['social',   'linkedin_url',     'string', 'https://www.linkedin.com/company/webreca-technologies'],
            ['social',   'instagram_url',    'string', ''],
            ['social',   'facebook_url',     'string', ''],

            ['seo',      'default_meta_title', 'string', 'Webreca Technologies | Web Development Company in Delhi'],
            ['seo',      'default_meta_description', 'string',
                'Webreca Technologies is a Delhi-based web development company building custom web applications, business websites, and e-commerce stores in Laravel, React, and WordPress.'],
            ['seo',      'google_analytics_id', 'string', ''],
        ];

        foreach ($settings as [$group, $key, $type, $payload]) {
            GlobalSetting::updateOrCreate(
                ['group' => $group, 'key' => $key],
                ['value_type' => $type, 'payload' => $payload]
            );
        }
    }

    /* -------------------------------------------------- */

    /** @return array<string, Service> parent services keyed by slug */
    private function seedServices(): array
    {
        $catalog = [
            'custom-web-development' => [
                'title' => 'Custom Web Development',
                'pitch' => 'Tailor-made web applications built for scale and speed',
                'children' => ['Laravel Development', 'PHP Development', 'Node.js Development'],
            ],
            'website-design-development' => [
                'title' => 'Website Design & Development',
                'pitch' => 'Fast, responsive, conversion-focused websites',
                'children' => ['Business Websites', 'Corporate Websites', 'Landing Page Design'],
            ],
            'ecommerce-development' => [
                'title' => 'E-commerce Development',
                'pitch' => 'Online stores engineered to sell',
                'children' => ['WooCommerce Development', 'Shopify Development', 'Custom Laravel E-commerce'],
            ],
            'cms-development' => [
                'title' => 'CMS Development',
                'pitch' => 'Content platforms your team can actually manage',
                'children' => ['WordPress Development', 'Custom CMS Solutions'],
            ],
            'frontend-development' => [
                'title' => 'Frontend Development',
                'pitch' => 'Modern, blazing-fast user interfaces',
                'children' => ['React.js Development', 'Next.js Development'],
            ],
            'website-maintenance' => [
                'title' => 'Website Maintenance & Support',
                'pitch' => 'Keep your website fast, secure, and up to date',
                'children' => ['Website AMC Plans', 'Speed Optimization', 'Security Hardening'],
            ],
        ];

        $parents = [];
        $weight = 10;

        foreach ($catalog as $slug => $data) {
            $parent = Service::updateOrCreate(
                ['slug' => $slug],
                [
                    'title'           => $data['title'],
                    'category'        => 'Web Development',
                    'short_pitch'     => $data['pitch'],
                    'priority_weight' => $weight,
                    'is_featured'     => true,
                    'is_active'       => true,
                    'meta_title'      => $data['title'] . ' Company in Delhi | Webreca Technologies',
                    'meta_description'=> $data['pitch'] . '. Talk to Webreca Technologies, a web development company in Delhi.',
                ]
            );

            foreach ($data['children'] as $i => $childTitle) {
                Service::updateOrCreate(
                    ['slug' => Str::slug($childTitle)],
                    [
                        'parent_id'       => $parent->id,
                        'title'           => $childTitle,
                        'category'        => 'Web Development',
                        'priority_weight' => ($i + 1) * 10,
                        'is_active'       => true,
                    ]
                );
            }

            $parents[$slug] = $parent;
            $weight += 10;
        }

        return $parents;
    }

    /* -------------------------------------------------- */

    private function seedTags(): void
    {
        $tech = ['Laravel', 'PHP', 'Node.js', 'React.js', 'Next.js', 'WordPress',
                 'WooCommerce', 'Shopify', 'MySQL', 'Bootstrap', 'Tailwind CSS', 'AWS'];
        $industries = ['E-commerce', 'Healthcare', 'Education', 'Real Estate', 'Startups', 'Manufacturing'];

        foreach ($tech as $name) {
            Tag::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'tag_group' => 'technology']);
        }
        foreach ($industries as $name) {
            Tag::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'tag_group' => 'industry']);
        }
    }

    /* -------------------------------------------------- */

    private function seedNavigation(array $services): void
    {
        // HEADER
        $header = NavigationMenu::updateOrCreate(
            ['menu_location' => 'header_primary'],
            ['name' => 'Main Header Menu', 'is_active' => true]
        );
        $header->rootItems()->delete(); // idempotent reseed

        $topLevel = [
            ['title' => 'Home',      'slug' => '/',          'w' => 10],
            ['title' => 'Services',  'slug' => 'services',   'w' => 20],
            ['title' => 'Portfolio', 'slug' => 'portfolio',  'w' => 30],
            ['title' => 'Process',   'slug' => 'process',    'w' => 40],
            ['title' => 'About',     'slug' => 'about',      'w' => 50],
            ['title' => 'Blog',      'slug' => 'blog',       'w' => 60],
            ['title' => 'Contact',   'slug' => 'contact',    'w' => 70],
        ];

        $created = [];
        foreach ($topLevel as $item) {
            $created[$item['title']] = NavigationItem::create([
                'navigation_menu_id' => $header->id,
                'title'              => $item['title'],
                'routing_slug'       => $item['slug'],
                'priority_weight'    => $item['w'],
            ]);
        }

        // Services dropdown children = the 6 parent services
        foreach (array_values($services) as $i => $service) {
            NavigationItem::create([
                'navigation_menu_id' => $header->id,
                'parent_id'          => $created['Services']->id,
                'title'              => $service->title,
                'routing_slug'       => 'services/' . $service->slug,
                'priority_weight'    => ($i + 1) * 10,
            ]);
        }

        // FOOTER — services column
        $footerServices = NavigationMenu::updateOrCreate(
            ['menu_location' => 'footer_services'],
            ['name' => 'Footer: Services', 'is_active' => true]
        );
        $footerServices->rootItems()->delete();
        foreach (array_values($services) as $i => $service) {
            NavigationItem::create([
                'navigation_menu_id' => $footerServices->id,
                'title'              => $service->title,
                'routing_slug'       => 'services/' . $service->slug,
                'priority_weight'    => ($i + 1) * 10,
            ]);
        }

        // FOOTER — company column
        $footerCompany = NavigationMenu::updateOrCreate(
            ['menu_location' => 'footer_company'],
            ['name' => 'Footer: Company', 'is_active' => true]
        );
        $footerCompany->rootItems()->delete();
        $companyLinks = ['About' => 'about', 'Our Process' => 'process', 'Portfolio' => 'portfolio',
                         'Blog' => 'blog', 'Careers' => 'careers', 'Contact' => 'contact',
                         'Privacy Policy' => 'privacy-policy', 'Terms of Service' => 'terms'];
        $w = 10;
        foreach ($companyLinks as $title => $slug) {
            NavigationItem::create([
                'navigation_menu_id' => $footerCompany->id,
                'title'              => $title,
                'routing_slug'       => $slug,
                'priority_weight'    => $w,
            ]);
            $w += 10;
        }
    }

    /* -------------------------------------------------- */

    private function seedHomePage(): void
    {
        $page = PageStructure::updateOrCreate(
            ['page_identifier' => 'home'],
            [
                'title'            => 'Home',
                'meta_title'       => 'Web Development Company in Delhi | Webreca Technologies',
                'meta_description' => 'Webreca Technologies builds custom web applications, business websites, and e-commerce stores for companies across Delhi NCR and beyond. Laravel · React · WordPress.',
                'is_active'        => true,
            ]
        );
        $page->layoutBlocks()->delete(); // idempotent reseed

        $blocks = [
            [10, 'hero', [
                'heading'    => 'We Build Websites & Web Apps That Grow Your Business',
                'subheading' => 'Webreca Technologies is a Delhi-based web development company delivering custom Laravel applications, high-converting business websites, and e-commerce stores.',
                'alignment'  => 'center',
                'primary_button'   => ['label' => 'Get a Free Quote', 'url' => '/contact'],
                'secondary_button' => ['label' => 'View Our Work',    'url' => '/portfolio'],
            ]],
            [20, 'metric_banner', [
                'background' => 'section-dark',
                'metrics' => [
                    ['value' => '50+',  'label' => 'Projects Delivered'],
                    ['value' => '30+',  'label' => 'Happy Clients'],
                    ['value' => '5+',   'label' => 'Years of Experience'],
                    ['value' => '24h',  'label' => 'Support Response Time'],
                ],
            ]],
            [30, 'service_grid', [
                'heading'       => 'What We Do',
                'subheading'    => 'End-to-end web development services under one roof',
                'featured_only' => true,
                'limit'         => 6,
                'columns'       => 3,
            ]],
            [40, 'tech_stack_marquee', [
                'heading'   => 'Technologies We Work With',
                'tag_group' => 'technology',
            ]],
            [50, 'process_steps', [
                'heading' => 'How We Work',
                'steps' => [
                    ['title' => 'Discovery',       'text' => 'We understand your business, users, and goals before writing a single line of code.'],
                    ['title' => 'Design',          'text' => 'Wireframes and UI designs shared for your approval — no surprises later.'],
                    ['title' => 'Development',     'text' => 'Clean, maintainable code with weekly progress updates you can actually see.'],
                    ['title' => 'Launch & Support','text' => 'Deployment, training, and ongoing maintenance so your site keeps performing.'],
                ],
            ]],
            [60, 'testimonial_grid', [
                'heading' => 'What Our Clients Say',
                'testimonials' => [
                    ['quote' => 'Replace with a real client quote before launch.', 'name' => 'Client Name', 'role' => 'Founder, Company'],
                ],
            ]],
            [70, 'cta_band', [
                'background' => 'section-dark',
                'heading'    => 'Have a project in mind?',
                'subheading' => 'Tell us what you need — get a free consultation and quote within 24 hours.',
                'button'     => ['label' => 'Start Your Project', 'url' => '/contact'],
                'show_whatsapp' => true,
            ]],
        ];

        foreach ($blocks as [$weight, $type, $meta]) {
            LayoutBlock::create([
                'page_structure_id' => $page->id,
                'block_type'        => $type,
                'priority_weight'   => $weight,
                'is_active'         => true,
                'block_meta_json'   => $meta,
            ]);
        }
    }

    /* -------------------------------------------------- */

    private function seedContactPage(): void
    {
        $page = PageStructure::updateOrCreate(
            ['page_identifier' => 'contact'],
            [
                'title'            => 'Contact Us',
                'meta_title'       => 'Contact Webreca Technologies | Web Development Company in Delhi',
                'meta_description' => 'Get a free quote for your website or web application. Call, WhatsApp, or fill the form — Webreca Technologies, New Delhi.',
                'is_active'        => true,
            ]
        );
        $page->layoutBlocks()->delete();

        $blocks = [
            [10, 'page_header', [
                'heading'    => 'Let\'s Build Something Great',
                'subheading' => 'Tell us about your project — we respond within one business day.',
            ]],
            [20, 'quote_form', [
                'heading' => 'Request a Free Quote',
                'budget_ranges' => ['Under ₹50,000', '₹50,000 – ₹1,50,000', '₹1,50,000 – ₹5,00,000', '₹5,00,000+'],
                'timeline_options' => ['ASAP', 'Within 1 month', '1–3 months', 'Just exploring'],
                'show_service_checkboxes' => true,
                'success_message' => 'Thank you! Our team will contact you within 24 hours.',
            ]],
            [30, 'contact_channels', []],   // partial reads phone/email/address/hours from setting()
            [40, 'map_embed', []],          // partial reads google_maps_embed from setting()
        ];

        foreach ($blocks as [$weight, $type, $meta]) {
            LayoutBlock::create([
                'page_structure_id' => $page->id,
                'block_type'        => $type,
                'priority_weight'   => $weight,
                'is_active'         => true,
                'block_meta_json'   => $meta,
            ]);
        }
    }

    /* -------------------------------------------------- */

    private function seedStaticPages(): void
    {
        foreach ([
            'about'          => 'About Webreca Technologies',
            'process'        => 'Our Process',
            'services-index' => 'Our Services',
            'portfolio'      => 'Our Work',
            'blog'           => 'Insights & Blog',
            'careers'        => 'Careers at Webreca',
            'privacy-policy' => 'Privacy Policy',
            'terms'          => 'Terms of Service',
        ] as $identifier => $title) {
            $page = PageStructure::updateOrCreate(
                ['page_identifier' => $identifier],
                ['title' => $title, 'is_active' => true]
            );

            // Give each page at least a header block so nothing renders empty
            if ($page->layoutBlocks()->count() === 0) {
                LayoutBlock::create([
                    'page_structure_id' => $page->id,
                    'block_type'        => 'page_header',
                    'priority_weight'   => 10,
                    'is_active'         => true,
                    'block_meta_json'   => ['heading' => $title],
                ]);
            }
        }
    }
}
```

Register in `database/seeders/DatabaseSeeder.php`:

```php
public function run(): void
{
    $this->call(WebrecaSiteSeeder::class);
}
```

Run: `php artisan migrate --seed`. The site is now browsable end-to-end with real Webreca content.

---

## 7. Webreca-Specific Block Partials

Beyond the engine's core blocks, build these partials (each ~30–60 lines of Blade + Bootstrap):

| block_type | Notes |
|---|---|
| `metric_banner` | Loops `$meta['metrics']`; counters animate with a small IntersectionObserver script |
| `process_steps` | 4-column `row-cols-lg-4` cards with step numbers; stacks on mobile |
| `tech_stack_marquee` | Queries `Tag::where('tag_group', $meta['tag_group'])`; CSS keyframe marquee |
| `quote_form` | Renders budget radios + timeline select + live service checkboxes (`Service::whereNull('parent_id')`); posts to `route('inquiry.store')` via fetch |
| `contact_channels` | Phone (tel: link), WhatsApp (wa.me link), email, address, hours — all from `setting('contact', ...)` |
| `map_embed` | Renders the Google Maps iframe from settings; lazy-load with `loading="lazy"` |

**WhatsApp floating button** — add once in `layouts/frontend.blade.php` (site-wide, not a block):

```blade
@if ($wa = setting('contact', 'whatsapp_number'))
  <a class="wr-whatsapp-fab" target="_blank" rel="noopener"
     href="https://wa.me/{{ $wa }}?text={{ urlencode('Hi Webreca! I want to discuss a website project.') }}"
     aria-label="Chat on WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>
@endif
```

---

## 8. Local SEO for Delhi (launch checklist)

1. **LocalBusiness JSON-LD** in the layout head — content pulled from settings:

```blade
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ProfessionalService",
  "name": "Webreca Technologies",
  "description": "{{ setting('seo', 'default_meta_description') }}",
  "url": "{{ url('/') }}",
  "telephone": "{{ setting('contact', 'primary_phone') }}",
  "email": "{{ setting('contact', 'primary_email') }}",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "{{ setting('contact', 'office_address') }}",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "addressCountry": "IN"
  },
  "areaServed": ["Delhi", "Delhi NCR", "Noida", "Gurgaon", "India"],
  "sameAs": ["{{ setting('social', 'linkedin_url') }}"]
}
</script>
```

2. **Google Business Profile** — create/claim it with the exact same name, address, phone (NAP consistency matters for local ranking). Link it to the site.
3. **Service page titles follow the pattern** `"{Service} Company in Delhi | Webreca Technologies"` (already in the seeder).
4. **Sitemap route** — a simple controller returning XML of all active pages, services, case studies, posts. Register in Google Search Console on day one.
5. **Blog cadence** — the blog exists to target long-tail queries ("website development cost in Delhi", "Laravel vs WordPress for business website"). Two posts/month is enough to start.
6. **Performance** — WebP images, `loading="lazy"` below the fold, Bootstrap from CDN with local fallback. Target: green Core Web Vitals on mobile (most Delhi traffic is mobile).

---

## 9. Deployment (Linux VPS + CyberPanel)

Matches your existing Contabo/CyberPanel production workflow:

1. **Create site** in CyberPanel → `webreca.com` (or your domain) → PHP 8.3, issue SSL via Let's Encrypt.
2. **Document root:** point the vhost to `/home/webreca.com/public_html/public` (Laravel's `public/` dir). In CyberPanel, do this via the vHost Conf (`docRoot` for OpenLiteSpeed) — do **not** move Laravel files into `public_html` root.
3. **Deploy:** `git clone` into `public_html`, then:
   ```bash
   composer install --no-dev --optimize-autoloader
   cp .env.example .env && php artisan key:generate
   # fill DB + SMTP creds in .env, APP_ENV=production, APP_DEBUG=false
   php artisan migrate --seed --force
   php artisan storage:link
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   chown -R webre1234:webre1234 storage bootstrap/cache   # CyberPanel site user
   chmod -R 775 storage bootstrap/cache
   ```
4. **Database:** create via CyberPanel → Databases. If you ever import a local dump, watch the collation — export as `utf8mb4_unicode_ci` to avoid the `utf8mb4_0900_ai_ci` mismatch if the server runs MariaDB.
5. **Cron (one line only** — no queue workers needed since everything is sync):
   ```
   * * * * * cd /home/webreca.com/public_html && php artisan schedule:run >> /dev/null 2>&1
   ```
6. **Backups:** CyberPanel scheduled backups (files + DB) to remote storage, weekly minimum.
7. **Updates workflow:** local (XAMPP) → push to Git → `git pull` on VPS → `php artisan migrate --force` → re-run the three cache commands. Content changes need no deploys at all — that's the whole point of the CMS.

---

## 10. Launch Checklist

- [ ] Replace placeholder phone/email/address in `WebrecaSiteSeeder` (or edit in admin after seeding)
- [ ] Real logo SVGs in `public/images/`
- [ ] At least 4 real portfolio case studies with metrics before going live
- [ ] Replace placeholder testimonial with real client quotes (with permission)
- [ ] SMTP tested on production (send a test inquiry end-to-end)
- [ ] Google Analytics ID + Search Console verification in settings
- [ ] Google Business Profile live and linked
- [ ] 404 page designed (also a CMS page: identifier `error-404`)
- [ ] `robots.txt` + sitemap submitted
- [ ] Mobile walkthrough of every page on a real device
