@extends('layouts.admin')

@section('title', 'Inquiry')

@section('content')
    <x-admin.page :title="$inquiry->name">
        <x-slot:breadcrumb>
            <a href="{{ route('admin.inquiries.index') }}" class="hover:underline">Inquiries</a> / {{ $inquiry->name }}
        </x-slot:breadcrumb>

        <div class="grid gap-8 lg:grid-cols-3">
            <x-ui.card class="lg:col-span-2">
                <dl class="grid gap-4 sm:grid-cols-2">
                    @foreach ([
                        'Email' => $inquiry->email,
                        'Phone' => $inquiry->phone,
                        'Company' => $inquiry->company,
                        'Budget' => $inquiry->budget,
                        'Timeline' => $inquiry->timeline,
                        'Source page' => $inquiry->source_page,
                    ] as $label => $value)
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-wr-body/50">{{ $label }}</dt>
                            <dd class="mt-1 break-words text-wr-body">{{ $value ?: '—' }}</dd>
                        </div>
                    @endforeach

                    @if (! empty($inquiry->services))
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-wr-body/50">Services</dt>
                            <dd class="mt-1 text-wr-body">{{ implode(', ', $inquiry->services) }}</dd>
                        </div>
                    @endif

                    @if ($inquiry->message)
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-wr-body/50">Message</dt>
                            <dd class="mt-1 whitespace-pre-line text-wr-body">{{ $inquiry->message }}</dd>
                        </div>
                    @endif
                </dl>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-sm font-semibold text-wr-navy">Status</h2>
                <p class="mt-1 text-xs text-wr-body/60">Received {{ $inquiry->created_at->format('M j, Y g:i A') }}</p>

                <form method="POST" action="{{ route('admin.inquiries.status', $inquiry) }}" class="mt-4 grid gap-3">
                    @csrf @method('PATCH')
                    <x-ui.select name="status" :options="array_combine(\App\Models\Inquiry::STATUSES, array_map('ucfirst', \App\Models\Inquiry::STATUSES))" :value="$inquiry->status" />
                    <x-ui.button type="submit" size="sm">Update status</x-ui.button>
                </form>

                <a href="mailto:{{ $inquiry->email }}" class="mt-4 block text-sm font-medium text-wr-teal-dark hover:underline">Reply by email &rarr;</a>
            </x-ui.card>
        </div>
    </x-admin.page>
@endsection
