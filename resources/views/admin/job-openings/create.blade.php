@extends('layouts.admin')

@section('title', 'New opening')

@section('content')
    <x-admin.page title="New opening">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.job-openings.index') }}" class="hover:underline">Careers</a> / New
        </x-slot:breadcrumb>

        <x-ui.card class="max-w-2xl">
            <form method="POST" action="{{ route('admin.job-openings.store') }}">
                @csrf
                @include('admin.job-openings._form')
                <div class="mt-6 flex gap-3">
                    <x-ui.button type="submit">Create opening</x-ui.button>
                    <x-ui.button :href="route('admin.job-openings.index')" variant="ghost">Cancel</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
