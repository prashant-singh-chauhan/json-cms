{{-- One navigation item row. Expects $item and $depth (0 = top level, 1 = child). --}}
<li class="flex items-center gap-3 px-4 py-3 {{ $depth ? 'pl-10' : '' }}">
    <div class="min-w-0 flex-1">
        <p class="truncate font-medium text-wr-navy">{{ $depth ? '↳ ' : '' }}{{ $item->title }}</p>
        <p class="truncate text-xs text-wr-body/50">
            <code>{{ $item->routing_slug ?: '—' }}</code> · weight {{ $item->priority_weight }}
        </p>
    </div>

    <div class="flex items-center gap-2 text-sm">
        <form method="POST" action="{{ route('admin.navigation.items.move', [$item, 'up']) }}">
            @csrf @method('PATCH')
            <button type="submit" class="text-wr-body/50 hover:text-wr-navy" aria-label="Move up">▲</button>
        </form>
        <form method="POST" action="{{ route('admin.navigation.items.move', [$item, 'down']) }}">
            @csrf @method('PATCH')
            <button type="submit" class="text-wr-body/50 hover:text-wr-navy" aria-label="Move down">▼</button>
        </form>
        <a href="{{ route('admin.navigation.items.edit', $item) }}" class="font-medium text-wr-teal-dark hover:underline">Edit</a>
        <form method="POST" action="{{ route('admin.navigation.items.destroy', $item) }}">
            @csrf @method('DELETE')
            <button type="submit" data-confirm="Remove “{{ $item->title }}”?" class="font-medium text-red-600 hover:underline">Delete</button>
        </form>
    </div>
</li>
