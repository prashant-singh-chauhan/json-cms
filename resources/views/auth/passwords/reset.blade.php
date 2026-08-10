@extends('layouts.app')

@section('title', 'Choose a new password')

@section('content')
    <x-auth.card title="Choose a new password">
        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <x-ui.input
                name="email"
                type="email"
                label="Email address"
                :value="$email ?? null"
                required
                autocomplete="email"
                autofocus
            />

            <x-ui.input
                name="password"
                type="password"
                label="New password"
                required
                autocomplete="new-password"
            />

            <x-ui.input
                name="password_confirmation"
                type="password"
                label="Confirm new password"
                required
                autocomplete="new-password"
            />

            <x-ui.button type="submit" class="w-full">Reset password</x-ui.button>
        </form>
    </x-auth.card>
@endsection
