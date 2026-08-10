<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\PageStructure;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class SitemapController extends Controller
{
    /** Friendly URLs for the CMS page identifiers that have their own route. */
    private const PAGE_PATHS = [
        'home' => '/',
        'services-index' => '/services',
        'portfolio' => '/portfolio',
        'blog' => '/blog',
        'about' => '/about',
        'process' => '/process',
        'careers' => '/careers',
        'contact' => '/contact',
        'privacy-policy' => '/privacy-policy',
        'terms' => '/terms',
    ];

    /**
     * XML sitemap of every active, publicly reachable URL (guide §8.4).
     */
    public function index(): Response
    {
        $urls = collect();

        foreach (PageStructure::active()->get() as $page) {
            if (isset(self::PAGE_PATHS[$page->page_identifier])) {
                $urls->push(url(self::PAGE_PATHS[$page->page_identifier]));
            } elseif (Str::startsWith($page->page_identifier, 'lp:')) {
                $urls->push(url('/lp/'.Str::after($page->page_identifier, 'lp:')));
            }
        }

        Service::active()->get()->each(fn ($s) => $urls->push(route('services.show', $s)));
        CaseStudy::active()->get()->each(fn ($c) => $urls->push(route('portfolio.show', $c)));
        Post::published()->get()->each(fn ($p) => $urls->push(route('blog.show', $p)));

        $xml = view('sitemap', ['urls' => $urls->unique()->values()])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
