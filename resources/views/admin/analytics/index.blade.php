@extends('layouts.admin')

@section('title', 'Analytics')

@section('content')
    <x-admin.page title="Analytics" subtitle="First-party conversion tracking.">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            @foreach ($labels as $type => $label)
                <x-admin.stat :label="$label" :value="$totals[$type] ?? 0">
                    <x-slot:footer>{{ $last30[$type] ?? 0 }} in the last 30 days</x-slot:footer>
                </x-admin.stat>
            @endforeach
        </div>

        <x-ui.card class="mt-8">
            <p class="text-sm text-wr-body/70">
                These counts are recorded server-side whenever a visitor submits the quote form or clicks a
                WhatsApp / phone link. If a Google Analytics ID is set under Settings, GA is also loaded on the
                public site.
            </p>
        </x-ui.card>
    </x-admin.page>
@endsection
