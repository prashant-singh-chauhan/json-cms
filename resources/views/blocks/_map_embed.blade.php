{{--
    block_type: map_embed
    Renders the Google Maps iframe whose src is stored in
    setting('contact', 'google_maps_embed'). Lazy-loaded.
--}}
@php
    $embed = setting('contact', 'google_maps_embed');
    // Honour the shared Appearance background colour (the map itself is the content,
    // so text/image/accent don't apply here).
    $bgColor = $meta['background_color'] ?? null;
@endphp

@if ($embed)
    <section aria-label="Map" @if ($bgColor) style="background-color: {{ $bgColor }}" @endif>
        @if (! empty($meta['image']))
            <img src="{{ \Illuminate\Support\Facades\Storage::url($meta['image']) }}" alt="{{ $meta['image_alt'] ?? '' }}" loading="lazy" class="block h-48 w-full object-cover sm:h-56">
        @endif
        <iframe
            src="{{ $embed }}"
            title="Office location map"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            class="block h-80 w-full border-0 sm:h-96"
        ></iframe>
    </section>
@endif
