@extends('layouts.app')

@section('title', 'Reset password')

@section('content')
    <x-auth.card
        title="Reset password"
        description="Enter your email address and we'll send you a reset link."
    >
        <x-ui.flash />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <x-ui.input name="email" type="email" label="Email address" required autocomplete="email" autofocus />

            <x-ui.button type="submit" class="w-full">Send reset link</x-ui.button>
        </form>

        <x-slot:footer>
            <a href="{{ route('login') }}" class="font-medium text-wr-teal hover:underline">Back to log in</a>
        </x-slot:footer>
    </x-auth.card>
@endsection
