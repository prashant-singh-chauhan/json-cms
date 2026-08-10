@extends('layouts.admin')

@section('title', 'New page')

@section('content')
    <x-admin.page title="New page">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.pages.index') }}" class="hover:underline">Pages</a> / New
        </x-slot:breadcrumb>

        <x-ui.card class="max-w-2xl">
            <form method="POST" action="{{ route('admin.pages.store') }}">
                @csrf
                @include('admin.pages._form')

                <div class="mt-6 flex items-center gap-3">
                    <x-ui.button type="submit">Create page</x-ui.button>
                    <x-ui.button :href="route('admin.pages.index')" variant="ghost">Cancel</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
