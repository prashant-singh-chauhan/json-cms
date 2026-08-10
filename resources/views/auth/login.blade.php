@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <x-auth.card title="Log in" description="Welcome back. Sign in to continue.">
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <x-ui.input
                name="email"
                type="email"
                label="Email address"
                required
                autocomplete="email"
                autofocus
            />

            <x-ui.input
                name="password"
                type="password"
                label="Password"
                required
                autocomplete="current-password"
            />

            <div class="flex items-center justify-between gap-4">
                <x-ui.checkbox name="remember" label="Remember me" :checked="old('remember')" />

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-wr-teal hover:underline">
                        Forgot password?
                    </a>
                @endif
            </div>

            <x-ui.button type="submit" class="w-full">Log in</x-ui.button>
        </form>

        <x-slot:footer>
            @if (Route::has('register'))
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-wr-teal hover:underline">Register</a>
            @endif
        </x-slot:footer>
    </x-auth.card>
@endsection
