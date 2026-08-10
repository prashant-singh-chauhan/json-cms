@props([
    'name',
    'label' => null,
    'value' => 1,
    'checked' => false,
    'hint' => null,
])

@php
    $id = $attributes->get('id', $name);
    $isChecked = (bool) old($name, $checked);
@endphp

<div class="flex items-start gap-3">
    <input
        type="checkbox"
        name="{{ $name }}"
        id="{{ $id }}"
        value="{{ $value }}"
        @checked($isChecked)
        @if ($hint) aria-describedby="{{ $id }}-hint" @endif
        {{ $attributes->except('id')->class('mt-0.5 size-4 rounded border-wr-navy/30 text-wr-teal focus:ring-wr-teal') }}
    >

    <div>
        @if ($label)
            <label for="{{ $id }}" class="text-sm font-medium text-wr-navy">{{ $label }}</label>
        @endif

        @if ($hint)
            <p id="{{ $id }}-hint" class="text-sm text-wr-body/60">{{ $hint }}</p>
        @endif
    </div>
</div>

@error($name)
    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
