@extends('layouts.admin')

@section('title', 'Services')

@section('content')
    <x-admin.page title="Services" subtitle="Your service catalogue and its sub-services.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.services.create')" size="sm">New service</x-ui.button>
        </x-slot:actions>

        <x-admin.table>
            <x-slot:head>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Parent</th>
                <th class="px-4 py-3">Weight</th>
                <th class="px-4 py-3">Flags</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </x-slot:head>

            @forelse ($services as $service)
                <tr>
                    <td class="px-4 py-3">
                        <span @class(['font-medium text-wr-navy', 'pl-5 text-wr-body/80' => $service->parent])>
                            {{ $service->parent ? '↳ ' : '' }}{{ $service->title }}
                        </span>
                        <div class="text-xs text-wr-body/50"><code>{{ $service->slug }}</code></div>
                    </td>
                    <td class="px-4 py-3 text-wr-body/70">{{ $service->parent?->title ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $service->priority_weight }}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1.5">
                            <x-admin.status-badge :active="$service->is_active" />
                            @if ($service->is_featured)
                                <span class="rounded-full bg-wr-amber/15 px-2.5 py-0.5 text-xs font-medium text-wr-amber">Featured</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.services.edit', $service) }}" class="font-medium text-wr-teal-dark hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}">
                                @csrf @method('DELETE')
                                <button type="submit" data-confirm="Delete “{{ $service->title }}”?" class="font-medium text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <x-admin.table-empty :colspan="5">No services yet.</x-admin.table-empty>
            @endforelse

            <x-slot:pagination>{{ $services->links() }}</x-slot:pagination>
        </x-admin.table>
    </x-admin.page>
@endsection
