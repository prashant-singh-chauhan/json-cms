@extends('layouts.app')

@section('title', config('app.name'))

@section('content')
    {{--
        Temporary landing page. Phase 2 replaces this route with the CMS-driven
        home page, rendered from page_structures + layout_blocks.
    --}}
    <div class="mx-auto w-full max-w-2xl text-center">
        <h1 class="text-3xl font-bold sm:text-4xl">{{ config('app.name') }}</h1>

        <p class="mt-4 text-lg text-wr-body/70">
            The CMS foundation is in place. Public pages arrive in the next phase.
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            @auth
                <x-ui.button :href="url('/home')">Your account</x-ui.button>

                @if (auth()->user()->is_admin)
                    <x-ui.button :href="route('admin.dashboard')" variant="ghost">Dashboard</x-ui.button>
                @endif
            @else
                <x-ui.button :href="route('login')">Log in</x-ui.button>
            @endauth
        </div>
    </div>
@endsection
