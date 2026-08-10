@props([
    'active' => true,
    'activeLabel' => 'Active',
    'inactiveLabel' => 'Inactive',
])

<span @class([
    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium',
    'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20' => $active,
    'bg-wr-navy/5 text-wr-body/60 ring-1 ring-inset ring-wr-navy/10' => ! $active,
])>
    <span @class(['size-1.5 rounded-full', 'bg-emerald-500' => $active, 'bg-wr-body/40' => ! $active])></span>
    {{ $active ? $activeLabel : $inactiveLabel }}
</span>
