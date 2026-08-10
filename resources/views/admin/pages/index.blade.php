@extends('layouts.admin')

@section('title', 'Pages')

@section('content')
    <x-admin.page title="Pages" subtitle="Every page on the site is assembled from content blocks.">
        <x-slot:actions>
            <form method="GET" class="flex items-center gap-2">
                <x-ui.input
                    name="search"
                    type="search"
                    :value="request('search')"
                    placeholder="Search pages…"
                    aria-label="Search pages"
                />
                <x-ui.button type="submit" variant="ghost" size="sm">Search</x-ui.button>
            </form>

            <x-ui.button :href="route('admin.pages.create')" size="sm">New page</x-ui.button>
        </x-slot:actions>

        <x-admin.table>
            <x-slot:head>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Identifier</th>
                <th class="px-4 py-3">Blocks</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </x-slot:head>

            @forelse ($pages as $page)
                <tr>
                    <td class="px-4 py-3 font-medium text-wr-navy">{{ $page->title }}</td>
                    <td class="px-4 py-3"><code class="text-xs">{{ $page->page_identifier }}</code></td>
                    <td class="px-4 py-3">{{ $page->layout_blocks_count }}</td>
                    <td class="px-4 py-3">
                        <x-admin.status-badge :active="$page->is_active" />
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="font-medium text-wr-teal-dark hover:underline">Edit</a>

                            <form method="POST" action="{{ route('admin.pages.destroy', $page) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" data-confirm="Delete “{{ $page->title }}” and all its blocks?" class="font-medium text-red-600 hover:underline">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <x-admin.table-empty :colspan="5">
                    No pages yet. <a href="{{ route('admin.pages.create') }}" class="text-wr-teal-dark hover:underline">Create the first one.</a>
                </x-admin.table-empty>
            @endforelse

            <x-slot:pagination>{{ $pages->links() }}</x-slot:pagination>
        </x-admin.table>
    </x-admin.page>
@endsection
