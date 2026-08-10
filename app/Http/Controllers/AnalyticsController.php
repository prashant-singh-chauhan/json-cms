<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class AnalyticsController extends Controller
{
    /**
     * Record a first-party conversion event (WhatsApp / phone click), sent by a
     * small fetch beacon from the frontend. Returns 204.
     */
    public function track(Request $request): Response
    {
        $validated = $request->validate([
            'event_type' => ['required', Rule::in(AnalyticsEvent::TYPES)],
            'source_page' => ['nullable', 'string', 'max:255'],
        ]);

        AnalyticsEvent::create($validated);

        return response()->noContent();
    }
}
