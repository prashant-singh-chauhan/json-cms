@extends('layouts.admin')

@section('title', 'New case study')

@section('content')
    <x-admin.page title="New case study">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.case-studies.index') }}" class="hover:underline">Portfolio</a> / New
        </x-slot:breadcrumb>

        <x-ui.card class="max-w-2xl">
            <form method="POST" action="{{ route('admin.case-studies.store') }}">
                @csrf
                @include('admin.case-studies._form')
                <div class="mt-6 flex gap-3">
                    <x-ui.button type="submit">Create case study</x-ui.button>
                    <x-ui.button :href="route('admin.case-studies.index')" variant="ghost">Cancel</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
