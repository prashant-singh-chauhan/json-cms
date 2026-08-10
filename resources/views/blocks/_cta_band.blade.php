{{--
    block_type: cta_band
    Meta: heading, subheading, background (default dark), button{label,url}, show_whatsapp (bool)
--}}
@php
    $background = $meta['background'] ?? 'dark';
    $text = \App\Support\BlockAppearance::text($meta, $background);
    $whatsapp = ! empty($meta['show_whatsapp']) ? setting('contact', 'whatsapp_number') : null;
@endphp

<x-ui.section :meta="$meta" :background="$background">
    <div class="mx-auto max-w-3xl text-center">
        <h2 class="text-3xl font-bold sm:text-4xl {{ $text['heading'] }}" @style([$text['style'] => $text['custom']])>{{ $meta['heading'] ?? '' }}</h2>

        @if (! empty($meta['subheading']))
            <p class="mt-4 text-lg {{ $text['muted'] }}" @style([$text['style'] => $text['custom']])>{{ $meta['subheading'] }}</p>
        @endif

        <div class="mt-8 flex flex-wrap justify-center gap-4">
            @if (! empty($meta['button']['label']))
                <x-ui.button :href="$meta['button']['url'] ?? route('contact')">{{ $meta['button']['label'] }}</x-ui.button>
            @endif

            @if ($whatsapp)
                <a
                    href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Hi Webreca! I want to discuss a website project.') }}"
                    target="_blank" rel="noopener"
                    data-track-event="whatsapp_click"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#25D366] px-5 py-2.5 text-sm font-semibold text-white transition hover:brightness-95"
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Z"/></svg>
                    WhatsApp us
                </a>
            @endif
        </div>
    </div>
</x-ui.section>
