{{--
    block_type: post_list
    Blog index. Meta: heading, subheading, limit, background.
--}}
@php
    $posts = \App\Models\Post::query()
        ->published()->with('tags')
        ->latest('published_at')
        ->limit((int) ($meta['limit'] ?? 9))
        ->get();
@endphp

<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'default'" :heading="$meta['heading'] ?? null" :subheading="$meta['subheading'] ?? null">
    @if ($posts->isNotEmpty())
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <article class="flex h-full flex-col overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-wr-navy/10">
                    @if ($post->cover_image)
                        <a href="{{ route('blog.show', $post) }}" class="block aspect-video overflow-hidden bg-wr-bg">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($post->cover_image) }}" alt="{{ $post->title }}" loading="lazy" class="size-full object-cover">
                        </a>
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <p class="text-xs text-wr-body/50">{{ $post->published_at?->format('M j, Y') }}</p>
                        <h3 class="mt-1 font-semibold text-wr-navy">
                            <a href="{{ route('blog.show', $post) }}" class="hover:text-wr-teal-dark">{{ $post->title }}</a>
                        </h3>
                        @if ($post->excerpt)
                            <p class="mt-2 flex-1 text-sm text-wr-body/70">{{ \Illuminate\Support\Str::limit($post->excerpt, 120) }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <p class="text-center text-sm text-wr-body/50">Posts will appear here once published.</p>
    @endif
</x-ui.section>
