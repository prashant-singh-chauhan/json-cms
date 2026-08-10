{{--
    block_type: team_grid
    Team members come from block meta (no dedicated table).
    Meta: heading, subheading, background, members[]{name, role, photo?}
    A member without a photo falls back to their initials.
--}}
<x-ui.section :meta="$meta" :background="$meta['background'] ?? 'alt'" :heading="$meta['heading'] ?? null" :subheading="$meta['subheading'] ?? null">
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($meta['members'] ?? [] as $member)
            <div class="rounded-xl bg-white p-6 text-center ring-1 ring-wr-navy/10">
                <x-ui.avatar :src="$member['photo'] ?? null" :name="$member['name'] ?? ''" size="lg" class="mx-auto" />
                <p class="mt-4 font-semibold text-wr-navy">{{ $member['name'] ?? '' }}</p>
                @if (! empty($member['role']))
                    <p class="text-sm text-wr-body/60">{{ $member['role'] }}</p>
                @endif
            </div>
        @endforeach
    </div>
</x-ui.section>
