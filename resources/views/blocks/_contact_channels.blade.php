{{--
    block_type: contact_channels
    Reads everything from setting('contact', …). No meta required.
--}}
@php
    $phone = setting('contact', 'primary_phone');
    $whatsapp = setting('contact', 'whatsapp_number');
    $email = setting('contact', 'primary_email');
    $address = setting('contact', 'office_address');
    $hours = setting('contact', 'office_hours');
@endphp

<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'default'" :heading="$meta['heading'] ?? null">
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @if ($phone)
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" data-track-event="phone_click" class="rounded-xl bg-white p-6 ring-1 ring-wr-navy/10 transition hover:ring-wr-teal/40">
                <p class="text-sm font-semibold text-wr-navy">Call us</p>
                <p class="mt-1 text-wr-body/80">{{ $phone }}</p>
            </a>
        @endif

        @if ($whatsapp)
            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" data-track-event="whatsapp_click" class="rounded-xl bg-white p-6 ring-1 ring-wr-navy/10 transition hover:ring-wr-teal/40">
                <p class="text-sm font-semibold text-wr-navy">WhatsApp</p>
                <p class="mt-1 text-wr-body/80">Chat with us</p>
            </a>
        @endif

        @if ($email)
            <a href="mailto:{{ $email }}" class="rounded-xl bg-white p-6 ring-1 ring-wr-navy/10 transition hover:ring-wr-teal/40">
                <p class="text-sm font-semibold text-wr-navy">Email</p>
                <p class="mt-1 break-words text-wr-body/80">{{ $email }}</p>
            </a>
        @endif

        @if ($address)
            <div class="rounded-xl bg-white p-6 ring-1 ring-wr-navy/10">
                <p class="text-sm font-semibold text-wr-navy">Office</p>
                <p class="mt-1 text-wr-body/80">{{ $address }}</p>
            </div>
        @endif

        @if ($hours)
            <div class="rounded-xl bg-white p-6 ring-1 ring-wr-navy/10">
                <p class="text-sm font-semibold text-wr-navy">Hours</p>
                <p class="mt-1 text-wr-body/80">{{ $hours }}</p>
            </div>
        @endif
    </div>
</x-ui.section>
