@extends('layouts.admin')

@section('title', 'Tags')

@section('content')
    <x-admin.page title="Tags" subtitle="Technology and industry tags for case studies, posts, and the tech marquee.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.tags.create')" size="sm">New tag</x-ui.button>
        </x-slot:actions>

        @forelse ($groups as $group => $tags)
            <x-ui.card class="mb-6">
                <h2 class="mb-4 text-lg font-semibold capitalize">{{ $group }}</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach ($tags as $tag)
                        <span class="inline-flex items-center gap-2 rounded-full bg-wr-bg px-3 py-1 text-sm ring-1 ring-inset ring-wr-navy/10">
                            {{ $tag->name }}
                            <a href="{{ route('admin.tags.edit', $tag) }}" class="text-xs text-wr-teal-dark hover:underline">edit</a>
                            <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" data-confirm="Delete “{{ $tag->name }}”?" class="text-xs text-red-600 hover:underline">×</button>
                            </form>
                        </span>
                    @endforeach
                </div>
            </x-ui.card>
        @empty
            <x-ui.card padding="p-8" class="text-center text-sm text-wr-body/60">No tags yet.</x-ui.card>
        @endforelse
    </x-admin.page>
@endsection
