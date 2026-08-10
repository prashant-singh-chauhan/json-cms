{{--
    block_type: process_steps
    Meta: heading, subheading, background, steps[]{title, text, image?}
    A step with an image shows it in place of the numbered badge.
--}}
<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'default'" :heading="$meta['heading'] ?? null" :subheading="$meta['subheading'] ?? null">
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($meta['steps'] ?? [] as $i => $step)
            <div class="rounded-xl bg-white p-6 ring-1 ring-wr-navy/10">
                @if (! empty($step['image']))
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($step['image']) }}" alt="{{ $step['title'] ?? '' }}" loading="lazy" class="size-10 rounded-lg object-cover">
                @else
                    <span class="flex size-10 items-center justify-center rounded-full bg-wr-teal text-base font-bold text-wr-navy">{{ $i + 1 }}</span>
                @endif
                <h3 class="mt-4 font-semibold text-wr-navy">{{ $step['title'] ?? '' }}</h3>
                @if (! empty($step['text']))
                    <p class="mt-2 text-sm text-wr-body/70">{{ $step['text'] }}</p>
                @endif
            </div>
        @endforeach
    </div>
</x-ui.section>
