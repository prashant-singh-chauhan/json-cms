{{--
    block_type: page_header
    A simple page title band. Meta keys: heading, subheading, background.
    (Phase 4 expands the core block partial set; this is the minimal version.)
--}}
@php $text = \App\Support\BlockAppearance::text($meta, $meta['background'] ?? 'alt'); @endphp

<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'alt'">
    <div class="mx-auto max-w-3xl text-center">
        <h1 class="text-4xl font-bold sm:text-5xl {{ $text['heading'] }}" @style([$text['style'] => $text['custom']])>{{ $meta['heading'] ?? '' }}</h1>

        @if (! empty($meta['subheading']))
            <p class="mt-4 text-lg {{ $text['muted'] }}" @style([$text['style'] => $text['custom']])>{{ $meta['subheading'] }}</p>
        @endif
    </div>
</x-ui.section>
