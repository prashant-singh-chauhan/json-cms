@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'required' => false,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);

    // Point the input at its hint and error text so screen readers announce them.
    $describedBy = array_filter([
        $hint ? $id.'-hint' : null,
        $hasError ? $id.'-error' : null,
    ]);
@endphp

<div>
    @if ($label)
        <label for="{{ $id }}" class="block text-sm font-medium text-wr-navy">
            {{ $label }}
            @if ($required)
                <span class="text-red-600" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $id }}"
        value="{{ old($name, $value) }}"
        @if ($required) required @endif
        @if ($describedBy) aria-describedby="{{ implode(' ', $describedBy) }}" @endif
        @if ($hasError) aria-invalid="true" @endif
        {{ $attributes->except('id')->class([
            'mt-1 block w-full rounded-lg border-0 px-3 py-2 text-wr-body shadow-sm ring-1 ring-inset placeholder:text-wr-body/40 focus:ring-2 focus:ring-inset focus:ring-wr-teal',
            'ring-wr-navy/20' => ! $hasError,
            'ring-red-500' => $hasError,
        ]) }}
    >

    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1 text-sm text-wr-body/60">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
