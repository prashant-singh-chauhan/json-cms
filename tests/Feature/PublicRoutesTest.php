<?php

use App\Models\CaseStudy;
use App\Models\PageStructure;
use App\Models\Post;
use App\Models\Service;
use Database\Seeders\DemoContentSeeder;
use Database\Seeders\WebrecaSiteSeeder;

/*
 * Every URL in the developer-guide §2 sitemap must render. The seeders provide
 * the pages, services, case studies, and posts the routes resolve against.
 */
beforeEach(function () {
    $this->seed([WebrecaSiteSeeder::class, DemoContentSeeder::class]);
});

it('renders every static sitemap page', function (string $path) {
    $this->get($path)->assertSuccessful();
})->with([
    'home' => '/',
    'services index' => '/services',
    'portfolio index' => '/portfolio',
    'blog index' => '/blog',
    'about' => '/about',
    'process' => '/process',
    'careers' => '/careers',
    'contact' => '/contact',
    'privacy policy' => '/privacy-policy',
    'terms' => '/terms',
]);

it('renders a service detail page', function () {
    $service = Service::active()->whereNotNull('slug')->firstOrFail();

    $this->get(route('services.show', $service))->assertSuccessful();
});

it('renders a portfolio case-study page', function () {
    $study = CaseStudy::active()->firstOrFail();

    $this->get(route('portfolio.show', $study))->assertSuccessful();
});

it('renders a blog post page', function () {
    $post = Post::published()->firstOrFail();

    $this->get(route('blog.show', $post))->assertSuccessful();
});

it('renders a landing page', function () {
    $this->get('/lp/free-website-audit')->assertSuccessful();
});

it('serves robots.txt referencing the sitemap', function () {
    $this->get('/robots.txt')
        ->assertSuccessful()
        ->assertSee('Sitemap: '.url('/sitemap.xml'));
});

it('404s an inactive page', function () {
    PageStructure::where('page_identifier', 'about')->update(['is_active' => false]);

    $this->get('/about')->assertNotFound();
});
