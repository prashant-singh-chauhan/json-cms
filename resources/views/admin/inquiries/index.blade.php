@extends('layouts.admin')

@section('title', 'Inquiries')

@section('content')
    <x-admin.page title="Inquiries" subtitle="Quote-form submissions from the website.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.inquiries.export')" variant="ghost" size="sm">Export CSV</x-ui.button>
        </x-slot:actions>

        {{-- Status filter --}}
        <div class="mb-6 flex flex-wrap gap-2">
            @php $filters = array_merge(['' => 'All'], array_combine(\App\Models\Inquiry::STATUSES, array_map('ucfirst', \App\Models\Inquiry::STATUSES))); @endphp
            @foreach ($filters as $value => $label)
                <a href="{{ route('admin.inquiries.index', array_filter(['status' => $value])) }}"
                    @class([
                        'rounded-full px-4 py-1.5 text-sm font-medium ring-1 ring-inset',
                        'bg-wr-navy text-white ring-wr-navy' => $currentStatus === $value,
                        'text-wr-body/70 ring-wr-navy/15 hover:bg-wr-bg' => $currentStatus !== $value,
                    ])>
                    {{ $label }}
                    @if ($value && ($counts[$value] ?? 0)) <span class="ml-1 opacity-70">{{ $counts[$value] }}</span> @endif
                </a>
            @endforeach
        </div>

        <x-admin.table>
            <x-slot:head>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Budget</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Received</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </x-slot:head>

            @forelse ($inquiries as $inquiry)
                <tr>
                    <td class="px-4 py-3 font-medium text-wr-navy">{{ $inquiry->name }}</td>
                    <td class="px-4 py-3 text-wr-body/70">{{ $inquiry->email }}</td>
                    <td class="px-4 py-3 text-wr-body/70">{{ $inquiry->budget ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full bg-wr-navy/5 px-2.5 py-0.5 text-xs font-medium capitalize text-wr-navy">{{ $inquiry->status }}</span>
                    </td>
                    <td class="px-4 py-3 text-wr-body/60">{{ $inquiry->created_at->format('M j, Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="font-medium text-wr-teal-dark hover:underline">View</a>
                    </td>
                </tr>
            @empty
                <x-admin.table-empty :colspan="6">No inquiries yet.</x-admin.table-empty>
            @endforelse

            <x-slot:pagination>{{ $inquiries->links() }}</x-slot:pagination>
        </x-admin.table>
    </x-admin.page>
@endsection
