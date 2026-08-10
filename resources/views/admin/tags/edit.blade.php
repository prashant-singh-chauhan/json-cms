@extends('layouts.admin')

@section('title', 'Edit tag')

@section('content')
    <x-admin.page title="Edit tag">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.tags.index') }}" class="hover:underline">Tags</a> / {{ $tag->name }}
        </x-slot:breadcrumb>

        <x-ui.card class="max-w-lg">
            <form method="POST" action="{{ route('admin.tags.update', $tag) }}">
                @csrf @method('PUT')
                @include('admin.tags._form')
                <div class="mt-6 flex gap-3">
                    <x-ui.button type="submit">Save tag</x-ui.button>
                    <x-ui.button :href="route('admin.tags.index')" variant="ghost">Cancel</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
