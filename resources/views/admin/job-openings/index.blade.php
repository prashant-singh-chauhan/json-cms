@extends('layouts.admin')

@section('title', 'Careers')

@section('content')
    <x-admin.page title="Careers" subtitle="Open positions listed on the careers page.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.job-openings.create')" size="sm">New opening</x-ui.button>
        </x-slot:actions>

        <x-admin.table>
            <x-slot:head>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Location</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </x-slot:head>

            @forelse ($jobOpenings as $job)
                <tr>
                    <td class="px-4 py-3 font-medium text-wr-navy">{{ $job->title }}</td>
                    <td class="px-4 py-3 text-wr-body/70">{{ $job->location ?? '—' }}</td>
                    <td class="px-4 py-3 text-wr-body/70">{{ $job->employment_type ?? '—' }}</td>
                    <td class="px-4 py-3"><x-admin.status-badge :active="$job->is_active" /></td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.job-openings.edit', $job) }}" class="font-medium text-wr-teal-dark hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.job-openings.destroy', $job) }}">
                                @csrf @method('DELETE')
                                <button type="submit" data-confirm="Delete “{{ $job->title }}”?" class="font-medium text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <x-admin.table-empty :colspan="5">No openings yet.</x-admin.table-empty>
            @endforelse

            <x-slot:pagination>{{ $jobOpenings->links() }}</x-slot:pagination>
        </x-admin.table>
    </x-admin.page>
@endsection
