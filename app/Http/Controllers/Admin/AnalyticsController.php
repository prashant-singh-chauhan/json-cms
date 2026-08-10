<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(): View
    {
        $labels = [
            'quote_form_submit' => 'Quote form submits',
            'whatsapp_click' => 'WhatsApp clicks',
            'phone_click' => 'Phone-call clicks',
        ];

        $totals = AnalyticsEvent::selectRaw('event_type, count(*) as total')
            ->groupBy('event_type')
            ->pluck('total', 'event_type');

        $last30 = AnalyticsEvent::where('created_at', '>=', now()->subDays(30))
            ->selectRaw('event_type, count(*) as total')
            ->groupBy('event_type')
            ->pluck('total', 'event_type');

        return view('admin.analytics.index', [
            'labels' => $labels,
            'totals' => $totals,
            'last30' => $last30,
        ]);
    }
}
