@extends('layouts.admin')

@section('title', 'New service')

@section('content')
    <x-admin.page title="New service">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.services.index') }}" class="hover:underline">Services</a> / New
        </x-slot:breadcrumb>

        <x-ui.card class="max-w-2xl">
            <form method="POST" action="{{ route('admin.services.store') }}">
                @csrf
                @include('admin.services._form')
                <div class="mt-6 flex gap-3">
                    <x-ui.button type="submit">Create service</x-ui.button>
                    <x-ui.button :href="route('admin.services.index')" variant="ghost">Cancel</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
