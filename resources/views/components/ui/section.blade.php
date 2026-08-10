@props([
    'background' => 'default',
    'meta' => [],
    'heading' => null,
    'subheading' => null,
])

@php
    /*
     * Every block partial wraps itself in this component. The `background` value comes
     * straight from a block's block_meta_json, so admins pick the look from the dashboard.
     * Tokens: default | alt | dark.
     *
     * The admin "Appearance" fields (shared by every block) also live in the block meta
     * and are passed through here as $meta. They override the token look per block:
     *   background_color  — solid section background
     *   background_image  — image behind the block (with a dark overlay for legibility)
     *   text_color        — cascades to the block's text
     *   accent_color      — exposed as --wr-accent for buttons/links inside the block
     *   image / image_alt — a content image shown inside the block (distinct from the
     *                       decorative background_image above)
     */
    $backgrounds = [
        'default' => 'bg-white',
        'alt' => 'bg-wr-bg',
        'dark' => 'bg-wr-navy text-wr-navy-soft',
    ];

    $bgColor = $meta['background_color'] ?? null;
    $textColor = $meta['text_color'] ?? null;
    $accent = $meta['accent_color'] ?? null;
    $bgImage = ! empty($meta['background_image'])
        ? \Illuminate\Support\Facades\Storage::url($meta['background_image'])
        : null;

    $isDark = $background === 'dark' || (bool) $bgImage;

    // Inline overrides from the Appearance fields.
    $styles = [];
    if ($bgColor) {
        $styles[] = 'background-color: '.$bgColor;
    }
    if ($textColor) {
        $styles[] = 'color: '.$textColor;
    }
    if ($accent) {
        $styles[] = '--wr-accent: '.$accent;
    }
    if ($bgImage) {
        // Overlay keeps text readable over any photo.
        $styles[] = "background-image: linear-gradient(rgba(11,31,58,.7), rgba(11,31,58,.7)), url('{$bgImage}')";
    }
    $style = implode('; ', $styles);

    // Only fall back to a token background when no custom colour/image is set.
    $useToken = ! $bgColor && ! $bgImage;

    // A custom text colour is allowed to cascade; otherwise use the token colours.
    $headingClass = $textColor ? '' : ($isDark ? 'text-white' : 'text-wr-navy');
    $subheadingClass = $textColor ? '' : ($isDark ? 'text-wr-navy-soft' : 'text-wr-body/70');
@endphp

<section
    @if ($style) style="{{ $style }}" @endif
    {{ $attributes->class([
        $useToken ? ($backgrounds[$background] ?? $backgrounds['default']) : '',
        'bg-cover bg-center' => (bool) $bgImage,
        'text-white' => $bgImage && ! $textColor,
        'py-16 sm:py-20 lg:py-24',
    ]) }}
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($heading || $subheading)
            <div class="mx-auto mb-12 max-w-2xl text-center">
                @if ($heading)
                    <h2 class="text-3xl font-bold sm:text-4xl {{ $headingClass }}">{{ $heading }}</h2>
                @endif

                @if ($subheading)
                    <p class="mt-4 text-lg {{ $subheadingClass }}">{{ $subheading }}</p>
                @endif
            </div>
        @endif

        @if (! empty($meta['image']))
            {{-- Optional content image, shown above the block's content. --}}
            <div class="mb-12 flex justify-center">
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::url($meta['image']) }}"
                    alt="{{ $meta['image_alt'] ?? $heading ?? '' }}"
                    loading="lazy"
                    class="max-h-[28rem] w-full max-w-4xl rounded-2xl object-cover shadow-sm"
                >
            </div>
        @endif

        {{ $slot }}
    </div>
</section>
