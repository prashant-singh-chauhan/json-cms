{{--
    block_type: tech_stack_marquee
    Meta: heading, background, tag_group (default 'technology')
    Queries tags in the group and scrolls them in a CSS marquee (app.css).
--}}
@php
    $tags = \App\Models\Tag::group($meta['tag_group'] ?? 'technology')->orderBy('name')->get();
@endphp

<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'default'" :heading="$meta['heading'] ?? null">
    @if ($tags->isNotEmpty())
        <div class="relative overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_10%,black_90%,transparent)]">
            {{-- The list is duplicated so the loop is seamless; motion is paused on hover and for reduced-motion users. --}}
            <div class="flex w-max gap-4 animate-marquee hover:[animation-play-state:paused] motion-reduce:animate-none">
                @foreach ($tags->concat($tags) as $tag)
                    <span class="inline-flex items-center gap-2 whitespace-nowrap rounded-full bg-wr-bg px-5 py-2 text-sm font-medium text-wr-navy ring-1 ring-inset ring-wr-navy/10">
                        @if ($tag->image_url)
                            <img src="{{ $tag->image_url }}" alt="{{ $tag->name }}" loading="lazy" class="size-5 object-contain">
                        @endif
                        {{ $tag->name }}
                    </span>
                @endforeach
            </div>
        </div>
    @endif
</x-ui.section>
