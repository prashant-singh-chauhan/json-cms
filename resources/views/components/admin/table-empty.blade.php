@props(['colspan' => 1])

<tr>
    <td colspan="{{ $colspan }}" class="px-4 py-12 text-center text-sm text-wr-body/60">
        {{ $slot }}
    </td>
</tr>
