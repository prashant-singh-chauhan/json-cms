@extends('layouts.admin')

@section('title', 'Edit block')

@section('content')
    <x-admin.page title="Edit block">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.pages.index') }}" class="hover:underline">Pages</a> /
            <a href="{{ route('admin.pages.edit', $page) }}" class="hover:underline">{{ $page->title }}</a> / Edit block
        </x-slot:breadcrumb>

        <x-ui.card class="max-w-2xl">
            <form method="POST" action="{{ route('admin.blocks.update', $block) }}">
                @csrf
                @method('PUT')
                @include('admin.blocks._form')

                <div class="mt-6 flex items-center gap-3">
                    <x-ui.button type="submit">Save block</x-ui.button>
                    <x-ui.button :href="route('admin.pages.edit', $page)" variant="ghost">Cancel</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
