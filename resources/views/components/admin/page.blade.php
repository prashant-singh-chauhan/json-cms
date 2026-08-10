@props([
    'title',
    'subtitle' => null,
])

<div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        @isset($breadcrumb)
            <nav aria-label="Breadcrumb" class="mb-1 text-sm text-wr-body/60">
                {{ $breadcrumb }}
            </nav>
        @endisset

        <h1 class="text-2xl font-bold">{{ $title }}</h1>

        @if ($subtitle)
            <p class="mt-1 text-sm text-wr-body/70">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex shrink-0 flex-wrap items-center gap-3">
            {{ $actions }}
        </div>
    @endisset
</div>

<x-ui.flash />

{{ $slot }}
