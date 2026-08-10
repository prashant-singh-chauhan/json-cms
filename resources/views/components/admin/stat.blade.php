@props([
    'label',
    'value',
    'href' => null,
])

<x-ui.card :href="$href" padding="p-5">
    <p class="text-sm font-medium text-wr-body/60">{{ $label }}</p>
    <p class="mt-2 text-3xl font-bold text-wr-navy">{{ $value }}</p>

    @isset($footer)
        <p class="mt-2 text-sm text-wr-body/60">{{ $footer }}</p>
    @endisset
</x-ui.card>
