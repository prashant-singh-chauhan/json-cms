<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * A single case study (/portfolio/{slug}). Inactive studies 404.
     */
    public function show(CaseStudy $caseStudy): View
    {
        abort_unless($caseStudy->is_active, 404);

        $caseStudy->load('tags');

        return view('portfolio.show', [
            'caseStudy' => $caseStudy,
            'metaTitle' => $caseStudy->meta_title ?: $caseStudy->title,
            'metaDescription' => $caseStudy->meta_description,
        ]);
    }
}
