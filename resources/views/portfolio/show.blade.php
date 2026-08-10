@extends('layouts.frontend')

@section('content')
    <x-ui.section background="alt">
        <div class="mx-auto max-w-3xl">
            <a href="{{ route('portfolio.index') }}" class="text-sm font-medium text-wr-teal-dark hover:underline">&larr; All work</a>

            <h1 class="mt-2 text-4xl font-bold sm:text-5xl">{{ $caseStudy->title }}</h1>

            @if ($caseStudy->client_name)
                <p class="mt-2 text-lg text-wr-body/70">{{ $caseStudy->client_name }}</p>
            @endif

            @if ($caseStudy->tags->isNotEmpty())
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($caseStudy->tags as $tag)
                        <span class="rounded-full bg-wr-navy/5 px-3 py-1 text-xs font-medium text-wr-navy">{{ $tag->name }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </x-ui.section>

    @if ($caseStudy->cover_image)
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <img src="{{ \Illuminate\Support\Facades\Storage::url($caseStudy->cover_image) }}" alt="{{ $caseStudy->title }}" class="-mt-8 w-full rounded-xl shadow-lg">
        </div>
    @endif

    <x-ui.section>
        <div class="mx-auto max-w-3xl">
            @if ($caseStudy->summary)
                <p class="text-lg text-wr-body/80">{{ $caseStudy->summary }}</p>
            @endif

            @if (! empty($caseStudy->metrics_json))
                <div class="my-10 grid grid-cols-2 gap-6 sm:grid-cols-3">
                    @foreach ($caseStudy->metrics_json as $metric)
                        <div class="rounded-xl bg-wr-bg p-5 text-center">
                            <p class="text-3xl font-bold text-wr-teal-dark">{{ $metric['value'] ?? '' }}</p>
                            <p class="mt-1 text-sm text-wr-body/70">{{ $metric['label'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($caseStudy->body)
                <div class="wr-prose mt-8 max-w-none text-wr-body">{!! $caseStudy->body !!}</div>
            @endif
        </div>
    </x-ui.section>
@endsection
