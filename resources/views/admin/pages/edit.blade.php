@extends('layouts.admin')

@section('title', 'Edit page')

@section('content')
    <x-admin.page :title="$page->title">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.pages.index') }}" class="hover:underline">Pages</a> / {{ $page->title }}
        </x-slot:breadcrumb>

        <x-slot:actions>
            <x-ui.button href="{{ url('/pages/'.$page->page_identifier) }}" target="_blank" rel="noopener" variant="ghost" size="sm">
                Preview
            </x-ui.button>
        </x-slot:actions>

        <div class="grid gap-8 lg:grid-cols-5">
            {{-- Page details --}}
            <x-ui.card class="lg:col-span-2">
                <h2 class="mb-4 text-lg font-semibold">Page details</h2>

                <form method="POST" action="{{ route('admin.pages.update', $page) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.pages._form')

                    <div class="mt-6">
                        <x-ui.button type="submit">Save details</x-ui.button>
                    </div>
                </form>
            </x-ui.card>

            {{-- Blocks --}}
            <div class="lg:col-span-3">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Content blocks</h2>
                    <x-ui.button :href="route('admin.blocks.create', $page)" size="sm">Add block</x-ui.button>
                </div>

                <div class="space-y-3">
                    @forelse ($page->layoutBlocks as $block)
                        <x-ui.card padding="p-4" class="flex items-center gap-4">
                            <div class="flex flex-col gap-1">
                                <form method="POST" action="{{ route('admin.blocks.move', [$block, 'up']) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" @disabled($loop->first) class="text-wr-body/50 hover:text-wr-navy disabled:opacity-30" aria-label="Move up">▲</button>
                                </form>
                                <form method="POST" action="{{ route('admin.blocks.move', [$block, 'down']) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" @disabled($loop->last) class="text-wr-body/50 hover:text-wr-navy disabled:opacity-30" aria-label="Move down">▼</button>
                                </form>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-wr-navy"><code class="text-sm">{{ $block->block_type }}</code></p>
                                <p class="text-xs text-wr-body/50">weight {{ $block->priority_weight }}</p>
                            </div>

                            <x-admin.status-badge :active="$block->is_active" />

                            <div class="flex items-center gap-3 text-sm">
                                <a href="{{ route('admin.blocks.edit', $block) }}" class="font-medium text-wr-teal-dark hover:underline">Edit</a>

                                <form method="POST" action="{{ route('admin.blocks.toggle', $block) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="font-medium text-wr-body/70 hover:text-wr-navy">
                                        {{ $block->is_active ? 'Disable' : 'Enable' }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.blocks.destroy', $block) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" data-confirm="Delete this block?" class="font-medium text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        </x-ui.card>
                    @empty
                        <x-ui.card padding="p-8" class="text-center text-sm text-wr-body/60">
                            No blocks yet. <a href="{{ route('admin.blocks.create', $page) }}" class="text-wr-teal-dark hover:underline">Add the first block.</a>
                        </x-ui.card>
                    @endforelse
                </div>
            </div>
        </div>
    </x-admin.page>
@endsection
