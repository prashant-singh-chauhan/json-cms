{{--
    block_type: service_grid
    Meta: heading, subheading, featured_only (bool), limit (int), columns (2|3|4), background
--}}
@php
    $services = \App\Models\Service::query()
        ->active()
        ->parents()
        ->when(! empty($meta['featured_only']), fn ($q) => $q->featured())
        ->orderBy('priority_weight')
        ->limit((int) ($meta['limit'] ?? 6))
        ->get();

    $columns = match ((int) ($meta['columns'] ?? 3)) {
        2 => 'sm:grid-cols-2',
        4 => 'sm:grid-cols-2 lg:grid-cols-4',
        default => 'sm:grid-cols-2 lg:grid-cols-3',
    };
@endphp

<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'default'" :heading="$meta['heading'] ?? null" :subheading="$meta['subheading'] ?? null">
    @if ($services->isNotEmpty())
        <div class="grid gap-6 {{ $columns }}">
            @foreach ($services as $service)
                <x-ui.card :href="route('services.show', $service)">
                    <h3 class="text-lg font-semibold text-wr-navy">{{ $service->title }}</h3>
                    @if ($service->short_pitch)
                        <p class="mt-2 text-sm text-wr-body/70">{{ $service->short_pitch }}</p>
                    @endif
                    <span class="mt-4 inline-block text-sm font-medium text-wr-teal-dark">Learn more &rarr;</span>
                </x-ui.card>
            @endforeach
        </div>
    @else
        <p class="text-center text-sm text-wr-body/50">Services will appear here once added.</p>
    @endif
</x-ui.section>
