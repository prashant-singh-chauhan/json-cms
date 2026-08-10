@props([
    'src' => null,
    'name' => '',
    'size' => 'md',
])

@php
    /*
     * Shows the given image when one is set, otherwise falls back to the person's
     * initials on a soft background — so a card never renders an empty photo hole.
     * `src` is a Storage path (e.g. media/jane.jpg).
     */
    $sizes = [
        'sm' => 'size-10 text-sm',
        'md' => 'size-14 text-base',
        'lg' => 'size-24 text-2xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];

    $url = filled($src) ? \Illuminate\Support\Facades\Storage::url($src) : null;

    $initials = collect(explode(' ', trim((string) $name)))
        ->filter()
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-wr-bg font-semibold text-wr-navy', $sizeClass]) }}>
    @if ($url)
        <img src="{{ $url }}" alt="{{ $name }}" loading="lazy" class="size-full object-cover">
    @else
        <span aria-hidden="true">{{ $initials ?: '—' }}</span>
    @endif
</span>
