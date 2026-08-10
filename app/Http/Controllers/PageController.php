<?php

namespace App\Http\Controllers;

use App\Models\PageStructure;
use App\Services\DynamicBlockLoader;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * The public home page ('/'), rendered through the block engine.
     *
     * Falls back to the welcome splash until the site has been seeded, so a
     * fresh install still shows something at the root URL.
     */
    public function home(DynamicBlockLoader $loader): View
    {
        $page = PageStructure::active()->where('page_identifier', 'home')->first();

        if (! $page) {
            return view('welcome');
        }

        return $this->render($page, $loader);
    }

    /**
     * A CMS page resolved by route binding, e.g. /pages/{identifier} and the
     * admin "Preview" link. Inactive pages 404.
     */
    public function show(PageStructure $page, DynamicBlockLoader $loader): View
    {
        abort_unless($page->is_active, 404);

        return $this->render($page, $loader);
    }

    /**
     * A CMS page whose identifier is baked into the route via ->defaults(),
     * used by the friendly sitemap URLs (/about, /contact, /services, …).
     */
    public function byIdentifier(string $identifier, DynamicBlockLoader $loader): View
    {
        $page = PageStructure::active()->where('page_identifier', $identifier)->firstOrFail();

        return $this->render($page, $loader);
    }

    /**
     * Ad landing pages (/lp/{slug}) are CMS pages identified as 'lp:{slug}',
     * rendered through the same engine.
     */
    public function landing(string $slug, DynamicBlockLoader $loader): View
    {
        $page = PageStructure::active()->where('page_identifier', 'lp:'.$slug)->firstOrFail();

        return $this->render($page, $loader);
    }

    private function render(PageStructure $page, DynamicBlockLoader $loader): View
    {
        return view('pages.show', [
            'page' => $page,
            'blocks' => $loader->render($page),
        ]);
    }
}
