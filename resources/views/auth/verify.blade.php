@extends('layouts.app')

@section('title', 'Verify your email')

@section('content')
    <x-auth.card title="Verify your email address">
        @if (session('resent'))
            <div role="status" class="mb-6 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-900 ring-1 ring-inset ring-emerald-600/20">
                A fresh verification link has been sent to your email address.
            </div>
        @endif

        <p class="text-sm text-wr-body/70">
            Before proceeding, please check your email for a verification link.
        </p>

        <form method="POST" action="{{ route('verification.resend') }}" class="mt-6">
            @csrf
            <x-ui.button type="submit" variant="ghost">Resend verification email</x-ui.button>
        </form>
    </x-auth.card>
@endsection
