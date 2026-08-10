@extends('layouts.app')

@section('title', 'Your account')

@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <x-ui.flash />

        <x-ui.card padding="p-6 sm:p-8">
            <h1 class="text-xl font-bold">You are logged in</h1>

            <p class="mt-2 text-sm text-wr-body/70">
                Signed in as {{ auth()->user()->email }}.
            </p>

            @if (auth()->user()->is_admin)
                <div class="mt-6">
                    <x-ui.button :href="route('admin.dashboard')">Go to dashboard</x-ui.button>
                </div>
            @endif
        </x-ui.card>
    </div>
@endsection
