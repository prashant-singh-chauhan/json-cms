{{--
    block_type: image
    A standalone image to place between other blocks (e.g. between two rich_text
    blocks on About / Terms / Privacy). Meta keys:
      image (Storage path), image_alt, caption, width (prose | wide | full), background
--}}
@php
    // Render the image ourselves (with width + caption), so don't let the section
    // also emit it as a content image.
    $sectionMeta = collect($meta)->except('image')->all();

    $widths = ['prose' => 'max-w-3xl', 'wide' => 'max-w-5xl', 'full' => 'max-w-none'];
    $width = $widths[$meta['width'] ?? 'wide'] ?? $widths['wide'];
@endphp

<x-ui.section :meta="$sectionMeta" :background="$meta['background'] ?? 'default'">
    @if (! empty($meta['image']))
        <figure class="mx-auto {{ $width }}">
            <img
                src="{{ \Illuminate\Support\Facades\Storage::url($meta['image']) }}"
                alt="{{ $meta['image_alt'] ?? $meta['caption'] ?? '' }}"
                loading="lazy"
                class="w-full rounded-xl shadow-sm"
            >
            @if (! empty($meta['caption']))
                <figcaption class="mt-3 text-center text-sm text-wr-body/60">{{ $meta['caption'] }}</figcaption>
            @endif
        </figure>
    @endif
</x-ui.section>
