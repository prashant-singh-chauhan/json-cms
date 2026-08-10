@extends('layouts.admin')

@section('title', 'Edit case study')

@section('content')
    <x-admin.page :title="$caseStudy->title">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.case-studies.index') }}" class="hover:underline">Portfolio</a> / {{ $caseStudy->title }}
        </x-slot:breadcrumb>

        <x-slot:actions>
            <x-ui.button :href="route('portfolio.show', $caseStudy)" target="_blank" rel="noopener" variant="ghost" size="sm">Preview</x-ui.button>
        </x-slot:actions>

        <x-ui.card class="max-w-2xl">
            <form method="POST" action="{{ route('admin.case-studies.update', $caseStudy) }}">
                @csrf @method('PUT')
                @include('admin.case-studies._form')
                <div class="mt-6 flex gap-3">
                    <x-ui.button type="submit">Save case study</x-ui.button>
                    <x-ui.button :href="route('admin.case-studies.index')" variant="ghost">Cancel</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </x-admin.page>
@endsection
