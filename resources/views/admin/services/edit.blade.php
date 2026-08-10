@extends('layouts.admin')

@section('title', 'Edit service')

@section('content')
    <x-admin.page :title="$service->title">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.services.index') }}" class="hover:underline">Services</a> / {{ $service->title }}
        </x-slot:breadcrumb>

        <x-slot:actions>
            <x-ui.button :href="route('services.show', $service)" target="_blank" rel="noopener" variant="ghost" size="sm">Preview</x-ui.button>
        </x-slot:actions>

        <x-ui.card class="max-w-2xl">
            <form method="POST" action="{{ route('admin.services.update', $service) }}">
                @csrf @method('PUT')
                @include('admin.services._form')
                <div class="mt-6 flex gap-3">
                    <x-ui.button type="submit">Save service</x-ui.button>
                    <x-ui.button :href="route('admin.services.index')" variant="ghost">Cancel</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
