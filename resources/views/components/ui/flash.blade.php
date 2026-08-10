@php
    // Session keys this component renders, with their colour scheme and screen-reader label.
    $flashTypes = [
        'success' => ['bg-emerald-50 text-emerald-900 ring-emerald-600/20', 'Success'],
        'error' => ['bg-red-50 text-red-900 ring-red-600/20', 'Error'],
        'status' => ['bg-sky-50 text-sky-900 ring-sky-600/20', 'Notice'],
    ];
@endphp

@foreach ($flashTypes as $key => [$colours, $label])
    @if (session($key))
        <div data-flash role="status" class="mb-6 flex items-start gap-3 rounded-lg px-4 py-3 ring-1 ring-inset {{ $colours }}">
            <p class="flex-1 text-sm">
                <span class="sr-only">{{ $label }}:</span>{{ session($key) }}
            </p>

            <button type="button" data-flash-dismiss aria-label="Dismiss message" class="shrink-0 text-lg leading-none opacity-60 transition hover:opacity-100">
                &times;
            </button>
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div data-flash role="alert" class="mb-6 rounded-lg bg-red-50 px-4 py-3 text-red-900 ring-1 ring-inset ring-red-600/20">
        <p class="text-sm font-semibold">Please fix the following:</p>
        <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
