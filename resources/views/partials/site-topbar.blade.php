{{-- Thin utility bar above the header: quick contact + social. All from settings. --}}
@php
    $phone = setting('contact', 'primary_phone');
    $email = setting('contact', 'primary_email');
    $whatsapp = setting('contact', 'whatsapp_number');
    $hours = setting('contact', 'office_hours');
    $phoneHref = $phone ? preg_replace('/[^0-9+]/', '', $phone) : null;
@endphp

@if ($phone || $email || $whatsapp)
    <div class="bg-wr-navy text-wr-navy-soft">
        <div class="mx-auto flex min-h-10 max-w-7xl flex-wrap items-center justify-between gap-x-5 gap-y-1 px-4 py-1.5 text-sm sm:px-6 lg:px-8">
            {{-- Left: office hours (hidden on small screens). --}}
            <div class="hidden items-center gap-2 md:flex">
                @if ($hours)
                    <svg class="size-4 text-wr-teal" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
                    </svg>
                    <span class="text-wr-navy-soft/80">{{ $hours }}</span>
                @endif
            </div>

            {{-- Right: call, email, WhatsApp, social. --}}
            <div class="flex flex-1 flex-wrap items-center justify-end gap-x-4 gap-y-1 sm:gap-x-5">
                @if ($phone)
                    <a href="tel:{{ $phoneHref }}" data-track-event="phone_click" class="inline-flex items-center gap-1.5 hover:text-white">
                        <svg class="size-4 text-wr-teal" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                        </svg>
                        <span class="hidden sm:inline">{{ $phone }}</span>
                        <span class="sm:hidden">Call</span>
                    </a>
                @endif

                @if ($email)
                    <a href="mailto:{{ $email }}" class="hidden items-center gap-1.5 hover:text-white md:inline-flex">
                        <svg class="size-4 text-wr-teal" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                        <span>{{ $email }}</span>
                    </a>
                @endif

                @if ($whatsapp)
                    <a
                        href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Hi Webreca! I want to discuss a website project.') }}"
                        target="_blank" rel="noopener"
                        data-track-event="whatsapp_click"
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#25D366] px-3 py-1 text-xs font-semibold text-white transition hover:brightness-95"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Z"/></svg>
                        WhatsApp
                    </a>
                @endif

                <x-social-icons size="size-4" class="hidden text-wr-navy-soft lg:flex" />
            </div>
        </div>
    </div>
@endif
