<?php

use App\Models\CaseStudy;
use App\Models\Post;
use App\Models\Service;
use Database\Seeders\DemoContentSeeder;
use Database\Seeders\WebrecaSiteSeeder;

beforeEach(function () {
    $this->seed([WebrecaSiteSeeder::class, DemoContentSeeder::class]);
});

it('serves sitemap.xml as valid xml', function () {
    $response = $this->get('/sitemap.xml')
        ->assertSuccessful()
        ->assertHeader('Content-Type', 'application/xml');

    // Well-formed XML: parses without libxml errors.
    $previous = libxml_use_internal_errors(true);
    $xml = simplexml_load_string($response->getContent());
    libxml_use_internal_errors($previous);

    expect($xml)->not->toBeFalse();
});

it('lists active static, service, case-study, and post URLs', function () {
    $service = Service::active()->firstOrFail();
    $study = CaseStudy::active()->firstOrFail();
    $post = Post::published()->firstOrFail();

    $this->get('/sitemap.xml')
        ->assertSee(url('/'), false)
        ->assertSee(url('/contact'), false)
        ->assertSee(route('services.show', $service), false)
        ->assertSee(route('portfolio.show', $study), false)
        ->assertSee(route('blog.show', $post), false);
});

it('omits inactive content from the sitemap', function () {
    $service = Service::active()->firstOrFail();
    $service->update(['is_active' => false]);

    $this->get('/sitemap.xml')
        ->assertDontSee(route('services.show', $service), false);
});
