<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Mail\NewInquiryMail;
use App\Models\AnalyticsEvent;
use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;

class InquiryController extends Controller
{
    /**
     * Store a quote-form submission (fetch POST from the quote_form block).
     * Returns JSON; validation errors come back as 422 for the inline display.
     */
    public function store(StoreInquiryRequest $request): JsonResponse
    {
        $inquiry = Inquiry::create($request->safe()->except('website'));

        $this->notify($inquiry);

        AnalyticsEvent::create([
            'event_type' => 'quote_form_submit',
            'source_page' => $inquiry->source_page,
            'meta' => ['inquiry_id' => $inquiry->id],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Our team will contact you shortly.',
        ]);
    }

    /**
     * Email the lead to the configured recipients (sync SMTP; log driver locally).
     */
    private function notify(Inquiry $inquiry): void
    {
        $recipients = collect(explode(',', (string) setting('contact', 'lead_notification_emails')))
            ->map(fn ($email) => trim($email))
            ->filter()
            ->all();

        if ($recipients) {
            Mail::to($recipients)->send(new NewInquiryMail($inquiry));
        }
    }
}
