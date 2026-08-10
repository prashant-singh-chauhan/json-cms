<?php

use App\Mail\NewInquiryMail;
use App\Models\AnalyticsEvent;
use App\Models\GlobalSetting;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Mail;

/*
 * The quote_form block posts here via fetch. A valid submit stores the lead,
 * notifies, and records a conversion event; bad input and the honeypot are
 * rejected with 422 JSON and nothing is stored.
 */
function validInquiry(array $overrides = []): array
{
    return array_merge([
        'name' => 'Priya Sharma',
        'email' => 'priya@example.com',
        'phone' => '+91-9876543210',
        'company' => 'Sharma Retail',
        'budget' => 'Under ₹50,000',
        'timeline' => 'ASAP',
        'services' => ['Custom Web Development'],
        'message' => 'Need an e-commerce store.',
        'source_page' => '/contact',
    ], $overrides);
}

it('stores a valid inquiry and returns success json', function () {
    Mail::fake();

    $this->postJson('/inquiry', validInquiry())
        ->assertSuccessful()
        ->assertJson(['success' => true]);

    expect(Inquiry::where('email', 'priya@example.com')->exists())->toBeTrue();
});

it('records a quote_form_submit analytics event', function () {
    Mail::fake();

    $this->postJson('/inquiry', validInquiry());

    expect(AnalyticsEvent::where('event_type', 'quote_form_submit')->count())->toBe(1);
});

it('emails the configured recipients on submit', function () {
    Mail::fake();
    GlobalSetting::create([
        'group' => 'contact',
        'key' => 'lead_notification_emails',
        'value_type' => 'string',
        'payload' => 'hello@webreca.com',
    ]);

    $this->postJson('/inquiry', validInquiry());

    Mail::assertSent(NewInquiryMail::class);
});

it('rejects invalid input with 422 and stores nothing', function (array $payload) {
    $this->postJson('/inquiry', $payload)
        ->assertUnprocessable();

    expect(Inquiry::count())->toBe(0);
})->with([
    'missing name' => [fn () => validInquiry(['name' => ''])],
    'invalid email' => [fn () => validInquiry(['email' => 'not-an-email'])],
    'honeypot filled' => [fn () => validInquiry(['website' => 'http://spam.example'])],
]);
