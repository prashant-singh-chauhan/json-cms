@extends('layouts.admin')

@section('title', 'Edit menu item')

@section('content')
    <x-admin.page title="Edit menu item">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.navigation.index') }}" class="hover:underline">Navigation</a> / {{ $item->title }}
        </x-slot:breadcrumb>

        <x-ui.card class="max-w-lg">
            <form method="POST" action="{{ route('admin.navigation.items.update', $item) }}">
                @csrf @method('PUT')

                <div class="grid gap-6">
                    <x-ui.input name="title" label="Title" :value="$item->title" required />
                    <x-ui.input name="routing_slug" label="Slug / URL" :value="$item->routing_slug" hint="Site-relative (about, services/…) or a full URL." />
                    <x-ui.select name="parent_id" label="Parent" :options="$parentOptions" :value="$item->parent_id" placeholder="— Top level —" />
                    <x-ui.input name="priority_weight" type="number" label="Weight" :value="$item->priority_weight" required />
                </div>

                <div class="mt-6 flex gap-3">
                    <x-ui.button type="submit">Save item</x-ui.button>
                    <x-ui.button :href="route('admin.navigation.index')" variant="ghost">Cancel</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
