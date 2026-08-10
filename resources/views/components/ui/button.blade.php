@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'submit',
])

@php
    // Renders an <a> when given an href, otherwise a <button>.
    $base = 'inline-flex items-center justify-center gap-2 rounded-lg font-semibold transition disabled:cursor-not-allowed disabled:opacity-50';

    // Primary is teal-on-navy per developer-guide.md section 3 — it reads fresher than white-on-teal.
    // Its colour is driven by --wr-accent so a block's Appearance "accent" field can recolour every
    // button inside it; outside a block the variable is unset and it falls back to the brand teal.
    $variants = [
        'primary' => 'text-wr-navy hover:brightness-95',
        'secondary' => 'bg-wr-navy text-white hover:bg-wr-navy/90',
        'ghost' => 'text-wr-navy ring-1 ring-inset ring-wr-navy/20 hover:bg-wr-bg',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-5 py-2.5 text-sm',
        'lg' => 'px-7 py-3.5 text-base',
    ];

    $classes = $base.' '.($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);

    // Only the primary variant is accent-driven; others keep their fixed colours.
    $style = $variant === 'primary' ? 'background-color: var(--wr-accent, var(--color-wr-teal))' : null;
@endphp

@if ($href)
    <a href="{{ $href }}" @if ($style) style="{{ $style }}" @endif {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" @if ($style) style="{{ $style }}" @endif {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
