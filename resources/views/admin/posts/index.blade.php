@extends('layouts.admin')

@section('title', 'Blog')

@section('content')
    <x-admin.page title="Blog" subtitle="Insights and articles.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.posts.create')" size="sm">New post</x-ui.button>
        </x-slot:actions>

        <x-admin.table>
            <x-slot:head>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Published</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </x-slot:head>

            @forelse ($posts as $post)
                @php $isLive = $post->is_active && $post->published_at && $post->published_at->isPast(); @endphp
                <tr>
                    <td class="px-4 py-3 font-medium text-wr-navy">{{ $post->title }}</td>
                    <td class="px-4 py-3 text-wr-body/70">{{ $post->published_at?->format('M j, Y') ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <x-admin.status-badge :active="$isLive" activeLabel="Live" inactiveLabel="Draft" />
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="font-medium text-wr-teal-dark hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}">
                                @csrf @method('DELETE')
                                <button type="submit" data-confirm="Delete “{{ $post->title }}”?" class="font-medium text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <x-admin.table-empty :colspan="4">No posts yet.</x-admin.table-empty>
            @endforelse

            <x-slot:pagination>{{ $posts->links() }}</x-slot:pagination>
        </x-admin.table>
    </x-admin.page>
@endsection
