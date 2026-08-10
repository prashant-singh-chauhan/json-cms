{{--
    block_type: testimonial_grid
    Meta: heading, background, testimonials[]{quote, name, role, photo?}
    A testimonial without a photo shows the person's initials.
--}}
<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'alt'" :heading="$meta['heading'] ?? null">
    @php $testimonials = $meta['testimonials'] ?? []; @endphp

    @if (! empty($testimonials))
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($testimonials as $t)
                <figure class="flex h-full flex-col rounded-xl bg-white p-6 shadow-sm ring-1 ring-wr-navy/10">
                    <blockquote class="flex-1 text-wr-body/80">“{{ $t['quote'] ?? '' }}”</blockquote>
                    <figcaption class="mt-4 flex items-center gap-3">
                        <x-ui.avatar :src="$t['photo'] ?? null" :name="$t['name'] ?? ''" size="sm" />
                        <div>
                            <p class="font-semibold text-wr-navy">{{ $t['name'] ?? '' }}</p>
                            @if (! empty($t['role']))
                                <p class="text-sm text-wr-body/60">{{ $t['role'] }}</p>
                            @endif
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    @endif
</x-ui.section>
