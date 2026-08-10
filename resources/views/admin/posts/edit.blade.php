@extends('layouts.admin')

@section('title', 'Edit post')

@section('content')
    <x-admin.page :title="$post->title">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.posts.index') }}" class="hover:underline">Blog</a> / {{ $post->title }}
        </x-slot:breadcrumb>

        <x-slot:actions>
            <x-ui.button :href="route('blog.show', $post)" target="_blank" rel="noopener" variant="ghost" size="sm">Preview</x-ui.button>
        </x-slot:actions>

        <x-ui.card class="max-w-2xl">
            <form method="POST" action="{{ route('admin.posts.update', $post) }}">
                @csrf @method('PUT')
                @include('admin.posts._form')
                <div class="mt-6 flex gap-3">
                    <x-ui.button type="submit">Save post</x-ui.button>
                    <x-ui.button :href="route('admin.posts.index')" variant="ghost">Cancel</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
