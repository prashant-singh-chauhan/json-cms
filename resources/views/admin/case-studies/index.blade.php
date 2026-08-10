@extends('layouts.admin')

@section('title', 'Portfolio')

@section('content')
    <x-admin.page title="Portfolio" subtitle="Case studies shown on the work grid and detail pages.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.case-studies.create')" size="sm">New case study</x-ui.button>
        </x-slot:actions>

        <x-admin.table>
            <x-slot:head>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Client</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </x-slot:head>

            @forelse ($caseStudies as $caseStudy)
                <tr>
                    <td class="px-4 py-3 font-medium text-wr-navy">{{ $caseStudy->title }}</td>
                    <td class="px-4 py-3 text-wr-body/70">{{ $caseStudy->client_name ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1.5">
                            <x-admin.status-badge :active="$caseStudy->is_active" />
                            @if ($caseStudy->is_featured)
                                <span class="rounded-full bg-wr-amber/15 px-2.5 py-0.5 text-xs font-medium text-wr-amber">Featured</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.case-studies.edit', $caseStudy) }}" class="font-medium text-wr-teal-dark hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.case-studies.destroy', $caseStudy) }}">
                                @csrf @method('DELETE')
                                <button type="submit" data-confirm="Delete “{{ $caseStudy->title }}”?" class="font-medium text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <x-admin.table-empty :colspan="4">No case studies yet.</x-admin.table-empty>
            @endforelse

            <x-slot:pagination>{{ $caseStudies->links() }}</x-slot:pagination>
        </x-admin.table>
    </x-admin.page>
@endsection
