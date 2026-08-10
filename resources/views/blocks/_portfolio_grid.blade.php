{{--
    block_type: portfolio_grid
    Filterable work grid. Meta: heading, subheading, featured_only, background.
    Tag filtering handled by app.js.
--}}
@php
    $studies = \App\Models\CaseStudy::query()
        ->active()->with('tags')
        ->when(! empty($meta['featured_only']), fn ($q) => $q->featured())
        ->latest()
        ->get();

    $filterTags = $studies->pluck('tags')->flatten()->unique('id')->sortBy('name')->values();
@endphp

<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'default'" :heading="$meta['heading'] ?? null" :subheading="$meta['subheading'] ?? null">
    @if ($studies->isNotEmpty())
        @if ($filterTags->isNotEmpty())
            <div data-portfolio-filters class="mb-8 flex flex-wrap justify-center gap-2">
                <button type="button" data-filter="*" aria-pressed="true" class="rounded-full px-4 py-1.5 text-sm font-medium ring-1 ring-inset ring-wr-navy/15 aria-pressed:bg-wr-navy aria-pressed:text-white">All</button>
                @foreach ($filterTags as $tag)
                    <button type="button" data-filter="{{ $tag->slug }}" aria-pressed="false" class="rounded-full px-4 py-1.5 text-sm font-medium ring-1 ring-inset ring-wr-navy/15 aria-pressed:bg-wr-navy aria-pressed:text-white">{{ $tag->name }}</button>
                @endforeach
            </div>
        @endif

        <div data-portfolio-grid class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($studies as $study)
                <article data-tags="{{ $study->tags->pluck('slug')->join(' ') }}">
                    <a href="{{ route('portfolio.show', $study) }}" class="group block overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-wr-navy/10 transition hover:shadow-md">
                        <div class="aspect-video overflow-hidden bg-wr-bg">
                            @if ($study->cover_image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($study->cover_image) }}" alt="{{ $study->title }}" loading="lazy" class="size-full object-cover transition group-hover:scale-105">
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="font-semibold text-wr-navy">{{ $study->title }}</h3>
                            @if ($study->client_name)
                                <p class="mt-1 text-sm text-wr-body/60">{{ $study->client_name }}</p>
                            @endif
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    @else
        <p class="text-center text-sm text-wr-body/50">Case studies will appear here once added.</p>
    @endif
</x-ui.section>
