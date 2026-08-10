@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <x-auth.card title="Create an account">
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <x-ui.input name="name" label="Name" required autocomplete="name" autofocus />

            <x-ui.input name="email" type="email" label="Email address" required autocomplete="email" />

            <x-ui.input
                name="password"
                type="password"
                label="Password"
                required
                autocomplete="new-password"
            />

            <x-ui.input
                name="password_confirmation"
                type="password"
                label="Confirm password"
                required
                autocomplete="new-password"
            />

            <x-ui.button type="submit" class="w-full">Register</x-ui.button>
        </form>

        <x-slot:footer>
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-wr-teal hover:underline">Log in</a>
        </x-slot:footer>
    </x-auth.card>
@endsection
