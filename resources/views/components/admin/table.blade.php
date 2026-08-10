{{--
    Usage:
    <x-admin.table>
        <x-slot:head>
            <th class="px-4 py-3">Title</th>
        </x-slot:head>

        @forelse ($pages as $page)
            <tr>...</tr>
        @empty
            <x-admin.table-empty :colspan="2">No pages yet.</x-admin.table-empty>
        @endforelse

        <x-slot:pagination>{{ $pages->links() }}</x-slot:pagination>
    </x-admin.table>
--}}

<div {{ $attributes->class('overflow-hidden rounded-xl bg-white ring-1 ring-wr-navy/10') }}>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-wr-navy/10 text-left text-sm">
            <thead class="bg-wr-bg text-xs font-semibold uppercase tracking-wide text-wr-navy">
                <tr>{{ $head }}</tr>
            </thead>

            <tbody class="divide-y divide-wr-navy/10">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @isset($pagination)
        <div class="border-t border-wr-navy/10 px-4 py-3">
            {{ $pagination }}
        </div>
    @endisset
</div>
