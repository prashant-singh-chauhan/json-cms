@extends('layouts.admin')

@section('title', 'New post')

@section('content')
    <x-admin.page title="New post">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.posts.index') }}" class="hover:underline">Blog</a> / New
        </x-slot:breadcrumb>

        <x-ui.card class="max-w-2xl">
            <form method="POST" action="{{ route('admin.posts.store') }}">
                @csrf
                @include('admin.posts._form')
                <div class="mt-6 flex gap-3">
                    <x-ui.button type="submit">Create post</x-ui.button>
                    <x-ui.button :href="route('admin.posts.index')" variant="ghost">Cancel</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
