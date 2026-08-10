@props([
    'name',
    'label' => null,
    'value' => null,
    'hint' => 'Storage path of an uploaded image. Upload and copy paths from the Media library.',
    'id' => null,
])

@php
    // Bracketed names (appearance[background_image]) aren't valid ids, so derive a safe one.
    $fieldId = $id ?? \Illuminate\Support\Str::of($name)->replace(['[', ']'], ['_', ''])->trim('_')->value();
@endphp

<x-ui.input
    :name="$name"
    :id="$fieldId"
    :label="$label"
    :value="$value"
    :hint="$hint"
    list="media-paths"
/>

{{-- One shared datalist of media paths per page, no matter how many media fields render. --}}
@once
    @php $mediaPaths = \App\Models\Media::latest()->limit(100)->pluck('original_name', 'path'); @endphp
    <datalist id="media-paths">
        @foreach ($mediaPaths as $path => $originalName)
            <option value="{{ $path }}">{{ $originalName }}</option>
        @endforeach
    </datalist>
@endonce
