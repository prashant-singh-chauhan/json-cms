@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <x-admin.page title="Dashboard" subtitle="Overview of your website content and enquiries.">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <x-admin.stat label="Pages" :value="$pageCount" :href="route('admin.pages.index')" />
            <x-admin.stat label="Services" :value="$serviceCount" :href="route('admin.services.index')" />
            <x-admin.stat label="Blog posts" :value="$postCount" :href="route('admin.posts.index')" />
            <x-admin.stat label="New enquiries" :value="$newInquiryCount" :href="route('admin.inquiries.index')" />
        </div>

        <x-ui.card class="mt-8">
            <h2 class="text-lg font-semibold">Getting started</h2>
            <p class="mt-2 text-sm text-wr-body/70">
                The admin shell is ready. Content modules — pages, layout blocks, services,
                portfolio, blog, and enquiries — are added in the phases that follow.
            </p>
        </x-ui.card>
    </x-admin.page>
@endsection
