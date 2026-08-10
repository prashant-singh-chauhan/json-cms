{{--
    block_type: service_tabs
    The services-index catalogue: each parent service is a tab, its children the
    panel. Tab switching is handled by app.js. Meta: heading, subheading, background.
--}}
@php
    $parents = \App\Models\Service::query()
        ->active()->parents()
        ->with(['children' => fn ($q) => $q->active()])
        ->orderBy('priority_weight')
        ->get();
@endphp

<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'default'" :heading="$meta['heading'] ?? null" :subheading="$meta['subheading'] ?? null">
    @if ($parents->isNotEmpty())
        <div data-tabs>
            <div role="tablist" class="flex flex-wrap gap-2 border-b border-wr-navy/10 pb-px">
                @foreach ($parents as $i => $parent)
                    <button type="button" role="tab" data-tab-target="tab-{{ $parent->id }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                        class="-mb-px rounded-t-lg border-b-2 px-4 py-2 text-sm font-medium transition aria-selected:border-wr-teal aria-selected:text-wr-navy [&:not([aria-selected=true])]:border-transparent [&:not([aria-selected=true])]:text-wr-body/60 hover:text-wr-navy">
                        {{ $parent->title }}
                    </button>
                @endforeach
            </div>

            <div class="mt-8">
                @foreach ($parents as $i => $parent)
                    <div id="tab-{{ $parent->id }}" role="tabpanel" data-tab-panel @class(['hidden' => $i !== 0])>
                        <div class="mb-6">
                            <h3 class="text-xl font-semibold text-wr-navy">
                                <a href="{{ route('services.show', $parent) }}" class="hover:text-wr-teal-dark">{{ $parent->title }}</a>
                            </h3>
                            @if ($parent->short_pitch)
                                <p class="mt-1 text-wr-body/70">{{ $parent->short_pitch }}</p>
                            @endif
                        </div>

                        @if ($parent->children->isNotEmpty())
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($parent->children as $child)
                                    <x-ui.card :href="route('services.show', $child)" padding="p-4">
                                        <h4 class="font-semibold text-wr-navy">{{ $child->title }}</h4>
                                        @if ($child->short_pitch)
                                            <p class="mt-1 text-sm text-wr-body/70">{{ $child->short_pitch }}</p>
                                        @endif
                                    </x-ui.card>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</x-ui.section>
