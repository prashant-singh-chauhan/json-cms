{{--
    block_type: metric_banner
    Meta: background (default dark), metrics[]{value, label}
    Counters animate into view via the IntersectionObserver in app.js.
--}}
@php
    $background = $meta['background'] ?? 'dark';
    $isDark = $background === 'dark';
@endphp

<x-ui.section :meta="$meta" :background="$background">
    <div class="grid grid-cols-2 gap-8 text-center sm:grid-cols-4">
        @foreach ($meta['metrics'] ?? [] as $metric)
            <div>
                <p @class(['text-4xl font-bold sm:text-5xl', 'text-wr-teal' => $isDark, 'text-wr-teal-dark' => ! $isDark])
                    data-counter data-counter-value="{{ $metric['value'] ?? '' }}">{{ $metric['value'] ?? '' }}</p>
                <p @class(['mt-2 text-sm', 'text-wr-navy-soft' => $isDark, 'text-wr-body/70' => ! $isDark])>{{ $metric['label'] ?? '' }}</p>
            </div>
        @endforeach
    </div>
</x-ui.section>
