@props([
    'title',
    'description' => null,
])

{{-- Shared wrapper for every auth screen: centred card, heading, then the form. --}}
<div class="mx-auto w-full max-w-md">
    <x-ui.card padding="p-6 sm:p-8">
        <h1 class="text-xl font-bold">{{ $title }}</h1>

        @if ($description)
            <p class="mt-1 text-sm text-wr-body/70">{{ $description }}</p>
        @endif

        <div class="mt-6">
            {{ $slot }}
        </div>
    </x-ui.card>

    @isset($footer)
        <p class="mt-6 text-center text-sm text-wr-body/70">{{ $footer }}</p>
    @endisset
</div>
