{{--
    block_type: value_grid
    Company values come from block meta.
    Meta: heading, subheading, background, values[]{title, text, image?}
    A value with an image shows it as an icon; without one, a small teal marker.
--}}
<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'default'" :heading="$meta['heading'] ?? null" :subheading="$meta['subheading'] ?? null">
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($meta['values'] ?? [] as $value)
            <div class="rounded-xl bg-white p-6 ring-1 ring-wr-navy/10">
                @if (! empty($value['image']))
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($value['image']) }}" alt="{{ $value['title'] ?? '' }}" loading="lazy" class="mb-3 size-12 rounded-lg object-cover">
                @else
                    <div class="mb-3 size-1.5 rounded-full bg-wr-teal"></div>
                @endif
                <h3 class="font-semibold text-wr-navy">{{ $value['title'] ?? '' }}</h3>
                @if (! empty($value['text']))
                    <p class="mt-2 text-sm text-wr-body/70">{{ $value['text'] }}</p>
                @endif
            </div>
        @endforeach
    </div>
</x-ui.section>
