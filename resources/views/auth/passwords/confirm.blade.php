@extends('layouts.app')

@section('title', 'Confirm password')

@section('content')
    <x-auth.card
        title="Confirm password"
        description="Please confirm your password before continuing."
    >
        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
            @csrf

            <x-ui.input
                name="password"
                type="password"
                label="Password"
                required
                autocomplete="current-password"
                autofocus
            />

            <x-ui.button type="submit" class="w-full">Confirm password</x-ui.button>
        </form>

        <x-slot:footer>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="font-medium text-wr-teal hover:underline">
                    Forgot your password?
                </a>
            @endif
        </x-slot:footer>
    </x-auth.card>
@endsection
