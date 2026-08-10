@extends('layouts.frontend')

@section('content')
    <x-ui.section background="alt">
        <div class="mx-auto max-w-3xl">
            <a href="{{ route('blog.index') }}" class="text-sm font-medium text-wr-teal-dark hover:underline">&larr; All posts</a>

            <h1 class="mt-2 text-4xl font-bold sm:text-5xl">{{ $post->title }}</h1>

            <p class="mt-3 text-sm text-wr-body/60">
                <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('F j, Y') }}</time>
            </p>

            @if ($post->tags->isNotEmpty())
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($post->tags as $tag)
                        <span class="rounded-full bg-wr-navy/5 px-3 py-1 text-xs font-medium text-wr-navy">{{ $tag->name }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </x-ui.section>

    @if ($post->cover_image)
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <img src="{{ \Illuminate\Support\Facades\Storage::url($post->cover_image) }}" alt="{{ $post->title }}" class="-mt-8 w-full rounded-xl shadow-lg">
        </div>
    @endif

    <x-ui.section>
        <div class="wr-prose mx-auto max-w-3xl text-wr-body">
            {!! $post->body !!}
        </div>
    </x-ui.section>
@endsection
