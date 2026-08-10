{{--
    block_type: rich_text
    A single prose column (used by /privacy-policy, /terms, "Our Story", etc.).
    Meta keys: heading, body (HTML), background. Body is authored in admin and
    rendered as HTML — put <img> tags between paragraphs to place images inline;
    the .wr-prose layer styles them responsively.
--}}
@php $text = \App\Support\BlockAppearance::text($meta, $meta['background'] ?? 'default'); @endphp

<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'default'" :heading="$meta['heading'] ?? null">
    <div class="wr-prose mx-auto max-w-3xl {{ $text['custom'] ? '' : ($text['heading'] === 'text-white' ? 'text-white/90' : 'text-wr-body') }}" @style([$text['style'] => $text['custom']])>
        {!! $meta['body'] ?? '' !!}
    </div>
</x-ui.section>
