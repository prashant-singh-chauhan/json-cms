@extends('layouts.frontend')

@section('content')
    <x-ui.section background="alt">
        <div class="mx-auto max-w-3xl">
            @if ($service->parent)
                <a href="{{ route('services.show', $service->parent) }}" class="text-sm font-medium text-wr-teal-dark hover:underline">
                    &larr; {{ $service->parent->title }}
                </a>
            @endif

            <h1 class="mt-2 text-4xl font-bold sm:text-5xl">{{ $service->title }}</h1>

            @if ($service->short_pitch)
                <p class="mt-4 text-lg text-wr-body/70">{{ $service->short_pitch }}</p>
            @endif

            <div class="mt-8">
                <x-ui.button :href="route('contact')">Get a free quote</x-ui.button>
            </div>
        </div>
    </x-ui.section>

    @if ($service->body)
        <x-ui.section>
            <div class="prose mx-auto max-w-3xl text-wr-body">{!! $service->body !!}</div>
        </x-ui.section>
    @endif

    @if ($service->children->isNotEmpty())
        <x-ui.section background="alt" heading="Related services">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($service->children as $child)
                    <x-ui.card :href="route('services.show', $child)">
                        <h3 class="text-lg font-semibold text-wr-navy">{{ $child->title }}</h3>
                        @if ($child->short_pitch)
                            <p class="mt-2 text-sm text-wr-body/70">{{ $child->short_pitch }}</p>
                        @endif
                    </x-ui.card>
                @endforeach
            </div>
        </x-ui.section>
    @endif
@endsection
