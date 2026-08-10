{{--
    block_type: hero
    Meta: heading, subheading, alignment (center|left), background,
          primary_button{label,url}, secondary_button{label,url}
--}}
@php
    $centered = ($meta['alignment'] ?? 'center') === 'center';
    $text = \App\Support\BlockAppearance::text($meta, $meta['background'] ?? 'default');
@endphp

<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'default'">
    <div @class(['mx-auto max-w-3xl', 'text-center' => $centered])>
        <h1 class="text-4xl font-bold tracking-tight sm:text-5xl lg:text-6xl {{ $text['heading'] }}" @style([$text['style'] => $text['custom']])>{{ $meta['heading'] ?? '' }}</h1>

        @if (! empty($meta['subheading']))
            <p class="mt-6 text-lg {{ $text['muted'] }}" @style([$text['style'] => $text['custom']])>{{ $meta['subheading'] }}</p>
        @endif

        @if (! empty($meta['primary_button']['label']) || ! empty($meta['secondary_button']['label']))
            <div @class(['mt-8 flex flex-wrap gap-4', 'justify-center' => $centered])>
                @if (! empty($meta['primary_button']['label']))
                    <x-ui.button :href="$meta['primary_button']['url'] ?? '#'">{{ $meta['primary_button']['label'] }}</x-ui.button>
                @endif

                @if (! empty($meta['secondary_button']['label']))
                    <x-ui.button :href="$meta['secondary_button']['url'] ?? '#'" variant="ghost">{{ $meta['secondary_button']['label'] }}</x-ui.button>
                @endif
            </div>
        @endif
    </div>
</x-ui.section>
