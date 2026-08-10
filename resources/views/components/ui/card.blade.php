@props([
    'href' => null,
    'padding' => 'p-6',
])

@php
    $classes = 'rounded-xl bg-white shadow-sm ring-1 ring-wr-navy/10 '.$padding;
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes.' block transition hover:shadow-md hover:ring-wr-teal/40') }}>
        {{ $slot }}
    </a>
@else
    <div {{ $attributes->class($classes) }}>{{ $slot }}</div>
@endif
