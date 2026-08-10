@extends('layouts.admin')

@section('title', 'Navigation')

@section('content')
    <x-admin.page title="Navigation" subtitle="Header and footer menus. Items with children become dropdowns in the header.">
        <div class="space-y-8">
            @forelse ($menus as $menu)
                <x-ui.card>
                    <div class="mb-4 flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold">{{ $menu->name }}</h2>
                            <code class="text-xs text-wr-body/50">{{ $menu->menu_location }}</code>
                        </div>
                        <form method="POST" action="{{ route('admin.navigation.menus.destroy', $menu) }}">
                            @csrf @method('DELETE')
                            <button type="submit" data-confirm="Delete the “{{ $menu->name }}” menu and all its items?" class="text-sm font-medium text-red-600 hover:underline">Delete menu</button>
                        </form>
                    </div>

                    {{-- Items --}}
                    <ul class="divide-y divide-wr-navy/10 rounded-lg ring-1 ring-wr-navy/10">
                        @forelse ($menu->rootItems as $item)
                            @include('admin.navigation._item', ['item' => $item, 'depth' => 0])
                            @foreach ($item->children as $child)
                                @include('admin.navigation._item', ['item' => $child, 'depth' => 1])
                            @endforeach
                        @empty
                            <li class="px-4 py-6 text-center text-sm text-wr-body/60">No items yet.</li>
                        @endforelse
                    </ul>

                    {{-- Add item --}}
                    <form method="POST" action="{{ route('admin.navigation.items.store', $menu) }}" class="mt-4 grid items-end gap-3 sm:grid-cols-12">
                        @csrf
                        <div class="sm:col-span-3"><x-ui.input name="title" label="Title" required /></div>
                        <div class="sm:col-span-3"><x-ui.input name="routing_slug" label="Slug/URL" hint="e.g. about" /></div>
                        <div class="sm:col-span-3">
                            <x-ui.select name="parent_id" label="Parent" :options="$menu->rootItems->pluck('title', 'id')->all()" placeholder="— Top level —" />
                        </div>
                        <div class="sm:col-span-2"><x-ui.input name="priority_weight" type="number" label="Weight" value="0" required /></div>
                        <div class="sm:col-span-1"><x-ui.button type="submit" size="sm">Add</x-ui.button></div>
                    </form>
                </x-ui.card>
            @empty
                <x-ui.card padding="p-8" class="text-center text-sm text-wr-body/60">No menus yet. Create one below.</x-ui.card>
            @endforelse
        </div>

        {{-- Create menu --}}
        <x-ui.card class="mt-8 max-w-xl">
            <h2 class="mb-4 text-lg font-semibold">Add a menu</h2>
            <form method="POST" action="{{ route('admin.navigation.menus.store') }}" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <x-ui.input name="menu_location" label="Location key" required hint="e.g. header_primary, footer_services" />
                <x-ui.input name="name" label="Name" required />
                <div class="sm:col-span-2"><x-ui.button type="submit" variant="secondary">Add menu</x-ui.button></div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
