<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\JobOpening;
use App\Models\LayoutBlock;
use App\Models\PageStructure;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Realistic-but-clearly-placeholder demo content so the site is browsable
 * end-to-end before real content is added (guide §10 launch checklist). Runs
 * after WebrecaSiteSeeder so tags exist. Idempotent on slug. Cover images are
 * generated on-brand placeholders (DemoImages) — swap for real photography later.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $tags = Tag::pluck('id', 'slug');

        $this->seedCaseStudies($tags);
        $this->seedPosts($tags);
        $this->seedJobs();
        $this->seedLandingPage();
    }

    /** @param  Collection<string, int>  $tags */
    private function seedCaseStudies(Collection $tags): void
    {
        // [title, client, tagSlugs, metrics, sector, blurb, challenge, solution, tech[], quote]
        $studies = [
            [
                'Acme Retail E-commerce', 'Acme Retail', ['woocommerce', 'e-commerce'],
                [['label' => 'Revenue', 'value' => '+42%'], ['label' => 'Load time', 'value' => '1.1s'], ['label' => 'Checkout drop-off', 'value' => '-27%']],
                'a fast, custom online store for a growing fashion retailer',
                'Their old store took over five seconds to load and lost shoppers at checkout. Product management was slow and the design felt dated on mobile.',
                'We rebuilt the storefront on a headless Laravel + WooCommerce stack, streamlined the checkout to a single page, and added fast product search and filtering. The catalogue moved into an admin the team runs themselves.',
                ['Laravel', 'WooCommerce', 'MySQL', 'Tailwind CSS'],
                'Our online enquiries doubled in three months and the store finally feels as premium as our products.',
            ],
            [
                'MediCare Clinic Portal', 'MediCare', ['laravel', 'healthcare'],
                [['label' => 'Bookings', 'value' => '+65%'], ['label' => 'Uptime', 'value' => '99.9%'], ['label' => 'No-shows', 'value' => '-18%']],
                'an online appointment-booking portal for a multi-clinic healthcare group',
                'Patients could only book by phone, creating long queues and missed appointments across five clinics with no shared calendar.',
                'We built a secure booking portal with real-time availability across every clinic, automated SMS and email reminders, and a staff dashboard for managing schedules and patient records.',
                ['Laravel', 'MySQL', 'AWS'],
                'Patients book in seconds now, and our front desk finally has time to focus on care.',
            ],
            [
                'EduLearn LMS Platform', 'EduLearn', ['laravel', 'education'],
                [['label' => 'Active users', 'value' => '12k'], ['label' => 'Courses', 'value' => '300+'], ['label' => 'Completion', 'value' => '+34%']],
                'a video learning platform serving thousands of students',
                'Their content lived across scattered tools with no progress tracking, and video buffered badly for students on slower connections.',
                'We built a custom LMS with adaptive video streaming, course progress and certificates, and instructor analytics — scaled on AWS to handle exam-season traffic spikes.',
                ['Laravel', 'React.js', 'MySQL', 'AWS'],
                'Course completion jumped and our instructors love the analytics. It just works, even at peak load.',
            ],
            [
                'UrbanNest Real Estate', 'UrbanNest', ['next-js', 'real-estate'],
                [['label' => 'Leads', 'value' => '+80%'], ['label' => 'Bounce', 'value' => '-30%'], ['label' => 'Time on site', 'value' => '+2.4x']],
                'a property-listing site with map search and lead capture',
                'The existing site was slow to search, invisible on Google, and captured almost no enquiries from serious buyers.',
                'We built a fast Next.js listings site with map-based search, saved-search alerts, and lead-capture forms wired to their CRM, with SEO-optimised listing pages for every property.',
                ['Next.js', 'Node.js', 'Tailwind CSS'],
                'We are getting more qualified leads than ever, and buyers actually spend time browsing now.',
            ],
            [
                'LaunchPad Startup Site', 'LaunchPad', ['react-js', 'startups'],
                [['label' => 'Signups', 'value' => '3.2k'], ['label' => 'CVR', 'value' => '+28%'], ['label' => 'Launch time', 'value' => '2 wks']],
                'a marketing site and waitlist for a fast-moving startup',
                'They needed to launch fast to capture early demand, with a site that could change weekly as their positioning evolved.',
                'We shipped a polished React marketing site with a waitlist flow and analytics in two weeks, built on reusable sections the founders can rearrange themselves.',
                ['React.js', 'Next.js', 'Tailwind CSS'],
                'From nothing to 3,000 signups in a month. Webreca moved as fast as we did.',
            ],
            [
                'FactoryFlow Manufacturing', 'FactoryFlow', ['php', 'manufacturing'],
                [['label' => 'Efficiency', 'value' => '+35%'], ['label' => 'Errors', 'value' => '-50%'], ['label' => 'Reports', 'value' => 'Real-time']],
                'an internal operations dashboard replacing manual spreadsheets',
                'Production data lived in fragile spreadsheets, so reporting was slow, error-prone, and always out of date by the time it reached managers.',
                'We built a Laravel operations dashboard that pulls shop-floor data into real-time reports, with role-based access and automated alerts when a line falls behind.',
                ['PHP', 'Laravel', 'MySQL'],
                'We replaced a dozen spreadsheets with one dashboard. Decisions that took days now take minutes.',
            ],
        ];

        foreach ($studies as $i => [$title, $client, $tagSlugs, $metrics, $blurb, $challenge, $solution, $tech, $quote]) {
            $study = CaseStudy::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'client_name' => $client,
                    'summary' => ucfirst($blurb).' — designed and built by Webreca Technologies. (Placeholder case study; replace with the real project before launch.)',
                    'body' => $this->caseStudyBody($title, $challenge, $solution, $tech, $metrics, $quote, $client),
                    'cover_image' => DemoImages::cover($title),
                    'metrics_json' => $metrics,
                    'is_featured' => $i < 3,
                    'is_active' => true,
                    'meta_title' => "{$title} — Case Study | Webreca Technologies",
                    'meta_description' => "See how Webreca Technologies built {$blurb} for {$client}.",
                ],
            );

            $study->tags()->sync($tags->only($tagSlugs)->values()->all());
        }
    }

    /**
     * A rich, per-project case-study body. Uses utility classes (not a prose plugin)
     * so it renders styled, and embeds a project image, tech stack, and results.
     *
     * @param  array<int, string>  $tech
     * @param  array<int, array{label: string, value: string}>  $metrics
     */
    private function caseStudyBody(string $title, string $challenge, string $solution, array $tech, array $metrics, string $quote, string $client): string
    {
        $image = Storage::url(DemoImages::cover($title.' screens'));

        $pills = collect($tech)->map(fn ($t) => '<span class="rounded-full bg-wr-navy/5 px-3 py-1 text-xs font-medium text-wr-navy">'.e($t).'</span>')->implode('');

        $results = collect($metrics)->map(fn ($m) => '<li class="flex items-start gap-2"><span class="mt-0.5 text-wr-teal-dark">&#10003;</span><span><strong class="text-wr-navy">'.e($m['value']).'</strong> '.e($m['label']).'</span></li>')->implode('');

        return <<<HTML
        <img src="{$image}" alt="{$title} screens" loading="lazy" class="mb-8 w-full rounded-xl shadow-sm">

        <h2 class="text-2xl font-bold text-wr-navy">The challenge</h2>
        <p class="mt-2 text-wr-body/80">{$challenge}</p>

        <h2 class="mt-8 text-2xl font-bold text-wr-navy">What we built</h2>
        <p class="mt-2 text-wr-body/80">{$solution}</p>

        <h3 class="mt-8 text-lg font-semibold text-wr-navy">Technology</h3>
        <div class="mt-3 flex flex-wrap gap-2">{$pills}</div>

        <h3 class="mt-8 text-lg font-semibold text-wr-navy">The results</h3>
        <ul class="mt-3 space-y-2 text-wr-body/80">{$results}</ul>

        <blockquote class="mt-8 border-l-4 border-wr-teal bg-wr-bg p-5 text-lg italic text-wr-navy">
            &ldquo;{$quote}&rdquo;
            <footer class="mt-2 text-sm not-italic text-wr-body/60">— {$client}</footer>
        </blockquote>
        HTML;
    }

    /** @param  Collection<string, int>  $tags */
    private function seedPosts(Collection $tags): void
    {
        $posts = [
            ['Laravel vs WordPress for Your Business Website', ['laravel', 'wordpress']],
            ['How Much Does a Website Cost in Delhi?', ['startups']],
            ['5 Ways to Speed Up Your WooCommerce Store', ['woocommerce', 'e-commerce']],
            ['Why React and Next.js Win for Modern Web Apps', ['react-js', 'next-js']],
            ['A Practical SEO Checklist for New Websites', ['startups']],
            ['Choosing Between Shopify and Custom E-commerce', ['shopify', 'e-commerce']],
        ];

        foreach ($posts as $i => [$title, $tagSlugs]) {
            $post = Post::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'excerpt' => 'A short, practical take on '.Str::lower($title).'. (Placeholder post — replace before launch.)',
                    'body' => $this->postBody($title),
                    'cover_image' => DemoImages::cover($title),
                    'published_at' => now()->subDays(($i + 1) * 5),
                    'is_active' => true,
                    'meta_title' => "{$title} | Webreca Technologies Blog",
                    'meta_description' => 'Practical web development advice from the Webreca Technologies team.',
                ],
            );

            $post->tags()->sync($tags->only($tagSlugs)->values()->all());
        }
    }

    private function postBody(string $title): string
    {
        $figure = Storage::url(DemoImages::cover($title.' figure'));

        return <<<HTML
        <p>This is placeholder copy for “{$title}”. Replace it with the real article, written for the
        long-tail search queries your customers actually type.</p>
        <p>Modern web-development readers skim, so lead with the answer, back it with specifics, and
        keep paragraphs short. Add examples, a comparison table where it helps, and a clear call to
        action at the end.</p>
        <figure>
            <img src="{$figure}" alt="{$title}">
            <figcaption>An illustration placed between paragraphs — swap for a real screenshot.</figcaption>
        </figure>
        <h2>Key takeaways</h2>
        <ul>
            <li>Explain the decision in plain language</li>
            <li>Show real numbers and trade-offs</li>
            <li>Point readers to a relevant service or a free quote</li>
        </ul>
        HTML;
    }

    private function seedJobs(): void
    {
        $jobs = [
            ['Laravel Developer', 'New Delhi / Remote', 'Full-time'],
            ['Frontend Engineer (React)', 'New Delhi', 'Full-time'],
            ['UI/UX Designer', 'Remote', 'Contract'],
        ];

        foreach ($jobs as [$title, $location, $type]) {
            JobOpening::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'location' => $location,
                    'employment_type' => $type,
                    'description' => '<p>Placeholder role description. List responsibilities and requirements here.</p>',
                    'is_active' => true,
                ],
            );
        }
    }

    private function seedLandingPage(): void
    {
        $page = PageStructure::updateOrCreate(
            ['page_identifier' => 'lp:free-website-audit'],
            [
                'title' => 'Free Website Audit',
                'meta_title' => 'Free Website Audit | Webreca Technologies',
                'meta_description' => 'Get a free, no-obligation audit of your website’s speed, SEO, and conversions from Webreca Technologies.',
                'is_active' => true,
            ],
        );

        $page->layoutBlocks()->delete();

        $blocks = [
            ['hero', [
                'heading' => 'Get a Free Website Audit',
                'subheading' => 'We will review your site’s speed, SEO, and conversion gaps — and show you exactly what to fix.',
                'alignment' => 'center',
                'background_image' => DemoImages::banner('Free Website Audit'),
                'primary_button' => ['label' => 'Claim My Free Audit', 'url' => '#audit'],
            ]],
            ['metric_banner', [
                'background' => 'dark',
                'metrics' => [
                    ['value' => '30-pt', 'label' => 'Average Speed Gain'],
                    ['value' => '48h', 'label' => 'Audit Turnaround'],
                    ['value' => 'Free', 'label' => 'No Obligation'],
                ],
            ]],
            ['quote_form', [
                'heading' => 'Request Your Audit',
                'budget_ranges' => ['Just exploring', 'Ready to invest'],
                'timeline_options' => ['ASAP', 'This month', 'This quarter'],
                'show_service_checkboxes' => false,
                'success_message' => 'Thanks! We will send your free audit within 2 business days.',
            ]],
        ];

        foreach ($blocks as $i => [$type, $meta]) {
            LayoutBlock::create([
                'page_structure_id' => $page->id,
                'block_type' => $type,
                'priority_weight' => ($i + 1) * 10,
                'is_active' => true,
                'block_meta_json' => $meta,
            ]);
        }
    }
}
