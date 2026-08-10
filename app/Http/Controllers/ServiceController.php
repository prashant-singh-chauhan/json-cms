<?php

namespace App\Http\Controllers;

use App\Models\PageStructure;
use App\Models\Service;
use App\Services\DynamicBlockLoader;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * A single service (/services/{slug}). Guide §2 allows a CMS override page
     * identified as 'service:{slug}'; when present it renders through the block
     * engine, otherwise the default service template is used.
     */
    public function show(Service $service, DynamicBlockLoader $loader): View
    {
        abort_unless($service->is_active, 404);

        $override = PageStructure::active()->where('page_identifier', 'service:'.$service->slug)->first();

        if ($override) {
            return view('pages.show', ['page' => $override, 'blocks' => $loader->render($override)]);
        }

        $service->load(['parent', 'children' => fn ($q) => $q->active()]);

        return view('services.show', [
            'service' => $service,
            'metaTitle' => $service->meta_title ?: $service->title,
            'metaDescription' => $service->meta_description,
        ]);
    }
}
