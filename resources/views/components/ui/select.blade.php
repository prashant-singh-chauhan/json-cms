@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => null,
    'hint' => null,
    'placeholder' => null,
    'required' => false,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $selected = old($name, $value);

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

    <select
        name="{{ $name }}"
        id="{{ $id }}"
        @if ($required) required @endif
        @if ($describedBy) aria-describedby="{{ implode(' ', $describedBy) }}" @endif
        @if ($hasError) aria-invalid="true" @endif
        {{ $attributes->except('id')->class([
            'mt-1 block w-full rounded-lg border-0 px-3 py-2 text-wr-body shadow-sm ring-1 ring-inset focus:ring-2 focus:ring-inset focus:ring-wr-teal',
            'ring-wr-navy/20' => ! $hasError,
            'ring-red-500' => $hasError,
        ]) }}
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        {{-- $options is an array of value => label. A plain list works too. --}}
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $selected === (string) $optionValue)>
                {{ $optionLabel }}
            </option>
        @endforeach

        {{ $slot }}
    </select>

    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1 text-sm text-wr-body/60">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
