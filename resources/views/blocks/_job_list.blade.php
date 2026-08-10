{{--
    block_type: job_list
    Careers listing. Meta: heading, subheading, background, empty_message.
--}}
@php
    $jobs = \App\Models\JobOpening::query()->active()->latest()->get();
@endphp

<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'default'" :heading="$meta['heading'] ?? null" :subheading="$meta['subheading'] ?? null">
    @if ($jobs->isNotEmpty())
        <div class="mx-auto max-w-3xl divide-y divide-wr-navy/10 overflow-hidden rounded-xl bg-white ring-1 ring-wr-navy/10">
            @foreach ($jobs as $job)
                <div class="flex flex-col gap-3 p-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-semibold text-wr-navy">{{ $job->title }}</h3>
                        <p class="mt-1 text-sm text-wr-body/60">
                            {{ collect([$job->location, $job->employment_type])->filter()->join(' · ') }}
                        </p>
                    </div>
                    <x-ui.button :href="route('contact')" size="sm" variant="ghost">Apply</x-ui.button>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center text-sm text-wr-body/50">{{ $meta['empty_message'] ?? 'No open positions right now — check back soon.' }}</p>
    @endif
</x-ui.section>
